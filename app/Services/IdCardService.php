<?php

namespace App\Services;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\CreateCourse;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\StudentPersonalDetails;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class IdCardService
{
    /**
     * Month/year dates printed on a new-student ID card.
     *
     *   Issued On   — the admission month and year. The admission batch
     *                 (applicant_course_month) is the month the student was
     *                 admitted into; the year comes from applicant_course_year,
     *                 else the session start, else the record's created date.
     *   Valid Up To — Issued On plus the course duration taken from the
     *                 course master ("3 Months" on a June admission → Sep/2026).
     *
     * Only month and year are returned ("Jun/2026"); the day is meaningless on
     * these cards. Either value is null when it cannot be determined.
     *
     * @return array{issued_on: ?string, valid_to: ?string}
     */
    public static function cardDates($student): array
    {
        $issued = self::admissionMonth($student);
        $months = self::courseDurationMonths($student->applicant_course ?? null);

        return [
            'issued_on' => $issued ? $issued->format('M/Y') : null,
            'valid_to' => $issued && $months
                ? $issued->copy()->addMonths($months)->format('M/Y')
                : null,
        ];
    }

    /** First day of the month the student was admitted in. */
    private static function admissionMonth($student): ?Carbon
    {
        $created = $student->created_at ? Carbon::parse($student->created_at) : null;

        $year = null;
        foreach ([$student->applicant_course_year ?? null, $student->applicant_course_session ?? null] as $candidate) {
            if (preg_match('/\d{4}/', (string) $candidate, $match)) {
                $year = (int) $match[0];
                break;
            }
        }
        $year = $year ?? $created?->year;

        $month = self::monthNumber($student->applicant_course_month ?? null)
            ?? $created?->month;

        if (! $year || ! $month) {
            return null;
        }

        return Carbon::create($year, $month, 1, 0, 0, 0);
    }

    /** Month name (June / Jun / June 2026) or 1-12 → month number. */
    private static function monthNumber(?string $value): ?int
    {
        $value = strtolower(trim((string) $value));
        if ($value === '') {
            return null;
        }

        if (preg_match('/^\d{1,2}$/', $value) && (int) $value >= 1 && (int) $value <= 12) {
            return (int) $value;
        }

        $months = [
            'january' => 1, 'jan' => 1, 'february' => 2, 'feb' => 2,
            'march' => 3, 'mar' => 3, 'april' => 4, 'apr' => 4,
            'may' => 5, 'june' => 6, 'jun' => 6, 'july' => 7, 'jul' => 7,
            'august' => 8, 'aug' => 8, 'september' => 9, 'sep' => 9, 'sept' => 9,
            'october' => 10, 'oct' => 10, 'november' => 11, 'nov' => 11,
            'december' => 12, 'dec' => 12,
        ];

        foreach ($months as $name => $number) {
            if (preg_match('/\b' . $name . '\b/', $value)) {
                return $number;
            }
        }

        return null;
    }

    /** Course length in months from the course master ("3 Months", "1 Year"). */
    private static function courseDurationMonths(?string $course): ?int
    {
        if (! $course) {
            return null;
        }

        $duration = CreateCourse::where('academic_course_name', $course)->value('choose_duration');

        if (! $duration || ! preg_match('/(\d+(?:\.\d+)?)\s*(month|year)/i', (string) $duration, $match)) {
            return null;
        }

        $amount = (float) $match[1];

        return (int) round(stripos($match[2], 'year') === 0 ? $amount * 12 : $amount);
    }

    /**
     * Generate an ID card as JPEG for a student.
     * Returns the storage path of the generated image, or null on failure.
     */
    public function generateForStudent($student): ?string
    {
        try {
            $instituteName = $student->institute_name ?? 'Institute';
            $institute = AddInstitute::where('institute_name', $instituteName)->first();
            $sign = AddSign::first();

            $data = [
                'student' => $student,
                'institute_name' => $instituteName,
                'institute_logo' => $institute->institute_logo ?? null,
                'institute_address' => $institute->institute_address ?? ($institute->institute_city ?? ''),
                'institute_code' => $institute->institute_code ?? '',
                'theme' => [
                    'primary' => '#7A0C12',
                    'secondary' => '#F4B400',
                    'primary_light' => '#A3151E',
                ],
                'director_signature' => $sign->director_academics ?? null,
                'official_stamp' => $sign->stamp_pic ?? null,
                'batch' => '',
                'year' => $student->applicant_course_year ?? '—',
                'session' => $student->applicant_course_session ?? '—',
                'validity_from' => $student->applicant_course_session ?? 'Issue Date',
                // Month/year only: admission month → admission + course duration.
                'issued_on' => self::cardDates($student)['issued_on'],
                'validity_to' => self::cardDates($student)['valid_to'] ?? 'Ongoing',
                'blood_group' => $student->applicant_blood_grp ?? '—',
                'course_code' => $student->applicant_course ?? '—',
            ];

            $html = view('idcard.student-id-card', $data)->render();

            $filename = 'idcards/' . $student->applicant_enrollment_no . '.jpg';
            $path = Storage::disk('public')->path($filename);

            // Ensure directory exists
            $dir = dirname($path);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            Browsershot::html($html)
                ->windowSize(1013, 638)
                ->deviceScaleFactor(2)
                ->quality(90)
                ->setChromePath('C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe')
                ->save($path);

            return $filename;
        } catch (\Exception $e) {
            \Log::error('ID Card generation failed: ' . $e->getMessage());
            return null;
        }
    }
}
