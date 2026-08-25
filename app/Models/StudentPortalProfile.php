<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPortalProfile extends Model
{
    use HasFactory;

    protected $table = 'student_portal_profiles';

    protected $fillable = [
        'enrollment_no',
        'student_type',
        'full_name',
        'father_name',
        'email',
        'mobile',
        'dob',
        'course',
        'institute',
        'session',
        'address',
        'profile_image',
        'status',
    ];

    /**
     * Find or create a portal profile from any student type.
     * Syncs data from the source table on every login.
     */
    public static function syncFromStudent($enrollmentNo, string $studentType): self
    {
        $student = self::findStudentRecord($enrollmentNo, $studentType);
        if (!$student) {
            abort(404, 'Student not found');
        }

        $data = self::mapStudentData($student, $studentType);

        return static::updateOrCreate(
            ['enrollment_no' => $enrollmentNo],
            array_merge($data, ['student_type' => $studentType])
        );
    }

    /**
     * Find the raw student record from the appropriate table.
     */
    public static function findStudentRecord(string $enrollmentNo, string $studentType)
    {
        return match ($studentType) {
            'admin' => StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first(),
            'institute' => InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first(),
            'online' => OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)->first(),
            'old_institute' => OldStudentfromInstituteNew::where('enrollment_no', $enrollmentNo)->first(),
            'old_admin' => OldStudentfromNew::where('enrollment_no', $enrollmentNo)->first(),
            '226_institute' => OldStudentfromInstituteNew226::where('enrollment_no', $enrollmentNo)->first(),
            '226_admin' => OldStudentfromNew226::where('enrollment_no', $enrollmentNo)->first(),
            default => null,
        };
    }

    /**
     * Map student data from any source table to unified portal fields.
     */
    public static function mapStudentData($student, string $studentType): array
    {
        return match ($studentType) {
            'admin' => [
                'full_name'    => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'father_name'  => $student->applicant_father_name ?? '',
                'email'        => $student->applicant_email_id ?? '',
                'mobile'       => $student->applicant_mobile_no ?? '',
                'dob'          => self::normalizeDate($student->applicant_dob),
                'course'       => $student->applicant_course ?? '',
                'institute'    => $student->institute_name ?? '',
                'session'      => $student->applicant_course_session ?? '',
                'address'      => trim(implode(', ', array_filter([
                    $student->applicant_village, $student->applicant_post,
                    $student->applicant_city, $student->applicant_district,
                    $student->applicant_state, $student->applicant_zip ? '- ' . $student->applicant_zip : null,
                ]))),
                'profile_image' => $student->applicant_profile ?? '',
                'status'       => $student->status ?? 'pending',
            ],
            'institute' => [
                'full_name'    => trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                'father_name'  => $student->applicant_father_name ?? '',
                'email'        => $student->applicant_email_id ?? '',
                'mobile'       => $student->applicant_mobile_no ?? '',
                'dob'          => self::normalizeDate($student->applicant_dob),
                'course'       => $student->applicant_course ?? '',
                'institute'    => $student->institute_name ?? '',
                'session'      => $student->applicant_course_session ?? '',
                'address'      => trim(implode(', ', array_filter([
                    $student->applicant_village, $student->applicant_post,
                    $student->applicant_city, $student->applicant_district,
                    $student->applicant_state, $student->applicant_zip ? '- ' . $student->applicant_zip : null,
                ]))),
                'profile_image' => $student->applicant_profile ?? '',
                'status'       => $student->status ?? 'pending',
            ],
            'online' => [
                'full_name'    => $student->online_applicant_name ?? '',
                'father_name'  => $student->online_applicant_father_name ?? '',
                'email'        => $student->online_applicant_email_id ?? '',
                'mobile'       => $student->online_applicant_mobile_no ?? '',
                'dob'          => self::normalizeDate($student->online_applicant_dob),
                'course'       => $student->online_applicant_chcourse ?? '',
                'institute'    => $student->online_applicant_institute ?? '',
                'session'      => $student->online_applicant_session ?? '',
                'address'      => $student->online_applicant_address ?? '',
                'profile_image' => $student->online_applicant_profile ?? '',
                'status'       => $student->status ?? 'pending',
            ],
            default => self::mapOldStudentData($student),
        };
    }

    /**
     * Normalize any date string to Y-m-d format for MySQL.
     */
    protected static function normalizeDate($date): ?string
    {
        if (!$date || trim($date) === '') return null;
        $date = trim($date);
        // Already Y-m-d
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return $date;
        // d-m-Y or d/m/Y
        if (preg_match('/^(\d{1,2})[\-\/](\d{1,2})[\-\/](\d{4})$/', $date, $m)) {
            return $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
        }
        // Try Carbon parse as fallback
        try { return \Carbon\Carbon::parse($date)->format('Y-m-d'); } catch (\Exception $e) { return null; }
    }

    /**
     * Map old/22-26 student data (shared field names).
     */
    protected static function mapOldStudentData($student): array
    {
        $nameParts = preg_split('/\s+/', trim((string) ($student->old_name ?? '')), 2);
        return [
            'full_name'    => $student->old_name ?? '',
            'father_name'  => $student->old_fathername ?? '',
            'email'        => $student->old_email ?? '',
            'mobile'       => $student->old_mobile_number ?? '',
            'dob'          => self::normalizeDate($student->old_dob),
            'course'       => $student->old_course ?? '',
            'institute'    => $student->old_centre ?? '',
            'session'      => $student->old_session ?? '',
            'address'      => trim(implode(', ', array_filter([
                $student->old_village, $student->old_post,
                $student->old_city, $student->old_district,
                $student->old_state, $student->old_zip ? '- ' . $student->old_zip : null,
            ]))),
            'profile_image' => $student->old_profile_img ?? '',
            'status'       => $student->status ?? 'approved',
        ];
    }
}
