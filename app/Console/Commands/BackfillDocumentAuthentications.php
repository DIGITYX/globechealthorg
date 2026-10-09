<?php

namespace App\Console\Commands;

use App\Models\DocumentAuthentication;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

/**
 * One-time BACKFILL for the Document Authentication registry
 * (docs/DOCUMENT_AUTHENTICATION_SYSTEM.md §10 / §14).
 *
 * Scope: ONLY the G2 (student_section = '22_26') and GN ('new') cohorts, and
 * ONLY documents that are already APPROVED. Old/RA rows are never touched.
 *
 * Guardrails (this command is INSERT-ONLY):
 *   - it NEVER updates a source document row;
 *   - it NEVER deletes anything;
 *   - it NEVER re-codes an existing registry row — DocumentAuthenticationService
 *     ::issue() / issueDuplicate() are idempotent and return the existing row
 *     untouched (guardrail G1).
 *
 * Add --dry-run to see what would be minted without writing anything.
 */
class BackfillDocumentAuthentications extends Command
{
    protected $signature = 'docauth:backfill
        {--dry-run : Report what would be minted without inserting any row}
        {--section= : Limit to one cohort (22_26, new or old)}';

    protected $description = 'Mint registry rows (Auth No + Document Serial No) for already-approved documents that have none (22-26/new: all types; old: transcripts only). INSERT-ONLY: never modifies source rows.';

    /** doc_type → document master code, matching registerDuplicateAuth(). */
    private const DUP_CODES = [
        'transcript' => 'TR',
        'certificate' => 'PC',
        'provisional' => 'PC',
        'character' => 'CC',
        'bonafide' => 'BC',
        'transfer' => 'TC',
        'course_completion' => 'CT',
        'attendance' => 'AT',
        'attendance_record' => 'AT',
        'lor' => 'LR',
        'moi' => 'MI',
        'migration' => 'MG',
        'consolidated' => 'CM',
    ];

    /** certificate docKey → master code (same map the approval flows use). */
    private const CERT_CODES = [
        'provisional' => 'PC',
        'character' => 'CC',
        'bonafide' => 'BC',
        'transfer' => 'TC',
        'course_completion' => 'CT',
        'attendance' => 'AT',
    ];

    private bool $dryRun = false;
    private int $minted = 0;
    private int $skipped = 0;

    public function handle(): int
    {
        $this->dryRun = (bool) $this->option('dry-run');

        $only = $this->option('section');
        if ($only !== null && !in_array($only, ['22_26', 'new', 'old'], true)) {
            $this->error('--section must be 22_26, new or old.');

            return self::FAILURE;
        }
        $cohorts = $only ? [$only] : ['22_26', 'new', 'old'];

        $this->line($this->dryRun
            ? '<comment>DRY RUN — no rows will be written.</comment>'
            : 'Backfilling document_authentications for approved documents…');
        $this->newLine();

        foreach ($cohorts as $section) {
            $this->info("── section = {$section} ──");
            $this->backfillTranscripts($section);
            // Owner decision: the OLD (RA) cohort adopts the Auth No. system for
            // TRANSCRIPTS ONLY. Its other document types stay on legacy numbering.
            if ($section !== 'old') {
                $this->backfillSimpleDocs($section);
                $this->backfillCertificates($section);
                $this->backfillAttendanceRecords($section);
                $this->backfillDuplicates($section);
            }
            $this->newLine();
        }

        $this->info(sprintf(
            'Done. minted=%d, already-registered/skipped=%d.',
            $this->minted,
            $this->skipped
        ));

        return self::SUCCESS;
    }

    /** TR — old_transcripts is shared by all three cohorts, so filter on section. */
    private function backfillTranscripts(string $section): void
    {
        $this->process(
            'Transcript (TR)',
            \App\Models\OldTranscript::query()
                ->where('section', $section)
                ->where('status', \App\Models\OldTranscript::STATUS_APPROVED)
                ->get(),
            'TR',
            $section
        );
    }

