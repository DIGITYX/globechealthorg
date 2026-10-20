<?php

namespace App\Console\Commands;

use App\Models\DocumentAuthentication;
use App\Services\DocumentAuthenticationService;
use Illuminate\Console\Command;

/**
 * Backfills the `session` column on existing document_authentications rows that
 * were created before the session was captured. Resolves the academic session
 * from the student record (the same source the printed document uses).
 *
 * UPDATE-ONLY on the registry table; never touches any source document row.
 * Safe + idempotent (only fills rows whose session is currently empty).
 */
class FixDocumentAuthSessions extends Command
{
    protected $signature = 'docauth:fix-sessions
        {--dry-run : Report what would change without writing}';

    protected $description = 'Populate empty session values on existing document_authentications rows from the student record.';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $svc = app(DocumentAuthenticationService::class);

        $query = DocumentAuthentication::query()
            ->where(fn ($q) => $q->whereNull('session')->orWhere('session', ''));

        $total = (clone $query)->count();
        $this->info(($dry ? '[DRY RUN] ' : '') . "Rows with empty session: {$total}");

        $updated = 0;
        $unresolved = 0;

        foreach ($query->cursor() as $row) {
            $session = $svc->resolveSession($row->student_section, $row->enrollment_no);
            if (!$session) {
                $unresolved++;
                continue;
            }
            if (!$dry) {
                $row->session = $session;
                $row->save();
            }
            $updated++;
        }

        $this->info(($dry ? 'Would update' : 'Updated') . ": {$updated}, unresolved (no session on student record): {$unresolved}");

        return self::SUCCESS;
    }
}
