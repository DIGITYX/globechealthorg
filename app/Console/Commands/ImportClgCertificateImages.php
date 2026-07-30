<?php

namespace App\Console\Commands;

use App\Models\ClgCertificate;
use App\Models\ClgAdmissionOld;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ImportClgCertificateImages extends Command
{
    protected $signature = 'clg:import-student-images {zip? : Path to the student.zip file (defaults to student.zip in project root)}';
    protected $description = 'Extract profile images from student.zip to storage/app/public/old_student/ for clg_certificate & clg_admission_old tables';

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

        // ── Target directory: storage/app/public/old_student/ ──
        $targetDir = Storage::disk('public')->path('old_student');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $this->line("Target directory: {$targetDir}");

        $totalMatched = 0;

        // ── Process clg_certificate table ──
        $certImages = ClgCertificate::whereNotNull('profile_image')
            ->where('profile_image', '!=', '')
            ->pluck('profile_image')
            ->toArray();
        $totalMatched += $this->extractFromZip($zip, $targetDir, 'clg_certificate (profile_image)', $certImages);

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

        // ── Also sync to public/storage/old_student/ for Windows/XAMPP ──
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
        $this->info("Total profile images extracted: {$totalMatched}");
        $this->info('Done!');

        return Command::SUCCESS;
    }

    private function extractFromZip(ZipArchive $zip, string $targetDir, string $label, array $filenames): int
    {
        $this->line("\n--- {$label} (" . count($filenames) . " records with images) ---");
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
}
