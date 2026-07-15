<?php

namespace App\Services;

use App\Models\AddInstitute;
use App\Models\AddSign;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\StudentPersonalDetails;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class IdCardService
{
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
                'validity_to' => date('d/m/Y', strtotime('+1 year')),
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
