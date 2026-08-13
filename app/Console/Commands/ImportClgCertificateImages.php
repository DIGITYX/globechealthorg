<?php

namespace App\Console\Commands;

use App\Models\ClgAdmissionOld;
use App\Models\ClgCertificate;
use App\Models\ClgOnlineVerification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ImportClgCertificateImages extends Command
{
    protected $signature = 'clg:import-student-images {zip? : Path to the student.zip file (defaults to student.zip in project root)} {--fresh : Clear old_student/ and old_student_new/ before extracting}';
    protected $description = 'Extract profile images + student files (images, docs, PDFs) from student.zip into old_student/ for clg_certificate, clg_online_verification & clg_admission_old tables';

    private array $zipFiles = [];

    public function handle(): int
    {
        $zipPath = $this->argument('zip') ?? 'student.zip';

        // Resolve relative paths
        if (!str_starts_with($zipPath, '/') && !str_starts_with($zipPath, 'C:') && !str_starts_with($zipPath, 'D:')) {
            $zipPath = base_path($zipPath);
        }

        if (!file_exists($zipPath)) {
            $this->error("File not found: {$zipPath}");
            return Command::FAILURE;
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            $this->error("Failed to open zip file: {$zipPath}");
            return Command::FAILURE;
        }

        $this->info("Opened zip: {$zipPath}");
        $this->newLine();

        // Index all files in zip by their basename
        $this->zipFiles = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $this->zipFiles[basename($name)] = $name;
        }

        $this->line("Total files in zip: " . count($this->zipFiles));

        // ── Target directory: public disk root / old_student/ ──
        $targetDir = Storage::disk('public')->path('old_student');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $this->line("Target directory: {$targetDir}");

        // ── Optional: remove all existing student files before rebuilding ──
        if ($this->option('fresh')) {
            $this->wipeDirectory($targetDir, 'old_student');
            $newTargetDir = Storage::disk('public')->path('old_student_new');
            $this->wipeDirectory($newTargetDir, 'old_student_new');
        }

        $totalMatched = 0;

        // ── Process clg_certificate table (profile_image) ──
        $certImages = ClgCertificate::whereNotNull('profile_image')
            ->where('profile_image', '!=', '')
            ->pluck('profile_image')
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_certificate (profile_image)', $certImages);

        // ── Process clg_online_verification table (profile) — image path taken from here ──
        $verificationProfiles = ClgOnlineVerification::whereNotNull('profile')
            ->where('profile', '!=', '')
            ->pluck('profile')
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_online_verification (profile)', $verificationProfiles);

        // ── Process clg_admission_old table (profile field) ──
        $admissionProfileImages = ClgAdmissionOld::whereNotNull('profile')
            ->where('profile', '!=', '')
            ->pluck('profile')
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_admission_old (profile)', $admissionProfileImages);

        // ── Process clg_admission_old table (profile_image field) ──
        $admissionProfileImgCol = ClgAdmissionOld::whereNotNull('profile_image')
            ->where('profile_image', '!=', '')
            ->pluck('profile_image')
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_admission_old (profile_image)', $admissionProfileImgCol);

        // ── Process clg_marksheet table (profile_image — old-view marksheet photos) ──
        $marksheetProfileImages = DB::table('clg_marksheet')
            ->whereNotNull('profile_image')
            ->where('profile_image', '!=', '')
            ->pluck('profile_image')
            ->unique()
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_marksheet (profile_image)', $marksheetProfileImages);

        // ── Also sync to public/storage/old_student/ (Windows/XAMPP: public disk root) ──
        $publicStorage = public_path('storage/old_student');
        if (!is_dir($publicStorage)) {
            mkdir($publicStorage, 0755, true);
        }
        $files = glob($targetDir . '/*');
        $synced = 0;
        foreach ($files as $file) {
            $basename = basename($file);
            $dest = $publicStorage . '/' . $basename;
            if (!file_exists($dest)) {
                copy($file, $dest);
                $synced++;
            }
        }
        if ($synced > 0) {
            $this->newLine();
            $this->line("Synced {$synced} files to public/storage/old_student/ for Windows/XAMPP");
        }

        // ── Extract ALL image files (jpg,jpeg,png) to old_student_new/ as fallback ──
        $newTargetDir = Storage::disk('public')->path('old_student_new');
        if (!is_dir($newTargetDir)) {
            mkdir($newTargetDir, 0755, true);
        }
        $publicNewStorage = public_path('storage/old_student_new');
        if (!is_dir($publicNewStorage)) {
            mkdir($publicNewStorage, 0755, true);
        }

        $imageExtensions = ['jpg', 'jpeg', 'png'];
        $extracted = 0;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, $imageExtensions)) {
                $destFile = $newTargetDir . '/' . basename($name);
                $publicDestFile = $publicNewStorage . '/' . basename($name);
                if (!file_exists($destFile)) {
                    $content = $zip->getFromIndex($i);
                    if ($content !== false) {
                        file_put_contents($destFile, $content);
                        // Also copy to public/storage/old_student_new/
                        if (!file_exists($publicDestFile)) {
                            copy($destFile, $publicDestFile);
                        }
                        $extracted++;
                    }
                }
            }
        }
        $this->newLine();
        $this->line("Extracted {$extracted} image files to old_student_new/ as fallback");

        $zip->close();
        $this->newLine();
        $this->info("Total student files extracted: {$totalMatched}");
        $this->info('Done!');

        return Command::SUCCESS;
    }

    /**
     * Copies every referenced file from the zip (any extension — images, docs,
     * PDFs, etc.) into the target folder.
     */
    private function extractFromZip(ZipArchive $zip, string $targetDir, string $label, array $filenames): int
    {
        $this->line("\n--- {$label} (" . count($filenames) . " records with files) ---");
        $matched = 0;
        $notFound = [];

        foreach ($filenames as $file) {
            $filename = basename($file);
            if (isset($this->zipFiles[$filename])) {
                $content = $zip->getFromName($this->zipFiles[$filename]);
                if ($content !== false) {
                    file_put_contents($targetDir . '/' . $filename, $content);
                    $matched++;
                }
            } else {
                $notFound[] = $file;
            }
        }

        $this->line("  ✓ Copied: {$matched}");
        if (count($notFound) > 0) {
            $this->warn("  ✗ Not found in zip: " . count($notFound));
            foreach (array_slice($notFound, 0, 5) as $nf) {
                $this->line("     - {$nf}");
            }
        }

        return $matched;
    }

    /**
     * Removes all files inside a folder (used by --fresh to rebuild old_student/).
     */
    private function wipeDirectory(string $dir, string $label): void
    {
        if (!is_dir($dir)) {
            $this->line("  (folder {$label}/ not present — nothing to clear)");
            return;
        }
        $files = glob($dir . '/*');
        $removed = 0;
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
                $removed++;
            }
        }
        $this->line("  Cleared {$removed} existing files from {$label}/");
    }
}
