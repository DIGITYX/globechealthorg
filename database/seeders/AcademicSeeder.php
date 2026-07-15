<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('create_department')->insert([
            'academic_department_name'    => 'Computer Science',
            'academic_department_content' => 'Department of Computer Science and Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('create_courses')->insert([
            'choose_course'              => 'UG',
            'academic_course_name'       => 'Bachelor of Computer Applications',
            'academic_course_short_name' => 'BCA',
            'choose_eligibility'         => '12th Pass',
            'choose_duration'            => '3 Years',
            'choose_sem_or_year'         => 'Semester',
            'choose_sem_or_year_count'   => '6',
            'academic_admission_fees'    => 5000.00,
            'academic_registration_fees' => 1000.00,
            'academic_semoryearly_fees'  => 15000.00,
            'academic_total_fees'        => 96000.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('syllabus')->insert([
            'department'          => 'Computer Science',
            'course'              => 'BCA',
            'semester'            => '1',
            'subject_name'        => 'Fundamentals of Computer',
            'theory_max_marks'    => 100,
            'theory_max_hours'    => 3,
            'practical_max_marks' => 50,
            'practical_max_hours' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('add_sign')->insert([
            'examination_controller' => 'Dr. John Smith',
            'prepared_by'            => 'Prof. Alice Brown',
            'checked_by'             => 'Prof. Bob Wilson',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
