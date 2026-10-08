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
        ?string $qrToken = null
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
        //    document type) → reuse.
        if ($enrollmentNo !== null && $enrollmentNo !== '') {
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
            'session' => $snapshot['session'] ?? null,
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

    /** Code 128 PNG (base64, no data-URI prefix) whose value = the Auth No. */
    public function barcodeImage(DocumentAuthentication $auth): string
    {
        $generator = new BarcodeGeneratorPNG();

        return base64_encode($generator->getBarcode($auth->barcode_value, $generator::TYPE_CODE_128));
    }

    /** SVG QR (base64, no data-URI prefix) pointing at the verify page. */
    public function qrImage(DocumentAuthentication $auth): string
    {
        $target = $auth->qr_url ?: $this->verifyUrl($auth->auth_no);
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
        $target = $auth->qr_url ?: $this->verifyUrl($auth->auth_no);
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
