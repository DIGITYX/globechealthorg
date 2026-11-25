<?php

namespace App\Services;

use App\Models\DocumentAuthentication;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRGdImagePNG;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * Document Authentication registry service.
 *
 * Owns the Authentication No. lifecycle (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md):
 *   - uniqueAuthNo()      → 12-char public key
 *   - nextDocumentSerial()→ ORG/SECTION/DOC/YEAR/SEQ office serial
 *   - issue()             → idempotent: issue one registry row per logical doc
 *   - issueDuplicate()    → DP-coded row linked back to the original
 *   - qrImage()/barcodeImage() → render the printed identifiers
 *
 * ADDITIVE ONLY. It never updates/deletes any existing document row and never
 * regenerates codes that already exist (guardrail G1).
 */
class DocumentAuthenticationService
{
    /**
     * Resolve a section identifier (code RA/G2/GN or logical key old/22_26/new)
     * into its config entry.
     *
     * @return array{code:string,key:string,organisation:string,org_code:string}
     */
    public function resolveSection(string $section): array
    {
        $sections = config('document_codes.sections', []);
        $needle = strtoupper(trim($section));

        if (isset($sections[$needle])) {
            return $sections[$needle];
        }

        foreach ($sections as $entry) {
            if ($entry['key'] === $section) {
                return $entry;
            }
        }

        throw new \InvalidArgumentException("Unknown document section: {$section}");
    }

    /**
     * Issue (or reuse) the registry row for one logical document.
     *
     * IDEMPOTENT: if a registry row already exists for this document it is
     * returned untouched — codes are never regenerated.
     *
     * @param string      $section        section code (RA/G2/GN) or key (old/22_26/new)
     * @param string|null $enrollmentNo   student key
     * @param string      $documentCode   2-letter document master code (TR/LR/…)
     * @param array       $snapshot       display fields frozen at issue:
     *                                     student_name, student_id, course, session,
     *                                     issue_date, organisation_name
     */
    public function issue(
        string $section,
        ?string $enrollmentNo,
        string $documentCode,
        ?string $sourceTable = null,
        ?int $sourceId = null,
        array $snapshot = [],
        ?int $issueYear = null,
        ?string $qrToken = null,
        bool $allowLogicalReuse = true
    ): DocumentAuthentication {
        $sectionCfg = $this->resolveSection($section);
        $documentCode = strtoupper(trim($documentCode));
        // The Auth No. is a fixed 12 chars: [section 2][document 2][year 2][random 6].
        if (strlen($documentCode) !== 2) {
            throw new \InvalidArgumentException("Document master code must be exactly 2 characters: {$documentCode}");
        }
        $enrollmentNo = $enrollmentNo !== null ? trim($enrollmentNo) : null;

        // 1. Already issued for this exact source record → reuse, never re-code.
        if ($sourceTable !== null && $sourceId !== null) {
            $existing = DocumentAuthentication::where('source_table', $sourceTable)
                ->where('source_id', $sourceId)
                ->where('document_code', $documentCode)
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        // 2. Already issued for this logical document (section + enrollment +
        //    document type) → reuse. Skipped for documents that repeat per
        //    student (e.g. one marksheet per semester), which must each get
        //    their own row.
        if ($allowLogicalReuse && $enrollmentNo !== null && $enrollmentNo !== '') {
            $existing = DocumentAuthentication::where('student_section', $sectionCfg['key'])
                ->where('enrollment_no', $enrollmentNo)
                ->where('document_code', $documentCode)
                ->where('document_version', 1)
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        // 3. Mint a brand-new registry row. The unique index on auth_no +
        //    barcode_value is the final guard under concurrency.
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                return $this->createRow($sectionCfg, $enrollmentNo, $documentCode, $sourceTable, $sourceId, $snapshot, $issueYear, $qrToken);
            } catch (QueryException $exception) {
                // Lost a race — re-read by identity before retrying.
                $existing = DocumentAuthentication::where('student_section', $sectionCfg['key'])
                    ->where('enrollment_no', $enrollmentNo)
                    ->where('document_code', $documentCode)
                    ->where('document_version', 1)
                    ->when($sourceTable !== null && $sourceId !== null, fn ($q) => $q
                        ->where('source_table', $sourceTable)
                        ->where('source_id', $sourceId))
                    ->first();
                if ($existing) {
                    return $existing;
                }
                if ($attempt === 4) {
                    throw $exception;
                }
            }
        }

        throw new \RuntimeException('Unable to issue document authentication.');
    }

