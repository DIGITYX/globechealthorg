<?php

namespace App\Console\Commands;

use App\Models\ClgDepartmentOld;
use App\Models\ClgSkillDevelopment;
use App\Models\ClgSubjectOld;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSemester;
use App\Models\ClgExamHeldOld;

use App\Models\ClgSessionOld;
use App\Models\AddInstitute;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SeedOldStudentTestData extends Command
{
    protected $signature = 'test:seed-old-student-flow';
    protected $description = 'Seed comprehensive test data for old student admission & marks flow';

    public function handle(): int
    {
        $this->info('Seeding test data for old student flows...');
        $this->newLine();

        // ── Phase 1: Create/ensure old department & course ──
        $department = ClgDepartmentOld::firstOrCreate(
            ['department' => 'Healthcare'],
            ['status' => 1, 'deleted' => 0]
        );
        $this->line("✅ Department: {$department->department}");

        $course = ClgSkillDevelopment::firstOrCreate(
            ['course' => 'Certificate in General Duty Assistant'],
            [
                'short_name' => 'CGDA',
                'duration' => '3 Months',
                'eligibility' => '8th Pass',
                'certification_body' => 'GHSC',
                'deleted' => 0,
                'student_fees' => 12000,
                'center_new_student_fees' => 1850,
                'center_old_student_fees' => 5000,
                'consultant_fees' => 3700,
                'department' => 'Healthcare',
            ]
        );
        $this->line("✅ Course: {$course->course}");

        // ── Phase 2: Create old syllabus subjects ──
        $subjects = [
            ['subject' => 'Introduction to Healthcare', 'subject_code' => 'HC-101', 'term' => 'First Year', 'theory_maximum_marks' => 100, 'practical_maximum_marks' => 50],
            ['subject' => 'Patient Care Basics', 'subject_code' => 'HC-102', 'term' => 'First Year', 'theory_maximum_marks' => 100, 'practical_maximum_marks' => 50],
            ['subject' => 'Medical Ethics', 'subject_code' => 'HC-103', 'term' => 'First Year', 'theory_maximum_marks' => 50, 'practical_maximum_marks' => 0],
            ['subject' => 'Advanced Patient Care', 'subject_code' => 'HC-201', 'term' => 'Second Year', 'theory_maximum_marks' => 100, 'practical_maximum_marks' => 50],
            ['subject' => 'Emergency Response', 'subject_code' => 'HC-202', 'term' => 'Second Year', 'theory_maximum_marks' => 100, 'practical_maximum_marks' => 100],
        ];

        $subjectIds = [];
        foreach ($subjects as $s) {
            $subj = ClgSubjectOld::firstOrCreate(
                ['subject' => $s['subject'], 'courseName' => $course->course],
                [
                    'subject_code' => $s['subject_code'],
                    'department' => $department->department,
                    'course' => $course->id,
                    'term' => $s['term'],
                    'duration' => '3 Months',
                    'theory_maximum_marks' => $s['theory_maximum_marks'],
                    'practical_maximum_marks' => $s['practical_maximum_marks'],
                    'status' => 1,
                    'deleted' => 0,
                ]
            );
            $subjectIds[] = $subj->id;
        }
        $this->line('✅ Syllabus: ' . count($subjects) . ' subjects created');

        // ── Phase 3: Create/ensure test institute ──
        $institute = AddInstitute::firstOrCreate(
            ['institute_email' => 'testold@institute.com'],
            [
                'institute_name' => 'Test Old Institute',
                'institute_code' => 'TSTOLD001',
                'institute_phone' => '9999999999',
                'password' => Hash::make('password'),
                'password_show' => 'password',
                'institute_address' => '123 Test Street',
                'institute_date' => '2025-01-01',
                'institute_end_date' => '2026-12-31',
            ]
        );
        $this->line("✅ Institute: {$institute->institute_name} (login: testold@institute.com / password)");

        // ── Phase 4: Create old student applications in various statuses ──
        $studentsData = [
            // [name, status, enrollment_no]
            ['Ravi Kumar', 'pending', 'OLD-ENR-PEND-001'],
            ['Priya Sharma', 'approved', 'OLD-ENR-001'],
            ['Amit Singh', 'approved', 'OLD-ENR-002'],
            ['Sunita Devi', 'rejected', 'OLD-ENR-REJ-001'],
            ['Vijay Patel', 'approved', 'OLD-ENR-003'],
        ];

        $studentIds = [];
        foreach ($studentsData as $i => $sd) {
            $student = OldStudentfromInstituteNew::firstOrCreate(
                ['old_name' => $sd[0], 'old_centre' => $institute->institute_name],
                [
                    'old_fathername' => 'Father of ' . $sd[0],
                    'old_mothername' => 'Mother of ' . $sd[0],
                    'old_email' => strtolower(str_replace(' ', '.', $sd[0])) . '@test.com',
                    'old_mobile_number' => '90000000' . str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT),
                    'old_aadhaar_no' => '123456789' . str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT),
                    'old_course_department' => $department->department,
                    'old_course' => $course->course,
                    'old_session' => '2025-2026',
                    'old_months' => 'January',
                    'old_nationality' => 'Indian',
                    'old_centre' => $institute->institute_name,
                    'enrollment_no' => $sd[2],
                    'application_no' => (string)(1000 + $i + 1),
                    'status' => $sd[1],
                    'reject_reason' => $sd[1] === 'rejected' ? 'Documents incomplete. Please resubmit with valid ID proof.' : null,
                    // Required NOT NULL fields
                    'old_caste' => 'General',
                    'old_gender' => 'Male',
                    'old_religion' => 'Hindu',
                    'old_physicallychallenged' => 'No',
                    'old_blood_grp' => 'O+',
                    'old_dob' => '1995-01-15',
                    'old_profile_img' => '',
                    'old_aadhaar_img' => '',
                    'old_village' => 'Test Village',
                    'old_post' => 'Test Post',
                    'old_city' => 'Test City',
                    'old_district' => 'Test District',
                    'old_zip' => '123456',
                    'old_state' => 'Test State',
                    'password' => Hash::make('password'),
                ]
            );
            $studentIds[] = $student->id;
            $this->line("  ├─ Student: {$sd[0]} → status: {$sd[1]}" . ($sd[2] ? " (enr: {$sd[2]})" : ''));
        }

        // ── Phase 5: Create session & exam held records ──
        $session = ClgSessionOld::firstOrCreate(
            ['session_name' => '2025-2026'],
            ['status' => 'active', 'is_current' => 1]
        );
        $this->line("✅ Session: {$session->session_name}");

        $semesterLabels = ['First Year', 'Second Year'];
        foreach ($semesterLabels as $sl) {
            $examHeld = ClgExamHeldOld::firstOrCreate(
                ['department' => $department->department, 'course' => $course->course, 'session' => '2025-2026', 'exam_held' => '06/2026', 'year' => 'First Year'],
                [
                    'batch' => 'January',
                    'date_of_publication' => '2026-08-15',
                    'date_of_issue' => '2026-09-01',
                    'sem' => $sl,
                    'is_visible' => 1,
                ]
            );
        }
        $this->line('✅ Exam Held records created');

        // ── Phase 6: Create marks data & semester statuses for approved students ──
        $approvedStudents = OldStudentfromInstituteNew::where('status', 'approved')->get();
        foreach ($approvedStudents as $stu) {
            foreach ($semesterLabels as $semIdx => $semLabel) {
                // Create semester status
                $semSem = OldMarksheetSemester::firstOrCreate(
                    ['enrollment_no' => $stu->enrollment_no, 'syllabus_year' => $semLabel],
                    [
                        'semester_label' => $semLabel,
                        'marksheet_status' => 'pending',
                    ]
                );

                // Get subjects for this semester term
                $termSubjects = ClgSubjectOld::where('courseName', $stu->old_course)
                    ->where('term', $semLabel)
                    ->where('deleted', 0)
                    ->get();

                foreach ($termSubjects as $subj) {
                    $theoryMarks = rand(40, 95);
                    $practicalMarks = $subj->practical_maximum_marks > 0 ? rand(20, 48) : 0;
                    $total = $theoryMarks + $practicalMarks;
                    $maxTotal = $subj->theory_maximum_marks + $subj->practical_maximum_marks;
                    $pct = $maxTotal > 0 ? ($total / $maxTotal) * 100 : 0;

                    $grade = 'F'; $gp = 0; $result = 'Fail';
                    if ($pct >= 90) { $grade = 'A+'; $gp = 10; $result = 'Pass'; }
                    elseif ($pct >= 80) { $grade = 'A'; $gp = 9; $result = 'Pass'; }
                    elseif ($pct >= 70) { $grade = 'B+'; $gp = 8; $result = 'Pass'; }
                    elseif ($pct >= 60) { $grade = 'B'; $gp = 7; $result = 'Pass'; }
                    elseif ($pct >= 50) { $grade = 'C'; $gp = 6; $result = 'Pass'; }

                    OldMarksheetSubmit::firstOrCreate(
                        ['enrollment_no' => $stu->enrollment_no, 'syllabus_year' => $semLabel, 'subject_name' => $subj->subject],
                        [
                            'student_name' => $stu->old_name,
                            'father_name' => $stu->old_fathername,
                            'course_name' => $stu->old_course,
                            'theory_max_marks' => $subj->theory_maximum_marks,
                            'practical_max_marks' => $subj->practical_maximum_marks,
                            'theory_marks' => $theoryMarks,
                            'practical_marks' => $practicalMarks,
                            'total_marks' => $total,
                            'result' => $result,
                            'grade' => $grade,
                            'grade_point' => $gp,
                            'serial_no' => rand(10000, 99999),
                            'bar_code' => rand(100000000000, 999999999999),
                        ]
                    );
                }

                // Save then submit then approve First Year for student 1, only save for student 2
                if ($stu->enrollment_no === 'OLD-ENR-001') {
                    $semSem->marksheet_status = 'approved';
                    $semSem->submitted_at = now()->subDays(3);
                    $semSem->approved_at = now()->subDays(1);
                    $semSem->exam_held_date = '06/2026';
                    $semSem->date_of_issue = '2026-09-01';
                    $semSem->save();
                    $this->line("  ├─ {$stu->old_name}: {$semLabel} → APPROVED ✅");
                } elseif ($stu->enrollment_no === 'OLD-ENR-002' && $semIdx === 0) {
                    $semSem->marksheet_status = 'submitted';
                    $semSem->submitted_at = now()->subDay();
                    $semSem->save();
                    $this->line("  ├─ {$stu->old_name}: {$semLabel} → SUBMITTED ⏳");
                } elseif ($stu->enrollment_no === 'OLD-ENR-002' && $semIdx === 1) {
                    $semSem->marksheet_status = 'saved';
                    $semSem->save();
                    $this->line("  ├─ {$stu->old_name}: {$semLabel} → SAVED 💾");
                } elseif ($stu->enrollment_no === 'OLD-ENR-003') {
                    $semSem->marksheet_status = 'saved';
                    $semSem->save();
                    $this->line("  ├─ {$stu->old_name}: {$semLabel} → SAVED 💾");
                }
            }
        }



        // ── Summary ──
        $this->newLine();
        $this->info('═══════════════════════════════════════');
        $this->info('  TEST DATA SEEDED SUCCESSFULLY');
        $this->info('═══════════════════════════════════════');
        $this->line('');
        $this->line('📋 Institute Login:');
        $this->line('   Email: testold@institute.com');
        $this->line('   Password: password');
        $this->line('');
        $this->line('📋 Old Students Created:');
        $this->line('   1. Ravi Kumar     → PENDING  (no enrollment)');
        $this->line('   2. Priya Sharma   → APPROVED → marks: FIRST YEAR APPROVED, SECOND YEAR APPROVED');
        $this->line('   3. Amit Singh     → APPROVED → marks: FIRST YEAR SUBMITTED, SECOND YEAR SAVED');
        $this->line('   4. Sunita Devi    → REJECTED');
        $this->line('   5. Vijay Patel    → APPROVED → marks: FIRST YEAR SAVED, SECOND YEAR SAVED');
        $this->line('');
        $this->line('📋 Admin Panel Test Scenarios:');
        $this->line('   • Old Students → Admission Pending:     Ravi Kumar');
        $this->line('   • Old Students → Admission Approved:    Priya, Amit, Vijay');
        $this->line('   • Old Students → Admission Rejected:    Sunita Devi');
        $this->line('   • Old Students → Admin Old Marks Entry: shows 3 approved students');
        $this->line('   • Old Students → Old Marksheet Pending: Amit - First Year (submitted)');
        $this->line('   • Old Students → Old Marksheet Approved: Priya - First Year, Second Year');
        $this->line('');
        $this->line('📋 Institute Panel Test Scenarios:');
        $this->line('   • Old Site Old Student View: Pending (Ravi), Approved (Priya/Amit/Vijay), Rejected (Sunita)');
        $this->line('   • Old Marks Entry: shows approved students with semester badges');
        $this->line('   • Old Marksheet Review: shows rejected semesters');
        $this->line('   • Old Result: shows approved semesters with view links');
        $this->line('');
        $this->line('📋 Steps to test full marks flow:');
        $this->line('   1. Login as institute → Old Marks Entry → Vijay → Enter/update marks → Save');
        $this->line('   2. Click Submit for Approval on saved semesters');
        $this->line('   3. Login as admin → Old Students → Old Marksheet Pending → Approve Amit\'s First Year');
        $this->line('   4. Go to Old Marksheet Approved → View marksheet → Download PDF');

        return Command::SUCCESS;
    }
}