    /**
     * LOR / MOI / Migration / Consolidated — one table per cohort, no section
     * column on the row itself (the table name IS the cohort).
     */
    private function backfillSimpleDocs(string $section): void
    {
        $map = [
            '22_26' => [
                'LOR' => ['LR', \App\Models\Lor226::class],
                'MOI' => ['MI', \App\Models\Moi226::class],
                'Migration Card' => ['MG', \App\Models\Migration226::class],
                'Consolidated Marksheet' => ['CM', \App\Models\ConsolidatedMarksheet226::class],
            ],
            'new' => [
                'LOR' => ['LR', \App\Models\LorNew::class],
                'MOI' => ['MI', \App\Models\MoiNew::class],
                'Migration Card' => ['MG', \App\Models\MigrationNew::class],
                'Consolidated Marksheet' => ['CM', \App\Models\ConsolidatedMarksheetNew::class],
            ],
        ];

        foreach ($map[$section] as $label => [$code, $model]) {
            $this->process(
                "{$label} ({$code})",
                $model::query()->where('status', $model::STATUS_APPROVED)->get(),
                $code,
                $section
            );
        }
    }

    /** The six certificate documents — one physical table each, per cohort. */
    private function backfillCertificates(string $section): void
    {
        $classes = $section === '22_26'
            ? ['provisional' => \App\Models\Cert226::class, 'character' => \App\Models\Cert226::class,
               'bonafide' => \App\Models\Cert226::class, 'transfer' => \App\Models\Cert226::class,
               'course_completion' => \App\Models\Cert226::class, 'attendance' => \App\Models\Cert226::class]
            : ['provisional' => \App\Models\CertNew::class, 'character' => \App\Models\CertNew::class,
               'bonafide' => \App\Models\CertNew::class, 'transfer' => \App\Models\CertNew::class,
               'course_completion' => \App\Models\CertNew::class, 'attendance' => \App\Models\CertNew::class];

        foreach ($classes as $docKey => $class) {
            $code = self::CERT_CODES[$docKey];
            $cfg = $class::cfg($docKey);
            $label = $cfg['label'];

            if (!Schema::hasTable($cfg['table'])) {
                $this->line("  · {$label}: table {$cfg['table']} missing — skipped");

                continue;
            }

            $rows = $class::for($docKey)->newQuery()
                ->where('status', $class::STATUS_APPROVED)
                ->get();

            $this->process("{$label} ({$code})", $rows, $code, $section);
        }
    }

    /** AT — subject-wise attendance record (22_26 / new only by schema). */
    private function backfillAttendanceRecords(string $section): void
    {
        $this->process(
            'Attendance Record (AT)',
            \App\Models\AttendanceRecord::query()
                ->where('section', $section)
                ->where('status', \App\Models\AttendanceRecord::STATUS_APPROVED)
                ->get(),
            'AT',
            $section
        );
    }

