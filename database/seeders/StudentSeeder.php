<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Test student added directly by admin (for marksheet/certificate flow)
        DB::table('studentpersonaldetails')->insert([
            'application_no'               => 1000000001,
            'applicant_enrollment_no'      => 'G100000001',
            'applicant_first_name'         => 'Rahul',
            'applicant_last_name'          => 'Sharma',
            'applicant_father_name'        => 'Ramesh Sharma',
            'applicant_mother_name'        => 'Sunita Sharma',
            'applicant_mobile_no'          => '9876543210',
            'applicant_email_id'           => 'rahul.sharma@example.com',
            'applicant_aadhaar_no'         => '123456789012',
            'applicant_caste'              => 'General',
            'applicant_gender'             => 'Male',
            'applicant_religion'           => 'Hindu',
            'applicant_physicallychallenged' => 'No',
            'applicant_blood_grp'          => 'B+',
            'applicant_course_department'  => 'Computer Science',
            'applicant_course'             => 'Bachelor of Computer Applications',
            'applicant_course_month'       => 'July',
            'applicant_course_session'     => '2024-25',
            'applicant_nationality'        => 'Indian',
            'applicant_district'           => 'Pune',
            'applicant_village'            => 'Hadapsar',
            'applicant_post'               => 'Hadapsar',
            'applicant_state'              => 'Maharashtra',
            'applicant_city'               => 'Pune',
            'applicant_zip'                => '411028',
            'applicant_dob'                => '2000-05-15',
            'applicant_profile'            => null,
            'applicant_aadhaar'            => null,
            'institute_name'               => 'Global Institute of Technology',
            'status'                       => 'approved',
            'rejected_reason'              => null,
            'serial_no'                    => '10001',
            'certificate_no'               => '20001',
            'barcode_no'                   => '300000000001',
        ]);

        // Test online application (for approve/reject flow)
        DB::table('online_applications')->insert([
            'online_applicant_enrollment_no'    => 'G200000001',
            'online_applicant_applicstion_no'   => 2000000001,
            'online_applicant_name'             => 'Priya Patel',
            'online_applicant_father_name'      => 'Suresh Patel',
            'online_applicant_mother_name'      => 'Meena Patel',
            'online_applicant_mobile_no'        => '9123456780',
            'online_applicant_email_id'         => 'priya.patel@example.com',
            'online_applicant_aadhaar'          => '987654321012',
            'online_applicant_caste'            => 'OBC',
            'online_applicant_gender'           => 'Female',
            'online_applicant_religion'         => 'Hindu',
            'online_applicant_physical_status'  => 'No',
            'online_applicant_bg'               => 'A+',
            'online_applicant_cd'               => 'Computer Science',
            'online_applicant_nationality'      => 'Indian',
            'online_applicant_district'         => 'Mumbai',
            'online_applicant_village'          => 'Andheri',
            'online_applicant_city'             => 'Mumbai',
            'online_applicant_zip'              => '400053',
            'online_applicant_chcourse'         => 'Bachelor of Computer Applications',
            'online_applicant_csession'         => '2024-25',
            'online_applicant_chmonths'         => 'July',
            'online_applicant_dob'              => '2001-08-20',
            'online_applicant_post'             => 'Andheri',
            'online_applicant_state'            => 'Maharashtra',
            'online_applicant_profile'          => null,
            'online_applicant_aadhaar_document' => null,
            'status'                            => 'pending',
            'rejected_reason'                   => null,
            'applicant_institute'               => 'Global Institute of Technology',
        ]);
    }
}
