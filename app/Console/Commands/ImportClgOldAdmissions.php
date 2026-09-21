<?php

namespace App\Console\Commands;

use App\Models\ClgAdmissionOld;
use App\Models\OldStudentfromInstituteNew;
use Illuminate\Console\Command;

class ImportClgOldAdmissions extends Command
{
    protected $signature = 'clg:import-old-admissions {--dry-run : Show what would be imported without writing anything} {--clean : Delete previously imported legacy students first, then re-import fresh}';

    protected $description = 'Import legacy students from clg_admission_old into oldstudents_fromnew_institute as approved, linked via legacy_clg_admission_id. Idempotent.';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');

        // ── Clean mode: remove previously imported legacy students ──
        if ($this->option('clean')) {
            $count = OldStudentfromInstituteNew::whereNotNull('legacy_clg_admission_id')->count();
            $this->line("  Clean: {$count} previously imported legacy student(s) found.");
            if (!$dry) {
                OldStudentfromInstituteNew::whereNotNull('legacy_clg_admission_id')->delete();
                $this->info("  Removed {$count} imported legacy student row(s).");
            }
            $this->newLine();
        }

        $rows = ClgAdmissionOld::whereNotNull('enrollment_number')
            ->where('enrollment_number', '!=', '')
            ->orderBy('id')
            ->get();

        $this->line('Source clg_admission_old rows with enrollment no: ' . $rows->count());
        $this->newLine();

        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $enrollment = trim((string) $row->enrollment_number);

            $existing = OldStudentfromInstituteNew::where('enrollment_no', $enrollment)
                ->orWhere('legacy_clg_admission_id', $row->id)
                ->first();

            if ($existing) {
                // Backfill legacy certificate identity for rows imported before
                // the certificate columns existed (idempotent, safe on re-run).
                $certSerial = trim((string) $row->certificate_serial_no) ?: null;
                $certBarcode = trim((string) $row->certificate_barcode_serial_no) ?: null;
                if ((!$existing->certificate_serial_no && $certSerial) || (!$existing->certificate_barcode && $certBarcode)) {
                    $existing->certificate_serial_no = $existing->certificate_serial_no ?: $certSerial;
                    $existing->certificate_barcode = $existing->certificate_barcode ?: $certBarcode;
                    $existing->save();
                    $this->line("  ↻ Backfilled legacy certificate serial: {$enrollment}");
                }

                $this->line("  ⏭  Skipped (already imported, id={$existing->id}): {$enrollment}");
                $skipped++;
                continue;
            }

            $data = $this->mapRow($row);

            if ($dry) {
                $this->line("  ● Would import: {$enrollment} — {$data['old_name']} | course={$data['old_course']}");
                $imported++;
                continue;
            }

            OldStudentfromInstituteNew::create($data);
            $imported++;
            $this->info("  ✓ Imported: {$enrollment} — {$data['old_name']}");
        }

        $this->newLine();
        $this->info("Imported: {$imported}, skipped (already existing): {$skipped}" . ($dry ? ' [DRY RUN — nothing written]' : ''));

        return Command::SUCCESS;
    }

    /**
     * Map a clg_admission_old row into an oldstudents_fromnew_institute record.
     */
    private function mapRow(ClgAdmissionOld $row): array
    {
        $mobile = preg_replace('/\D/', '', (string) $row->mobile_no);

        return [
            'old_name' => trim((string) ($row->name ?: $row->student_name)),
            'old_fathername' => trim((string) $row->father_name),
            'old_mothername' => trim((string) $row->mother_name),
            'old_email' => trim((string) $row->email_id),
            'old_mobile_number' => $mobile !== '' ? substr($mobile, 0, 10) : '',
            'old_aadhaar_no' => preg_replace('/\D/', '', (string) $row->aadhaar_number),
            'old_caste' => trim((string) $row->caste),
            'old_gender' => trim((string) $row->gender),
            'old_religion' => trim((string) $row->religion),
            'old_physicallychallenged' => trim((string) $row->challenged),
            'old_blood_grp' => trim((string) $row->blood),
            'old_course_department' => trim((string) ($row->departmentName ?: $row->department)),
            'old_course' => trim((string) ($row->courseName ?: $row->course)),
            'old_session' => trim((string) ($row->session ?: $row->session_session)),
            'old_months' => trim((string) $row->months),
            'old_nationality' => trim((string) $row->nationality),
            'old_centre' => trim((string) $row->center_name),
            'old_dob' => $this->cleanDate($row->dob),
            'old_profile_img' => trim((string) ($row->profile_image ?: $row->profile)) ?: null,
            'old_aadhaar_img' => trim((string) $row->adhaar_pdf) ?: null,
            'old_village' => '',
            'old_post' => '',
            'old_city' => trim((string) ($row->present_address ?: $row->address)),
            'old_district' => '',
            'old_zip' => preg_replace('/\D/', '', (string) ($row->present_pin_code ?: $row->pin)),
            'old_state' => trim((string) ($row->present_state ?: $row->states)),
            'serial_no' => trim((string) $row->serial_no),
            // Legacy certificate identity (clg_admission_old has its own certificate
            // fields — distinct from the marksheet serials). Null when the legacy
            // row never got a certificate (7 of 43 rows).
            'certificate_serial_no' => trim((string) $row->certificate_serial_no) ?: null,
            'certificate_barcode' => trim((string) $row->certificate_barcode_serial_no) ?: null,
            'bar_code' => trim((string) ($row->admission_no ?: $row->serial_no)),
            'application_no' => $this->uniqueApplicationNo(),
            'password' => $this->generateStrongPassword(8),
            'enrollment_no' => trim((string) $row->enrollment_number),
            'status' => 'approved',
            'legacy_clg_admission_id' => $row->id,
        ];
    }

    private function uniqueApplicationNo(): int
    {
        do {
            $no = random_int(1000000000, 9999999999);
        } while (OldStudentfromInstituteNew::where('application_no', $no)->exists());

        return $no;
    }

    private function generateStrongPassword(int $length = 8): string
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $special = '@#$!';
        $all = $upper . $lower . $digits . $special;
        $password = $upper[random_int(0, strlen($upper) - 1)]
            . $lower[random_int(0, strlen($lower) - 1)]
            . $digits[random_int(0, strlen($digits) - 1)]
            . $special[random_int(0, strlen($special) - 1)];
        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }
        return str_shuffle($password);
    }

    private function cleanDate(?string $date): ?string
    {
        $date = trim((string) $date);
        if ($date === '' || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $date, $m)) {
            return $m[0];
        }
        $ts = strtotime(str_replace('/', '-', $date));
        return $ts ? date('Y-m-d', $ts) : null;
    }
}