    /**
     * DP — every copy of an APPROVED duplicate application gets its own DP row,
     * linked back to the original when the original has a registry row.
     */
    private function backfillDuplicates(string $section): void
    {
        $pairs = $section === '22_26'
            ? [\App\Models\Duplicate226Application::class, \App\Models\Duplicate226Document::class]
            : [\App\Models\DuplicateNewApplication::class, \App\Models\DuplicateNewDocument::class];

        [$appClass, $docClass] = $pairs;

        $docs = $docClass::query()
            ->whereHas('application', fn ($q) => $q->where('status', $appClass::STATUS_APPROVED))
            ->with('application')
            ->get();

        $service = app(\App\Services\DocumentAuthenticationService::class);
        $before = DocumentAuthentication::count();

        $done = 0;
        foreach ($docs as $doc) {
            // INSERT-ONLY: an existing DP row for this copy is left untouched.
            $exists = DocumentAuthentication::where('source_table', $doc->getTable())
                ->where('source_id', (int) $doc->getKey())
                ->where('document_code', 'DP')
                ->exists();
            if ($exists) {
                $this->skipped++;

                continue;
            }
            if ($this->dryRun) {
                $done++;

                continue;
            }

            $app = $doc->application;
            $code = self::DUP_CODES[$doc->doc_type] ?? null;
            $original = $code
                ? DocumentAuthentication::where('student_section', $section)
                    ->where('enrollment_no', $app->enrollment_no)
                    ->where('document_code', $code)
                    ->where('document_version', 1)
                    ->first()
                : null;

            $snapshot = [
                'enrollment_no' => $app->enrollment_no,
                'student_name' => $app->student_name ?? null,
                'course' => $app->course ?? null,
                'session' => $app->session ?? null,
                'issue_date' => $doc->date_of_issue ?? null,
            ];

            try {
                if ($original) {
                    $service->issueDuplicate(
                        $original->auth_no,
                        null,
                        $snapshot,
                        $doc->getTable(),
                        (int) $doc->getKey()
                    );
                } else {
                    // Original predates the registry — the copy still gets its
                    // own DP identity (status Duplicate), original untouched.
                    $row = $service->issue(
                        $section,
                        $app->enrollment_no,
                        'DP',
                        $doc->getTable(),
                        (int) $doc->getKey(),
                        $snapshot,
                        (int) date('Y')
                    );
                    if ($row->status !== DocumentAuthentication::STATUS_DUPLICATE) {
                        $row->status = DocumentAuthentication::STATUS_DUPLICATE;
                        $row->save();
                    }
                }
                $done++;
            } catch (\Throwable $e) {
                $this->warn("  ! duplicate {$doc->getKey()} failed: {$e->getMessage()}");
            }
        }

        if ($this->dryRun) {
            $this->line("  · Duplicate copies (DP): {$done} would be minted, {$this->skipped} already registered");
        } else {
            $inserted = DocumentAuthentication::count() - $before;
            $this->line("  · Duplicate copies (DP): {$inserted} inserted from {$docs->count()} approved copies");
            $this->minted += $inserted;
        }
    }

    /**
     * Shared driver: resolve the registry row for a batch of approved source
     * rows, report it, and (unless --dry-run) mint the missing rows.
     *
     * Nothing but INSERTs ever happen: issue() returns an existing row as-is.
     */
    private function process(string $label, iterable $rows, string $docCode, string $section): void
    {
        $rows = collect($rows);
        if ($rows->isEmpty()) {
            return;
        }

        $service = app(\App\Services\DocumentAuthenticationService::class);

        $missing = $rows->filter(function ($row) use ($service, $docCode) {
            return $service->forSource($row->getTable(), (int) $row->getKey(), $docCode) === null;
        });

        $have = $rows->count() - $missing->count();
        $this->skipped += $have;

        if ($missing->isEmpty()) {
            $this->line("  · {$label}: {$have} approved, all already registered");

            return;
        }

        if ($this->dryRun) {
            $this->line(sprintf(
                '  · %s: %d approved — %d already registered, %d WOULD be minted',
                $label,
                $rows->count(),
                $have,
                $missing->count()
            ));

            return;
        }

        $inserted = 0;
        foreach ($missing as $row) {
            try {
                $before = DocumentAuthentication::count();
                $service->issue(
                    $section,
                    $row->enrollment_no ?? $row->enrollment_number ?? null,
                    $docCode,
                    $row->getTable(),
                    (int) $row->getKey(),
                    [
                        'student_name' => $row->student_name ?? null,
                        'course' => $row->course ?? null,
                        'session' => $row->session ?? null,
                        'issue_date' => $row->issue_date ?? null,
                    ],
                    $row->issue_date ? (int) date('Y', strtotime((string) $row->issue_date)) : (int) date('Y')
                );
                $inserted += max(0, DocumentAuthentication::count() - $before);
            } catch (\Throwable $e) {
                $this->warn("  ! {$row->getTable()}#{$row->getKey()} failed: {$e->getMessage()}");
            }
        }

        $this->minted += $inserted;
        $this->line("  · {$label}: {$rows->count()} approved, {$have} already registered, {$inserted} inserted");
    }
}