    /**
     * Issue a DUPLICATE (document code DP) linked to the original Auth No.
     * The original row is never touched (audit trail retained).
     */
    public function issueDuplicate(
        string $originalAuthNo,
        ?string $reason = null,
        array $snapshot = [],
        ?string $sourceTable = null,
        ?int $sourceId = null,
        ?string $qrToken = null
    ): DocumentAuthentication {
        $original = DocumentAuthentication::where('auth_no', $originalAuthNo)->first();
        if (!$original) {
            throw new \InvalidArgumentException("Original Auth No not found: {$originalAuthNo}");
        }

        // One duplicate per source application is idempotent.
        if ($sourceTable !== null && $sourceId !== null) {
            $existing = DocumentAuthentication::where('source_table', $sourceTable)
                ->where('source_id', $sourceId)
                ->where('document_code', 'DP')
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        $sectionCfg = $this->resolveSection($original->section_code);

        $merged = array_merge([
            'student_name' => $original->student_name,
            'student_id' => $original->student_id,
            'course' => $original->course,
            'session' => $original->session,
            'organisation_name' => $original->organisation_name,
        ], $snapshot);

        $row = $this->createRow(
            $sectionCfg,
            $snapshot['enrollment_no'] ?? $original->enrollment_no,
            'DP',
            $sourceTable,
            $sourceId,
            $merged,
            (int) date('Y'),
            $qrToken
        );

        $row->original_auth_no = $original->auth_no;
        $row->status = DocumentAuthentication::STATUS_DUPLICATE;
        if ($reason !== null) {
            // Reason is not a first-class column; keep it out of the public
            // surface. The snapshot/course fields carry the display data.
        }
        $row->save();

        return $row;
    }

    /** Persist one fresh registry row (no idempotency checks). */
    private function createRow(
        array $sectionCfg,
        ?string $enrollmentNo,
        string $documentCode,
        ?string $sourceTable,
        ?int $sourceId,
        array $snapshot,
        ?int $issueYear,
        ?string $qrToken
    ): DocumentAuthentication {
        $issueYear = $issueYear ?: (int) date('Y');
        $authNo = $this->uniqueAuthNo($sectionCfg['code'], $documentCode, $issueYear);
        $serial = $this->nextDocumentSerial($sectionCfg['code'], $documentCode, $issueYear);

        $issueDate = $snapshot['issue_date'] ?? null;
        $issueDate = $issueDate instanceof \DateTimeInterface
            ? $issueDate->format('Y-m-d')
            : ($issueDate ?: now()->toDateString());

        // The document tables carry no session column — resolve the academic
        // session from the student record (same source the printed doc uses) so
        // the verify page can display it.
        $session = $snapshot['session'] ?? null;
        if (empty($session)) {
            $session = $this->resolveSession($sectionCfg['key'], $enrollmentNo);
        }

        return DocumentAuthentication::create([
            'auth_no' => $authNo,
            'document_serial_no' => $serial,
            'section_code' => $sectionCfg['code'],
            'document_code' => $documentCode,
            'student_section' => $sectionCfg['key'],
            'enrollment_no' => $enrollmentNo,
            'source_table' => $sourceTable,
            'source_id' => $sourceId,
            'student_name' => $snapshot['student_name'] ?? null,
            'student_id' => $snapshot['student_id'] ?? ($enrollmentNo ?: null),
            'course' => $snapshot['course'] ?? null,
            'session' => $session,
            'issue_date' => $issueDate,
            'organisation_name' => $snapshot['organisation_name'] ?? $sectionCfg['organisation'],
            'status' => DocumentAuthentication::STATUS_ACTIVE,
            'original_auth_no' => null,
            'qr_url' => $this->verifyUrl($authNo),
            'qr_token' => $qrToken,
            'barcode_value' => $authNo,
            'document_version' => 1,
            'created_by' => $this->actorId(),
            'approved_by' => $this->actorId(),
        ]);
    }

    /**
     * 12-char Authentication No. — [section 2][document 2][year 2][random 6].
     */
    public function uniqueAuthNo(string $sectionCode, string $documentCode, int $year): string
    {
        return UniqueDocumentNumberService::uniqueAuthNo($sectionCode, $documentCode, $year);
    }

    /**
     * Formatted serial: ORG/SECTION/DOC/YEAR/SEQ (SEQ zero-padded, unique).
     * Uses the section's historical org code (RA → RAHSC, GN/G2 → GAHSC).
     */
    public function nextDocumentSerial(string $sectionCode, string $documentCode, int $year): string
    {
        $sectionCfg = $this->resolveSection($sectionCode);
        $prefix = $sectionCfg['org_code'] . '/' . $sectionCfg['code'] . '/' . strtoupper($documentCode) . '/' . $year . '/';
        $pad = (int) config('document_codes.serial_year_pad', 6);

        // Padded sequences sort lexicographically, so the last row carries the
        // highest sequence for this prefix.
        $last = DocumentAuthentication::where('document_serial_no', 'like', $prefix . '%')
            ->orderByDesc('document_serial_no')
            ->value('document_serial_no');

        $seq = 0;
        if ($last) {
            $seq = (int) substr((string) $last, -$pad);
        }

        do {
            $seq++;
            $serial = $prefix . str_pad((string) $seq, $pad, '0', STR_PAD_LEFT);
        } while (UniqueDocumentNumberService::serialTaken($serial));

        return $serial;
    }

    /**
     * Resolve the academic session for a student, the same way the printed
     * document does: new → InstituteStudentPersonalDetails.applicant_course_session;
     * 22-26 / old → the shared student record's old_session. A bare year is
     * normalised to YYYY-YY (e.g. 2025 → 2025-26). Returns null when unknown.
     */
    public function resolveSession(string $sectionKey, ?string $enrollmentNo): ?string
    {
        if ($enrollmentNo === null || $enrollmentNo === '') {
            return null;
        }

        try {
            if ($sectionKey === 'new') {
                $student = \App\Models\InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first();
                $session = (string) ($student->applicant_course_session ?? '');
            } else {
                $student = (new \App\Services\Transcript226Service())->studentFor($enrollmentNo);
                $session = (string) ($student->old_session ?? '');
            }
        } catch (\Throwable $e) {
            return null;
        }

        $session = trim($session);
        if ($session === '') {
            return null;
        }
        if (preg_match('/^\d{4}$/', $session)) {
            $session .= '-' . substr((string) (((int) $session) + 1), -2);
        }

        return $session;
    }

    /**
     * Public verify URL for a LEGACY (old-student) document's QR, or null when
     * that document must keep its legacy inline-data QR.
     *
     * Old-student marksheets and certificates printed before
     * `document_codes.legacy_qr_cutover` carry the student's details as plain
     * text in the QR. Those already generated/printed documents are left
     * untouched. Documents dated on/after the cutover get a registry row and a
     * link QR (verify/{auth_no}) — the same behaviour as the 22-26 and
     * new-student documents, so scanning no longer reveals every field.
     *
     * @param  string|null $issueDate          the document's own date of issue
     * @param  bool        $requireExistingRow only link when a registry row is
     *                                         already registered (duplicates)
     */
    public function legacyQrUrl(
        ?string $issueDate,
        string $section,
        ?string $enrollmentNo,
        string $documentCode,
        ?string $sourceTable = null,
        ?int $sourceId = null,
        array $snapshot = [],
        bool $requireExistingRow = false
    ): ?string {
        if (!$this->isOnOrAfterCutover($issueDate)) {
            return null;
        }

        try {
            $hasSource = $sourceTable !== null && $sourceId !== null;
            $row = $this->forSource($sourceTable, $sourceId, $documentCode);

            // One document per enrollment (certificate, year-wise marksheet):
            // reuse its existing row so re-rendering the page never re-codes it.
            if (!$row && !$hasSource) {
                $row = $this->forLogical($section, $enrollmentNo, $documentCode);
            }

            if (!$row && $requireExistingRow) {
                // A duplicate whose DP row was never minted keeps its legacy QR.
                return null;
            }

            if (!$row) {
                // Per-student-repeating documents (one marksheet per semester)
                // are keyed by their source row, so logical reuse is skipped.
                $row = $this->issue(
                    $section,
                    $enrollmentNo,
                    $documentCode,
                    $sourceTable,
                    $sourceId,
                    $snapshot,
                    null,
                    null,
                    !$hasSource
                );
            }

            return $row->auth_no ? $this->verifyUrl($row->auth_no) : null;
        } catch (\Throwable $e) {
            // Never break a printed document because the registry is unavailable.
            return null;
        }
    }

    /** True when the document's date of issue is on/after the legacy QR cutover. */
    private function isOnOrAfterCutover(?string $issueDate): bool
    {
        $cutover = trim((string) config('document_codes.legacy_qr_cutover', ''));
        $issueDate = trim((string) $issueDate);

        if ($cutover === '' || $issueDate === '') {
            return false;
        }

        try {
            return \Carbon\Carbon::parse($issueDate)->startOfDay()
                ->greaterThanOrEqualTo(\Carbon\Carbon::parse($cutover)->startOfDay());
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** Public verify URL encoded into the QR. */
    public function verifyUrl(string $authNo): string
    {
        $base = rtrim((string) config('document_codes.verify_url_base'), '/');

        return $base . '/' . strtoupper($authNo);
    }

    /** Registry row for one source record, if it has been issued. */
    public function forSource(?string $sourceTable, ?int $sourceId, ?string $documentCode = null): ?DocumentAuthentication
    {
        if ($sourceTable === null || $sourceId === null) {
            return null;
        }

        return DocumentAuthentication::where('source_table', $sourceTable)
            ->where('source_id', $sourceId)
            ->when($documentCode !== null, fn ($q) => $q->where('document_code', strtoupper($documentCode)))
            ->orderByDesc('id')
            ->first();
    }

    /** Registry row for a logical document (section + enrollment + doc type). */
    public function forLogical(string $section, ?string $enrollmentNo, string $documentCode): ?DocumentAuthentication
    {
        if ($enrollmentNo === null || $enrollmentNo === '') {
            return null;
        }

        $sectionCfg = $this->resolveSection($section);

        return DocumentAuthentication::where('student_section', $sectionCfg['key'])
            ->where('enrollment_no', $enrollmentNo)
            ->where('document_code', strtoupper($documentCode))
            ->where('document_version', 1)
            ->first();
    }

    /** Resolve the registry row for a document view (source → logical fallback). */
    public function resolveForView(?string $sourceTable, ?int $sourceId, ?string $section, ?string $enrollmentNo, string $documentCode): ?DocumentAuthentication
    {
        $row = $this->forSource($sourceTable, $sourceId, $documentCode);
        if ($row) {
            return $row;
        }

        if ($section !== null) {
            return $this->forLogical($section, $enrollmentNo, $documentCode);
        }

        return null;
    }

    /**
     * Document Serial No. to DISPLAY for one source row.
     *
     * Source-first (exact registry row for this record), then logical fallback
     * (section + enrollment + document type). Returns null when the document has
     * no registry row yet — callers must then print "—", never a legacy number.
     */
    public function serialFor($row, string $docCode): ?string
    {
        return $this->resolveForRow($row, $docCode)?->document_serial_no;
    }

    /** Authentication No. to display for one source row (see serialFor()). */
    public function authNoFor($row, string $docCode): ?string
    {
        return $this->resolveForRow($row, $docCode)?->auth_no;
    }

    /** Registry row for one model (source first, then logical fallback). */
    private function resolveForRow($row, string $docCode): ?DocumentAuthentication
    {
        if (!$row instanceof \Illuminate\Database\Eloquent\Model) {
            return null;
        }

        $docCode = strtoupper(trim($docCode));
        $found = $this->forSource($row->getTable(), (int) $row->getKey(), $docCode);
        if ($found) {
            return $found;
        }

        $section = $row->section ?? $row->student_section ?? null;
        if ($section === null || $section === '') {
            return null;
        }

        return $this->forLogical((string) $section, $row->enrollment_no ?? $row->enrollment_number ?? null, $docCode);
    }

    /**
     * Batch-resolve the registry row for many source rows in ONE query per
     * source table (avoids N+1 on list pages).
     *
     * SOURCE ONLY — never falls back to the logical key, so a duplicate copy can
     * never accidentally render the original document's serial.
     *
     * @param  iterable $rows     models to resolve
     * @param  string|null $docCode optional document master code filter
     * @return array<string, \App\Models\DocumentAuthentication> keyed "table:id"
     */
    public function mapForSources(iterable $rows, ?string $docCode = null): array
    {
        $grouped = [];
        foreach ($rows as $row) {
            if (!$row instanceof \Illuminate\Database\Eloquent\Model) {
                continue;
            }
            $grouped[$row->getTable()][] = (int) $row->getKey();
        }

        $map = [];
        foreach ($grouped as $table => $ids) {
            $records = DocumentAuthentication::query()
                ->where('source_table', $table)
                ->whereIn('source_id', array_values(array_unique($ids)))
                ->when($docCode !== null, fn ($q) => $q->where('document_code', strtoupper($docCode)))
                ->orderBy('id')
                ->get();
            foreach ($records as $record) {
                // Later rows (higher id) win, matching forSource()'s orderByDesc('id').
                $map[$record->source_table . ':' . $record->source_id] = $record;
            }
        }

        return $map;
    }

    /**
     * Batch-resolve the registry row for list display, with a bounded logical
     * fallback for rows the source map missed.
     *
     * Two queries per table max (never N+1): the source pass, then ONE logical
     * pass for the still-missing rows.
     *
     * Use this only where a source row may legitimately share its logical
     * document with another source row — the Attendance Record and the
     * Attendance Certificate both mint code `AT`, so an approved record can
     * resolve to the certificate's registry row. The printed page uses
     * serialFor() (source → logical) and this keeps the list in step with it.
     *
     * Do NOT use it for duplicate copies: those must stay source-only so a
     * copy can never render the original's serial (see mapForSources()).
     *
     * @param  iterable $rows     models to resolve
     * @param  string|null $docCode document master code (required for the fallback)
     * @return array<string, \App\Models\DocumentAuthentication> keyed "table:id"
     */
    public function mapForDisplay(iterable $rows, ?string $docCode = null): array
    {
        $rows = collect($rows)->filter(
            fn ($r) => $r instanceof \Illuminate\Database\Eloquent\Model
        )->values();

        $map = $this->mapForSources($rows, $docCode);
        if ($docCode === null || $rows->isEmpty()) {
            return $map;
        }

        $missing = $rows->reject(
            fn ($r) => isset($map[$r->getTable() . ':' . $r->getKey()])
        );
        if ($missing->isEmpty()) {
            return $map;
        }

        // One logical query for every still-missing row of this code.
        $keys = $missing
            ->map(fn ($r) => [
                'section' => (string) ($r->section ?? $r->student_section ?? ''),
                'enrollment' => (string) ($r->enrollment_no ?? $r->enrollment_number ?? ''),
            ])
            ->reject(fn ($k) => $k['section'] === '' || $k['enrollment'] === '');
        if ($keys->isEmpty()) {
            return $map;
        }

        $sectionKeys = $keys->map(fn ($k) => $k['section'])->unique()->values();
        $enrollments = $keys->map(fn ($k) => $k['enrollment'])->unique()->values();

        $logical = DocumentAuthentication::query()
            ->whereIn('student_section', $sectionKeys->all())
            ->whereIn('enrollment_no', $enrollments->all())
            ->where('document_code', strtoupper($docCode))
            ->where('document_version', 1)
            ->orderBy('id')
            ->get()
            ->keyBy(fn ($r) => $r->student_section . '|' . $r->enrollment_no);

        foreach ($missing as $r) {
            $section = (string) ($r->section ?? $r->student_section ?? '');
            $enrollment = (string) ($r->enrollment_no ?? $r->enrollment_number ?? '');
            if ($section === '' || $enrollment === '') {
                continue;
            }
            $hit = $logical[$section . '|' . $enrollment] ?? null;
            if ($hit) {
                $map[$r->getTable() . ':' . $r->getKey()] = $hit;
            }
        }

        return $map;
    }

    /** Serial No. from a map built by mapForSources(); null when absent. */
    public function serialFromMap(array $map, $row): ?string
    {
        if (!$row instanceof \Illuminate\Database\Eloquent\Model) {
            return null;
        }
        $hit = $map[$row->getTable() . ':' . $row->getKey()] ?? null;

        return $hit ? $hit->document_serial_no : null;
    }

    /** Code 128 PNG (base64, no data-URI prefix) whose value = the Auth No. */
    public function barcodeImage(DocumentAuthentication $auth): string
    {
        $generator = new BarcodeGeneratorPNG();

        return base64_encode($generator->getBarcode($auth->barcode_value, $generator::TYPE_CODE_128));
    }

    /** SVG QR (base64, no data-URI prefix) pointing at the verify page. */
    public function qrImage(DocumentAuthentication $auth): string
    {
        // Build from the current environment's verify base (not the frozen
        // qr_url column) so the QR always points at the host it is served from.
        $target = $this->verifyUrl($auth->auth_no);
        $image = (new QRCode())->render($target);

        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    /** Raster (PNG) QR — for html2canvas/PDF exports. */
    public function qrImagePng(DocumentAuthentication $auth): string
    {
        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => true,
            'scale' => 6,
        ]);
        // Build from the current environment's verify base (not the frozen
        // qr_url column) so the QR always points at the host it is served from.
        $target = $this->verifyUrl($auth->auth_no);
        $image = (new QRCode($options))->render($target);

        return preg_replace('#^data:image/[^;]+;base64,#', '', $image);
    }

    /** Authenticated admin id when issuing, else null (public/system context). */
    private function actorId(): ?int
    {
        try {
            if (Auth::guard('admin')->check()) {
                return (int) Auth::guard('admin')->id();
            }
        } catch (\Throwable $e) {
            // No auth context available.
        }

        return null;
    }
}
