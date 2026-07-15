<?php

namespace Tests\Feature;

use App\Models\InstituteStudentPersonalDetails;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstituteAdmissionRejectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejected_status_is_returned_in_admin_and_institute_lists(): void
    {
        InstituteStudentPersonalDetails::create([
            'application_no' => 1234567890,
            'applicant_enrollment_no' => 'G123456789',
            'applicant_first_name' => 'Test',
            'applicant_last_name' => 'User',
            'applicant_father_name' => 'Father',
            'applicant_mother_name' => 'Mother',
            'applicant_mobile_no' => '9876543210',
            'applicant_email_id' => 'test@example.com',
            'applicant_aadhaar_no' => '123456789012',
            'applicant_caste' => 'General',
            'applicant_gender' => 'Male',
            'applicant_religion' => 'Hindu',
            'applicant_physicallychallenged' => 'No',
            'applicant_blood_grp' => 'O+',
            'applicant_course_department' => 'Dept',
            'applicant_course' => 'Course',
            'applicant_course_month' => 'Jan',
            'applicant_course_session' => '2025-2026',
            'applicant_nationality' => 'Indian',
            'applicant_district' => 'District',
            'applicant_village' => 'Village',
            'applicant_post' => 'Post',
            'applicant_state' => 'State',
            'applicant_city' => 'City',
            'applicant_zip' => '123456',
            'applicant_dob' => '2000-01-01',
            'institute_name' => 'Test Institute',
            'status' => 'reject',
            'rejected_reason' => 'Test rejection',
        ]);

        $adminResponse = $this->getJson(route('admin-institute-admissions', ['status' => 'rejected']));
        $adminResponse->assertStatus(200);
        $this->assertCount(1, $adminResponse->json());

        $instituteResponse = $this->getJson(route('institute-my-students', ['status' => 'rejected']));
        $instituteResponse->assertStatus(200);
        $this->assertCount(1, $instituteResponse->json());
    }
}
