<?php

namespace App\Console\Commands;

use App\Models\AddInstitute;
use App\Models\InstituteLegacyData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ImportClgInstitutes extends Command
{
    protected $signature = 'clg:import-institutes {file? : Path to clg_centerlist.sql (defaults to clg_centerlist.sql in project root)}';
    protected $description = 'Import institutes from clg_centerlist.sql into add_institute. institute_code = center_code; extra fields (barcode, serial no, affiliation no, renewal dates) are stored as institute_legacy_data key-value rows (archive only).';

    public function handle(): int
    {
        $file = $this->argument('file') ?? 'clg_centerlist.sql';
        if (!str_starts_with($file, '/') && !preg_match('/^[A-Za-z]:/', $file)) {
            $file = base_path($file);
        }
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        $rows = $this->parseInserts($file);
        $this->info("Parsed " . count($rows) . " institute rows from {$file}");
        $this->newLine();

        $created = 0;
        $updated = 0;
        foreach ($rows as $r) {
            $name = trim($r['institute_name'] ?? '');
            $email = trim($r['email_id'] ?? '');
            $code = trim($r['center_code'] ?? '');
            $phone = trim($r['mobile_no'] ?? '');
            $pwd = trim($r['password'] ?? '');

            if ($name === '') {
                $this->warn("  ✗ Skipping row with empty institute_name");
                continue;
            }

            $endDate = $this->cleanDate($r['renewal_date'] ?? null) ?: $this->cleanDate($r['next_renewal_date'] ?? null);

            // Check if institute already exists by name, email or code
            $existing = AddInstitute::where(function ($q) use ($name, $email, $code) {
                $q->where('institute_name', $name)
                    ->orWhere('institute_email', $email);
                if ($code !== '') {
                    $q->orWhere('institute_code', $code);
                }
            })->first();

            if ($existing) {
                // ── UPDATE existing institute ──
                $existing->update([
                    'institute_name' => $name,
                    'institute_email' => $email,
                    'institute_date' => $this->cleanDate($r['affiliation_date'] ?? null),
                    'institute_end_date' => $endDate,
                    'institute_code' => $code !== '' ? $code : $existing->institute_code,
                    'institute_logo' => trim($r['profile'] ?? '') ?: $existing->institute_logo,
                    'institute_phone' => $phone !== '' ? $phone : $existing->institute_phone,
                    'institute_address' => trim($r['institute_address'] ?? '') ?: $existing->institute_address,
                    'institute_status' => 'active',
                ]);

                // Delete old legacy data and re-insert fresh
                InstituteLegacyData::where('institute_id', $existing->id)->delete();
                $institute = $existing;
                $this->line("  ↻ Updated (id={$existing->id}): {$name}");
            } else {
                // ── CREATE new institute ──
                $institute = AddInstitute::create([
                    'institute_name' => $name,
                    'institute_email' => $email,
                    'institute_date' => $this->cleanDate($r['affiliation_date'] ?? null),
                    'institute_end_date' => $endDate,
                    'password' => $pwd !== '' ? Hash::make($pwd) : Hash::make('Institute@123'),
                    'password_show' => $pwd !== '' ? $pwd : 'Institute@123',
                    'institute_code' => $code !== '' ? $code : $this->generateCode(),
                    'institute_logo' => trim($r['profile'] ?? '') ?: null,
                    'institute_phone' => $phone !== '' ? $phone : null,
                    'institute_address' => trim($r['institute_address'] ?? '') ?: null,
                    'institute_years' => null,
                    'institute_status' => 'active',
                    'center_fee_type' => null,
                ]);
                $this->line("  ✓ Created: {$name} | code={$institute->institute_code}");
            }

            // Store the legacy fields as key-value rows (always fresh)
            $extras = [
                'serial_no' => $r['serial_no'] ?? null,
                'affiliation_no' => $r['affiliation_no'] ?? null,
                'renew_affiliation_no' => $r['renew_affiliation_no'] ?? null,
                'barcode_serial_no' => $r['barcode_serial_no'] ?? null,
                'new_serial_no' => $r['new_serial_no'] ?? null,
                'affiliation_date' => $this->cleanDate($r['affiliation_date'] ?? null),
                'renewal_date' => $this->cleanDate($r['renewal_date'] ?? null),
                'affiliation_renewal_date' => $this->cleanDate($r['affiliation_renewal_date'] ?? null),
                'next_renewal_date' => $this->cleanDate($r['next_renewal_date'] ?? null),
                'exam_month' => $r['exam_month'] ?? null,
                'grade' => $r['grade'] ?? null,
                'center_code' => $code,
                'center_name' => $r['center_name'] ?? null,
                'institute_address' => trim($r['institute_address'] ?? '') ?: null,
            ];
            foreach ($extras as $fieldType => $value) {
                $value = trim((string) $value);
                if ($value === '') continue;
                InstituteLegacyData::create([
                    'institute_id' => $institute->id,
                    'field_type' => $fieldType,
                    'value' => $value,
                ]);
            }

            if ($existing) {
                $updated++;
            } else {
                $created++;
            }
        }

        $this->newLine();
        $this->info("Created: {$created}, Updated: {$updated}");
        $this->info('Done!');

        return Command::SUCCESS;
    }

    private function parseInserts(string $file): array
    {
        $sql = file_get_contents($file);
        preg_match_all("/INSERT INTO `clg_centerlist` \\(([^)]+)\\) VALUES\\s*(.*?);/s", $sql, $m, PREG_SET_ORDER);
        $rows = [];
        foreach ($m as $ins) {
            $cols = array_map(fn ($c) => trim($c, " `"), explode(',', $ins[1]));
            $parts = preg_split("/\n(?=\s*\()/", trim($ins[2]));
            foreach ($parts as $p) {
                $p = rtrim(rtrim(trim($p), ','), ';');
                if ($p === '' || $p[0] !== '(' || substr($p, -1) !== ')') continue;
                $vals = $this->tokenize(substr($p, 1, -1));
                if (count($cols) === count($vals)) {
                    $rows[] = array_combine($cols, $vals);
                }
            }
        }
        return $rows;
    }

    private function tokenize(string $inner): array
    {
        $vals = []; $cur = ''; $len = strlen($inner); $inStr = false;
        for ($i = 0; $i < $len; $i++) {
            $ch = $inner[$i];
            if ($inStr) {
                if ($ch === '\\' && $i + 1 < $len) { $cur .= $inner[$i + 1]; $i++; }
                elseif ($ch === "'") { $inStr = false; }
                else $cur .= $ch;
            } else {
                if ($ch === "'") { $inStr = true; $cur .= $ch; }
                elseif ($ch === ',') { $vals[] = $this->normalize($cur); $cur = ''; }
                else $cur .= $ch;
            }
        }
        $vals[] = $this->normalize($cur);
        return $vals;
    }

    private function normalize(string $v): ?string
    {
        $v = trim($v);
        if ($v === 'NULL') return null;
        if (substr($v, 0, 1) === "'") $v = substr($v, 1);
        return $v;
    }

    private function cleanDate(?string $date): ?string
    {
        $date = trim((string) $date);
        if ($date === '' || $date === '0000-00-00') return null;
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return $date;
        $ts = strtotime(str_replace('/', '-', $date));
        return $ts ? date('Y-m-d', $ts) : null;
    }

    private function generateCode(): string
    {
        $last = AddInstitute::where('institute_code', 'LIKE', 'SDI%')
            ->orderByRaw('LENGTH(institute_code) DESC, institute_code DESC')
            ->first();
        if ($last) {
            $num = (int) substr($last->institute_code, 3);
            return sprintf('SDI%05d', $num + 1);
        }
        return 'SDI10101';
    }
}
