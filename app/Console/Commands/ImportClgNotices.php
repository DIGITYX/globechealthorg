<?php

namespace App\Console\Commands;

use App\Models\NoticeContent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ImportClgNotices extends Command
{
    protected $signature = 'clg:import-notices
        {sql? : Path to clg_notice.sql (defaults to clg_notice.sql in project root)}
        {zip? : Path to a zip to search (defaults to searching student.zip and file.zip)}
        {--fresh : Delete previously imported notices before re-importing}';

    protected $description = 'Import clg_notice data into notice_contents, then extract referenced files (notice PDFs/docs + clg_marksheet profile images) from student.zip / file.zip';

    private array $zipFiles = [];

    public function handle(): int
    {
        $sqlPath = $this->argument('sql') ?? 'clg_notice.sql';
        if (!$this->isAbsolute($sqlPath)) {
            $sqlPath = base_path($sqlPath);
        }
        if (!file_exists($sqlPath)) {
            $this->error("SQL file not found: {$sqlPath}");
            return Command::FAILURE;
        }

        // ── 1. Make sure clg_notice exists (create from the dump when missing) ──
        if (!Schema::hasTable('clg_notice')) {
            $this->info('clg_notice table not present — creating it from the SQL dump...');
            DB::unprepared(file_get_contents($sqlPath));
        }
        $this->line('clg_notice rows: ' . DB::table('clg_notice')->count());

        // ── 2. Migrate clg_notice → notice_contents ──
        if ($this->option('fresh')) {
            $deleted = NoticeContent::query()->delete();
            $this->line("Deleted {$deleted} existing notice_contents rows (--fresh).");
        }

        $rows = DB::table('clg_notice')->where('deleted', 0)->get();
        $existing = NoticeContent::pluck('notice_content')->flip();
        $inserted = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $content = trim((string) $row->notice);
            if ($content === '' || isset($existing[$content])) {
                $skipped++;
                continue;
            }

            // notice_status = 1 → "new" notice: keep it flagged as new for 30 days
            // after its creation date (same shape the notice UI expects).
            $newUntil = null;
            if ((int) $row->notice_status === 1 && !empty($row->notice_created)) {
                $newUntil = date('Y-m-d', strtotime($row->notice_created . ' +30 days'));
            }

            NoticeContent::create([
                'notice_content' => $content,
                // Notice files are stored in the landingnotice folder (same place
                // the admin notice upload stores them) — prefix so the public URL
                // /storage/landingnotice/<file> resolves.
                'notice_file'    => !empty($row->notice_file)
                    ? 'landingnotice/' . basename($row->notice_file)
                    : '',
                'new_until'      => $newUntil,
                'created_at'     => $row->notice_created ?? now(),
                'updated_at'     => now(),
            ]);

            $existing[$content] = true;
            $inserted++;
        }

        $this->newLine();
        $this->info("Imported {$inserted} notices (skipped {$skipped} blank/duplicate).");
        $this->line('Notice contents now in table: ' . NoticeContent::count());

        // ── 3. Extract referenced files from the zips (student.zip + file.zip) ──
        // Notice PDFs live in file.zip; marksheet profile images in student.zip.
        // Index every available zip by basename so any referenced file is found.
        $zipPaths = [];
        $argZip = $this->argument('zip');
        if ($argZip) {
            $zipPaths[] = $this->isAbsolute($argZip) ? $argZip : base_path($argZip);
        } else {
            foreach (['student.zip', 'file.zip'] as $candidate) {
                $path = base_path($candidate);
                if (file_exists($path)) {
                    $zipPaths[] = $path;
                }
            }
        }

        if (count($zipPaths) === 0) {
            $this->warn('No zip files found — skipping file extraction.');
            return Command::SUCCESS;
        }

        $this->newLine();
        $this->info('Searching zips: ' . implode(', ', $zipPaths));

        // Index all zip entries by basename for lookup.
        $this->zipFiles = [];
        $this->zipHandles = [];
        foreach ($zipPaths as $zipPath) {
            if (!file_exists($zipPath)) {
                $this->warn("Zip not found: {$zipPath}");
                continue;
            }
            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                $this->error("Failed to open zip file: {$zipPath}");
                continue;
            }
            $this->zipHandles[] = $zip;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (!isset($this->zipFiles[basename($name)])) {
                    $this->zipFiles[basename($name)] = ['zip' => $zip, 'name' => $name];
                }
            }
        }
        $this->line('Total unique files across zips: ' . count($this->zipFiles));

        // ── 3a. Notice files (PDFs/docs) referenced by clg_notice.notice_file ──
        $noticeDir = Storage::disk('public')->path('landingnotice');
        $publicNoticeDir = public_path('storage/landingnotice');
        if (!is_dir($noticeDir)) mkdir($noticeDir, 0755, true);
        if (!is_dir($publicNoticeDir)) mkdir($publicNoticeDir, 0755, true);

        $noticeFiles = DB::table('clg_notice')
            ->where('deleted', 0)
            ->whereNotNull('notice_file')
            ->where('notice_file', '!=', '')
            ->pluck('notice_file')
            ->unique()
            ->values();

        $this->newLine();
        $this->line('--- Notice files referenced by clg_notice.notice_file (' . $noticeFiles->count() . ') ---');
        $matchedNotice = $this->extractFromZip($noticeDir, 'landingnotice', $noticeFiles->toArray(), $publicNoticeDir);

        // ── 3b. clg_marksheet profile images (old-view marksheet photos) ──
        $targetDir = Storage::disk('public')->path('old_student');
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $publicStorage = public_path('storage/old_student');
        if (!is_dir($publicStorage)) mkdir($publicStorage, 0755, true);

        $marksheetImages = DB::table('clg_marksheet')
            ->whereNotNull('profile_image')
            ->where('profile_image', '!=', '')
            ->pluck('profile_image')
            ->unique()
            ->values();

        $this->newLine();
        $this->line('--- clg_marksheet profile images (' . $marksheetImages->count() . ') ---');
        $matchedMarksheet = $this->extractFromZip($targetDir, 'old_student', $marksheetImages->toArray(), $publicStorage);

        $this->newLine();
        $this->info("Extraction done — notice files: {$matchedNotice}, marksheet images: {$matchedMarksheet}.");

        foreach ($this->zipHandles as $zip) {
            $zip->close();
        }

        return Command::SUCCESS;
    }

    /**
     * Copies every referenced file from the zip into the target folder (and the
     * public/storage mirror used by Windows/XAMPP).
     */
    private function extractFromZip(string $targetDir, string $label, array $filenames, string $publicMirrorDir): int
    {
        $matched = 0;
        $notFound = [];

        foreach ($filenames as $file) {
            $filename = basename((string) $file);
            if ($filename === '' || !isset($this->zipFiles[$filename])) {
                $notFound[] = $file;
                continue;
            }
            $entry = $this->zipFiles[$filename];
            $content = $entry['zip']->getFromName($entry['name']);
            if ($content === false) {
                $notFound[] = $file;
                continue;
            }
            $dest = $targetDir . '/' . $filename;
            file_put_contents($dest, $content);
            // Mirror to public/storage/... so Windows/XAMPP serving also works.
            if (!file_exists($publicMirrorDir . '/' . $filename)) {
                copy($dest, $publicMirrorDir . '/' . $filename);
            }
            $matched++;
        }

        $this->line("  ✓ Copied: {$matched}");
        if (count($notFound) > 0) {
            $this->warn('  ✗ Not found in zip: ' . count($notFound));
            foreach (array_slice($notFound, 0, 5) as $nf) {
                $this->line('     - ' . $nf);
            }
        }

        return $matched;
    }

    private array $zipHandles = [];

    private function isAbsolute(string $path): bool
    {
        return str_starts_with($path, '/')
            || (bool) preg_match('/^[A-Za-z]:[\\\\\\/]/', $path);
    }
}
