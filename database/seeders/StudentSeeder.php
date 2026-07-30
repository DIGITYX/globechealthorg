<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // ──────────────────────────────────────────────────────
        // Test students added directly by admin (studentpersonaldetails)
        // Each has enrollment_no, email, mobile & DOB so they can log in
        // ──────────────────────────────────────────────────────

        // Student 1 – Admin-direct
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

        // Student 2 – Admin-direct (approved)
        DB::table('studentpersonaldetails')->insert([
            'application_no'               => 1000000002,
            'applicant_enrollment_no'      => 'G100000002',
            'applicant_first_name'         => 'Anjali',
            'applicant_last_name'          => 'Verma',
            'applicant_father_name'        => 'Rajesh Verma',
            'applicant_mother_name'        => 'Geeta Verma',
            'applicant_mobile_no'          => '9876543211',
            'applicant_email_id'           => 'anjali.verma@example.com',
            'applicant_aadhaar_no'         => '123456789013',
            'applicant_caste'              => 'OBC',
            'applicant_gender'             => 'Female',
            'applicant_religion'           => 'Hindu',
            'applicant_physicallychallenged' => 'No',
            'applicant_blood_grp'          => 'A+',
            'applicant_course_department'  => 'Nursing',
            'applicant_course'             => 'Bachelor of Science in Nursing',
            'applicant_course_month'       => 'January',
            'applicant_course_session'     => '2024-25',
            'applicant_nationality'        => 'Indian',
            'applicant_district'           => 'Delhi',
            'applicant_village'            => 'Dwarka',
            'applicant_post'               => 'Dwarka',
            'applicant_state'              => 'Delhi',
            'applicant_city'               => 'New Delhi',
            'applicant_zip'                => '110075',
            'applicant_dob'                => '1999-11-20',
            'applicant_profile'            => null,
            'applicant_aadhaar'            => null,
            'institute_name'               => 'Global Institute of Technology',
            'status'                       => 'approved',
            'rejected_reason'              => null,
            'serial_no'                    => '10002',
            'certificate_no'               => '20002',
            'barcode_no'                   => '300000000002',
        ]);

        // ──────────────────────────────────────────────────────
        // Test institute-managed student (institutestudentpersonaldetails)
        // ──────────────────────────────────────────────────────
        DB::table('institutestudentpersonaldetails')->insert([
            'application_no'               => 3000000001,
            'applicant_enrollment_no'      => 'G300000001',
            'applicant_first_name'         => 'Vikram',
            'applicant_last_name'          => 'Singh',
            'applicant_father_name'        => 'Amar Singh',
            'applicant_mother_name'        => 'Kavita Singh',
            'applicant_mobile_no'          => '9876543212',
            'applicant_email_id'           => 'vikram.singh@example.com',
            'applicant_aadhaar_no'         => '123456789014',
            'applicant_caste'              => 'General',
            'applicant_gender'             => 'Male',
            'applicant_religion'           => 'Sikh',
            'applicant_physicallychallenged' => 'No',
            'applicant_blood_grp'          => 'O+',
            'applicant_course_department'  => 'Pharmacy',
            'applicant_course'             => 'Diploma in Pharmacy',
            'applicant_course_month'       => 'July',
            'applicant_course_session'     => '2025-26',
            'applicant_nationality'        => 'Indian',
            'applicant_district'           => 'Jaipur',
            'applicant_village'            => 'Malviya Nagar',
            'applicant_post'               => 'Malviya Nagar',
            'applicant_state'              => 'Rajasthan',
            'applicant_city'               => 'Jaipur',
            'applicant_zip'                => '302017',
            'applicant_dob'                => '2001-03-10',
            'applicant_profile'            => null,
            'applicant_aadhaar'            => null,
            'institute_name'               => 'Global Institute of Technology',
            'status'                       => 'approved',
            'rejected_reason'              => null,
        ]);

        // ──────────────────────────────────────────────────────
        // Test online application (for approve/reject flow)
        // ──────────────────────────────────────────────────────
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

        // Online student 2 – approved
        DB::table('online_applications')->insert([
            'online_applicant_enrollment_no'    => 'G200000002',
            'online_applicant_applicstion_no'   => 2000000002,
            'online_applicant_name'             => 'Amit Kumar',
            'online_applicant_father_name'      => 'Sushil Kumar',
            'online_applicant_mother_name'      => 'Sarita Devi',
            'online_applicant_mobile_no'        => '9123456781',
            'online_applicant_email_id'         => 'amit.kumar@example.com',
            'online_applicant_aadhaar'          => '987654321013',
            'online_applicant_caste'            => 'General',
            'online_applicant_gender'           => 'Male',
            'online_applicant_religion'         => 'Hindu',
            'online_applicant_physical_status'  => 'No',
            'online_applicant_bg'               => 'B+',
            'online_applicant_cd'               => 'Physiotherapy',
            'online_applicant_nationality'      => 'Indian',
            'online_applicant_district'         => 'Lucknow',
            'online_applicant_village'          => 'Gomti Nagar',
            'online_applicant_city'             => 'Lucknow',
            'online_applicant_zip'              => '226010',
            'online_applicant_chcourse'         => 'Bachelor of Physiotherapy',
            'online_applicant_csession'         => '2025-26',
            'online_applicant_chmonths'         => 'July',
            'online_applicant_dob'              => '2002-04-15',
            'online_applicant_post'             => 'Gomti Nagar',
            'online_applicant_state'            => 'Uttar Pradesh',
            'online_applicant_profile'          => null,
            'online_applicant_aadhaar_document' => null,
            'status'                            => 'approved',
            'rejected_reason'                   => null,
            'applicant_institute'               => 'Global Institute of Technology',
        ]);
    }
}
