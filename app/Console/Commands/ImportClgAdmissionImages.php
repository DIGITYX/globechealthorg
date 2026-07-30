<?php

namespace App\Console\Commands;

use App\Models\ClgAdmission;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ImportClgAdmissionImages extends Command
{
    protected $signature = 'clg:import-images {zip : Path to the student.zip file}';
    protected $description = 'Extract profile, aadhaar PDF, and qualification files from student.zip to storage/app/public/old_student/';

    public function handle(): int
    {
        $zipPath = $this->argument('zip');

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
        $zipFiles = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $zipFiles[basename($name)] = $name;
        }

        $this->line("Files in zip: " . count($zipFiles));

        // ── Target directory: storage/app/public/old_student/ ──
        $targetDir = Storage::disk('public')->path('old_student');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $this->line("Target directory: {$targetDir}");

        // ── Define file columns to import ──
        $fileColumns = ['profile', 'adhaar_pdf', 'qualification'];
        $totalMatched = 0;

        foreach ($fileColumns as $column) {
            $records = ClgAdmission::whereNotNull($column)->where($column, '!=', '')->pluck($column)->toArray();
            $this->line("\n--- {$column} (" . count($records) . " records) ---");
            
            $matched = 0;
            $notFound = [];

            foreach ($records as $file) {
                $filename = basename($file);
                if (isset($zipFiles[$filename])) {
                    $content = $zip->getFromName($zipFiles[$filename]);
                    if ($content !== false) {
                        file_put_contents($targetDir . '/' . $filename, $content);
                        $matched++;
                        $totalMatched++;
                    }
                } else {
                    $notFound[] = $file;
                }
            }

            $this->line("  ✓ Copied: {$matched}");
            if (count($notFound) > 0) {
                $this->warn("  ✗ Not found: " . count($notFound));
                foreach (array_slice($notFound, 0, 3) as $nf) {
                    $this->line("     - {$nf}");
                }
            }
        }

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

        $zip->close();
        $this->newLine();
        $this->info("Total files extracted: {$totalMatched}");
        $this->info('Done!');

        return Command::SUCCESS;
    }
}
