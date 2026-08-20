<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixSoftDeletes extends Command
{
    protected $signature = 'clg:fix-soft-deletes {--dry-run : Show what would be fixed without writing anything}';

    protected $description = 'Fix soft-delete inconsistencies between clg_certificate and clg_online_verification. '
        . 'If a student is soft-deleted in one table but NOT the other, un-delete them so they appear in the old-student view.';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $fixed = 0;

        // ── 1. Certificate deleted=1 but verification deleted=0 (or no verification) ──
        // These students are hidden from the merged view because c.deleted=1
        $orphanedCerts = DB::table('clg_certificate AS c')
            ->leftJoin('clg_online_verification AS v', 'v.certificate_id', '=', 'c.id')
            ->where('c.deleted', 1)
            ->where(function ($q) {
                $q->whereNull('v.id')
                  ->orWhere('v.deleted', 0);
            })
            ->select('c.id', 'c.student_name', 'c.enrollment_no', 'c.deleted AS cert_deleted', DB::raw('COALESCE(v.deleted, 0) AS ver_deleted'))
            ->get();

        if ($orphanedCerts->isNotEmpty()) {
            $this->line("── Certificate soft-deleted but verification NOT deleted (" . $orphanedCerts->count() . " records) ──");
            foreach ($orphanedCerts as $row) {
                $this->line("  ⚠  id={$row->id} | {$row->student_name} | enrollment={$row->enrollment_no} | cert_deleted={$row->cert_deleted} ver_deleted={$row->ver_deleted}");
                if (!$dry) {
                    DB::table('clg_certificate')->where('id', $row->id)->update(['deleted' => 0]);
                    $this->info("     ✓ Fixed: set clg_certificate.deleted = 0");
                } else {
                    $this->line("     [DRY RUN] Would set clg_certificate.deleted = 0");
                }
                $fixed++;
            }
            $this->newLine();
        }

        // ── 2. Verification deleted=1 but certificate deleted=0 (or no certificate) ──
        // These students show via the certificate part but the verification is gone — less
        // critical, but we un-delete them for consistency.
        $orphanedVerifications = DB::table('clg_online_verification AS v')
            ->leftJoin('clg_certificate AS c', 'c.id', '=', 'v.certificate_id')
            ->where('v.deleted', 1)
            ->where(function ($q) {
                $q->whereNull('c.id')
                  ->orWhere('c.deleted', 0);
            })
            // Skip placeholder/test rows that are already excluded by the merged SQL
            ->whereNotIn('v.student_name', ['Instute', 'Institute Name'])
            ->select('v.id', 'v.student_name', 'v.enrolment_no', 'v.deleted AS ver_deleted', DB::raw('COALESCE(c.deleted, 0) AS cert_deleted'))
            ->get();

        if ($orphanedVerifications->isNotEmpty()) {
            $this->line("── Verification soft-deleted but certificate NOT deleted (" . $orphanedVerifications->count() . " records) ──");
            foreach ($orphanedVerifications as $row) {
                $this->line("  ⚠  id={$row->id} | {$row->student_name} | enrollment={$row->enrolment_no} | ver_deleted={$row->ver_deleted} cert_deleted={$row->cert_deleted}");
                if (!$dry) {
                    DB::table('clg_online_verification')->where('id', $row->id)->update(['deleted' => 0]);
                    $this->info("     ✓ Fixed: set clg_online_verification.deleted = 0");
                } else {
                    $this->line("     [DRY RUN] Would set clg_online_verification.deleted = 0");
                }
                $fixed++;
            }
            $this->newLine();
        }

        if ($fixed === 0) {
            $this->info("✅ No soft-delete inconsistencies found. All students are consistent across both tables.");
        } else {
            $action = $dry ? 'would be fixed' : 'fixed';
            $this->info("Done! {$fixed} student(s) {$action}.");
        }

        if ($dry) {
            $this->line("\n[DRY RUN — nothing was written. Re-run without --dry-run to apply changes.]");
        }

        return Command::SUCCESS;
    }
}
