<?php

namespace Tests\Feature;

use App\Models\AddInstitute;
use App\Models\CreateCourse;
use App\Models\InstituteStudentPersonalDetails;
use App\Models\studentacademicdetails;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * The institute "student application" form is two steps: personal details, then
 * academic details. Step 1 must stay a DRAFT (not a submitted / pending
 * application), and step 2 is posted from a centre session, so its endpoint has
 * to accept the centre guard. Both regressions made the academic step impossible
 * to complete: it always answered 401 and the app showed up as pending with no
 * academic details.
 */
class InstituteNewStudentAdmissionFlowTest extends TestCase
{
    use DatabaseTransactions;

    private AddInstitute $institute;
    private CreateCourse $course;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

        $institute = AddInstitute::where(function ($q) {
            $q->whereNull('institute_end_date')->orWhere('institute_end_date', '>=', now()->toDateString());
        })->first();

        if (! $institute) {
            $this->markTestSkipped('No active institute in the database to run the admission flow against.');
        }

        $this->institute = $institute;
        $this->actingAs($institute, 'center');

        $name = 'Test Course ' . uniqid();
        $this->course = CreateCourse::create([
            'department' => 'Test Department',
            'choose_course' => $name,
            'academic_course_name' => $name,
            'academic_course_short_name' => 'TC',
            'choose_eligibility' => '10th Pass Or Equivalent',
            'choose_duration' => '3 Months',
            'choose_sem_or_year' => 'Month',
            'choose_sem_or_year_count' => '3',
            'academic_admission_fees' => 0,
            'academic_registration_fees' => 0,
            'academic_semoryearly_fees' => 100,
            'academic_total_fees' => 100,
        ]);
    }

    public function test_personal_step_saves_a_draft_and_academic_step_submits_it(): void
    {
        $pendingBefore = $this->pendingApplicationNos();

        $personal = $this->postJson('/institute-add-student-personal-details', $this->personalPayload());
        $personal->assertOk();

        $applicationNo = $personal->json('application_no');
        $this->assertNotNull($applicationNo);

        $student = InstituteStudentPersonalDetails::where('application_no', $applicationNo)->firstOrFail();
        $this->assertSame('draft', $student->status, 'Step 1 must not submit the application.');
        $this->assertNull($student->applicant_enrollment_no, 'Enrollment is only generated on admin approval.');

        // The view modal gets its documents from this endpoint.
        $details = $this->getJson('/institute/student-details/' . $student->id)->assertOk();
        $this->assertNotNull($details->json('student.category_document'), 'Category document must reach the view modal.');
        $this->assertNotNull($details->json('student.disability_document'), 'Disability document must reach the view modal.');

        // An incomplete application must not show up as pending nor add to the amount due.
        $this->assertNotContains((int) $applicationNo, $this->pendingApplicationNos());
        $this->assertSame(0, studentacademicdetails::where('student_enrollment_no_one', (string) $applicationNo)->count());

        // Step 2 is saved from the centre session (it used to 401 here).
        $academic = $this->postJson('/add-student-academic-basic-details', array_merge(
            $this->academicPayload(),
            ['student_enrollment_no_one' => (string) $applicationNo]
        ));
        $academic->assertOk();
        $academic->assertJson(['status' => 'success']);

        $this->assertSame(1, studentacademicdetails::where('student_enrollment_no_one', (string) $applicationNo)->count());
        $this->assertSame('pending', $student->fresh()->status);

        // Only now does it count as a submitted application.
        $this->assertContains((int) $applicationNo, $this->pendingApplicationNos());
        $this->assertNotContains((int) $applicationNo, $pendingBefore);
    }

    public function test_admin_panel_personal_step_is_also_a_draft_until_academic_details(): void
    {
        $admin = \App\Models\Admin::first();
        if (! $admin) {
            $this->markTestSkipped('No admin account in the database.');
        }

        $this->actingAs($admin, 'admin');

        $personal = $this->postJson('/add-student-personal-details', $this->personalPayload());
        $personal->assertOk();

        $applicationNo = $personal->json('application_no');
        $student = InstituteStudentPersonalDetails::where('application_no', $applicationNo)->firstOrFail();
        $this->assertSame('draft', $student->status);

        $this->postJson('/add-student-academic-basic-details', array_merge(
            $this->academicPayload(),
            ['student_enrollment_no_one' => (string) $applicationNo]
        ))->assertOk()->assertJson(['status' => 'success']);

        $this->assertSame('pending', $student->fresh()->status);
    }

    public function test_shared_endpoints_still_work_for_the_admin_panel(): void
    {
        // Both endpoints are shared with the admin panel — the admin guard must
        // keep working after they moved onto auth:admin,center.
        $admin = \App\Models\Admin::first();
        if (! $admin) {
            $this->markTestSkipped('No admin account in the database.');
        }

        $this->actingAs($admin, 'admin');

        $this->getJson('/academics/course-details?course=' . urlencode($this->course->academic_course_name))
            ->assertOk()
            ->assertJsonPath('course.eligibility', '10th Pass Or Equivalent');

        $this->postJson('/add-student-academic-basic-details', array_merge(
            $this->academicPayload(),
            ['student_enrollment_no_one' => '9999999999']
        ))->assertOk()->assertJson(['status' => 'success']);
    }

    public function test_batch_months_come_from_the_batch_schedule_only(): void
    {
        // No batch schedule for this course yet → no month at all (the form must
        // not fall back to a hard-coded January..December list).
        $this->getJson('/institute/batch-months?' . http_build_query([
            'department' => $this->course->department,
            'course' => $this->course->academic_course_name,
            'session' => '2026-27',
            'year' => '2026',
        ]))->assertOk()->assertJsonPath('batches', []);

        foreach (['January', 'April', 'July', 'October'] as $month) {
            \App\Models\CourseBatch::create([
                'department' => $this->course->department,
                'course' => $this->course->academic_course_name,
                'session' => '2026-27',
                'batch_month' => $month,
                'status' => 'active',
            ]);
        }

        $months = fn (string $year, string $department) => $this->getJson('/institute/batch-months?' . http_build_query([
            'department' => $department,
            'course' => $this->course->academic_course_name,
            'session' => '2026-27',
            'year' => $year,
        ]))->json('batches');

        // Session 2026-27 runs June 2026 → July 2027, so each calendar year only
        // offers the batch months inside its own window.
        $this->assertSame(['July', 'October'], $months('2026', $this->course->department));
        $this->assertSame(['January', 'April', 'July'], $months('2027', $this->course->department));

        // A department label that doesn't match the schedule still gets the
        // course's own batch months (batch data, never a hard-coded list).
        $this->assertSame(['July', 'October'], $months('2026', 'Some Other Department'));

        // The admin admission form reads the same batch schedule.
        $admin = \App\Models\Admin::first();
        if ($admin) {
            $this->actingAs($admin, 'admin');
            $adminMonths = $this->getJson('/academics/batches?' . http_build_query([
                'source' => 'admission',
                'department' => $this->course->department,
                'course' => $this->course->academic_course_name,
                'session' => '2026-27',
                'year' => '2026',
            ]))->assertOk()->json('batches');
            $this->assertSame(['July', 'October'], $adminMonths);
        }
    }

    public function test_student_view_modals_show_category_and_disability_documents(): void
    {
        // Pending + approved lists share these modals, so both statuses get the
        // two extra document cards.
        $html = $this->get('/institute-dashboard')->assertOk()->getContent();

        $ids = [
            'inst-view-std-category-doc-link',
            'inst-view-std-no-category-doc',
            'inst-view-std-disability-doc-link',
            'inst-view-std-no-disability-doc',
            'inst-old-view-std-category-doc-link',
            'inst-old-view-std-disability-doc-link',
            'inst-s226-view-std-category-doc-link',
            'inst-s226-view-std-disability-doc-link',
        ];

        foreach ($ids as $id) {
            $this->assertStringContainsString('id="' . $id . '"', $html, 'Missing view-modal document slot: ' . $id);
        }
    }

    public function test_admin_view_modal_shows_category_and_disability_documents(): void
    {
        $admin = \App\Models\Admin::first();
        if (! $admin) {
            $this->markTestSkipped('No admin account in the database.');
        }
        $this->actingAs($admin, 'admin');

        // Pending and approved new-student lists share one view modal, and the old
        // / 22-26 view modals are rendered on the same admin dashboard page.
        $html = $this->get('/admin-dashboard')->assertOk()->getContent();

        $ids = [
            'view-category-download',
            'view-category-unavail',
            'view-disability-download',
            'view-disability-unavail',
            'inst-old-view-std-category-doc-link',
            'inst-old-view-std-disability-doc-link',
            'inst-s226-view-std-category-doc-link',
            'inst-s226-view-std-disability-doc-link',
        ];

        foreach ($ids as $id) {
            $this->assertStringContainsString('id="' . $id . '"', $html, 'Missing admin view-modal document slot: ' . $id);
        }

        // The list rows feed the modal, so the list payload must carry both columns.
        $applicationNo = (string) random_int(100000000, 999999999);
        InstituteStudentPersonalDetails::create([
            'application_no' => $applicationNo,
            'applicant_first_name' => 'Doc',
            'applicant_last_name' => 'Check',
            'applicant_father_name' => 'Father',
            'applicant_mother_name' => 'Mother',
            'applicant_mobile_no' => '9' . random_int(100000000, 999999999),
            'applicant_email_id' => 'doc-check@example.com',
            'applicant_dob' => '2000-01-01',
            'applicant_gender' => 'Male',
            'applicant_religion' => 'Hindu',
            'applicant_caste' => 'OBC',
            'applicant_physicallychallenged' => 'Yes',
            'applicant_blood_grp' => 'A+',
            'applicant_aadhaar_no' => '1' . random_int(10000000000, 99999999999),
            'applicant_nationality' => 'Indian',
            'applicant_village' => 'Village',
            'applicant_post' => 'Post',
            'applicant_district' => 'District',
            'applicant_state' => 'Bihar',
            'applicant_city' => 'City',
            'applicant_zip' => '800001',
            'applicant_profile' => 'studentdetails/profile-check.png',
            'applicant_aadhaar' => 'studentdetails/aadhaar-check.pdf',
            'applicant_signature' => 'studentdetails/signature-check.png',
            'applicant_course' => $this->course->academic_course_name,
            'applicant_course_department' => $this->course->department,
            'applicant_course_session' => '2026-27',
            'applicant_course_month' => 'January',
            'applicant_course_year' => (string) date('Y'),
            'institute_name' => $this->institute->institute_name,
            'status' => 'approved',
            'category_document' => 'studentdetails/category-check.pdf',
            'disability_document' => 'studentdetails/disability-check.pdf',
        ]);

        $rows = $this->getJson('/admin/institute-admissions?status=approved')->assertOk()->json();
        $row = collect($rows)->first(
            fn ($r) => (string) ($r['application_no'] ?? '') === $applicationNo
        );

        $this->assertNotNull($row, 'Approved application missing from the admin list.');
        $this->assertSame('studentdetails/category-check.pdf', $row['category_document'] ?? null);
        $this->assertSame('studentdetails/disability-check.pdf', $row['disability_document'] ?? null);
    }

    public function test_new_student_submit_resets_the_form_and_then_shows_the_confirmation_box(): void
    {
        $html = $this->get('/institute-dashboard')->assertOk()->getContent();

        // The confirmation box is unchanged: heading, application number and the
        // server message.
        $confirmLine = collect(explode("\n", $html))->first(
            fn ($line) => str_contains($line, 'Application Submitted!') && str_contains($line, 'alert alert-success')
        );

        $this->assertNotNull($confirmLine, 'The submit confirmation box is missing.');
        $this->assertStringContainsString('Application No:', $confirmLine);
        $this->assertStringContainsString('response.message', $confirmLine);

        // The form is reset BEFORE the box is written — the reset clears the
        // result div, so the other order would wipe the confirmation.
        $this->assertStringContainsString('window.resetNewAdmissionForms = function()', $html, 'The shared form-reset helper must exist.');
        $resetAt = strpos($html, 'window.resetNewAdmissionForms()');
        $boxAt = strpos($html, 'alert alert-success alert-dismissible fade show text-center fze"><h5 class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-2"></i>Application Submitted!');
        $this->assertNotFalse($resetAt, 'A successful submit must reset the whole form.');
        $this->assertNotFalse($boxAt, 'The confirmation box must still be rendered.');
        $this->assertLessThan($boxAt, $resetAt, 'The form must be reset before the confirmation box is written.');
    }

    public function test_reset_puts_the_last_qualification_dropdown_back_to_its_placeholder(): void
    {
        $html = $this->get('/institute-dashboard')->assertOk()->getContent();

        // The dropdown opens on this placeholder…
        $this->assertStringContainsString(
            '<option value="" class="main-font fze text-capitalize">Choose Your Last Qualification</option>',
            $html,
            'The Last Qualification placeholder option is missing.'
        );

        // …and the shared reset helper puts it back explicitly and re-runs the
        // change handler, because a native form reset fires no change event.
        $this->assertStringContainsString(
            "lastQualification.val('').trigger('change')",
            $html,
            'The reset must return Last Qualification to its placeholder.'
        );
    }

    public function test_course_eligibility_is_readable_from_a_centre_session(): void
    {
        // The academic step gates on the course eligibility; this lookup used to
        // be admin-only, so the gate always said "Please submit personal details first".
        $this->getJson('/academics/course-details?course=' . urlencode($this->course->academic_course_name))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('course.eligibility', '10th Pass Or Equivalent');
    }

    private function pendingApplicationNos(): array
    {
        return collect($this->getJson('/institute/my-students?status=pending')->json())
            ->pluck('application_no')
            ->map(fn ($no) => (int) $no)
            ->all();
    }

    private function personalPayload(): array
    {
        $png = UploadedFile::fake()->createWithContent('profile.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8AAAwAB/AF+p0n9AAAAAElFTkSuQmCC'
        ));
        $pdf = UploadedFile::fake()->createWithContent('aadhaar.pdf', '%PDF-1.4 test');

        return [
            'applicant-first-name' => 'Test',
            'applicant-last-name' => 'Student',
            'applicant-father-name' => 'Father',
            'applicant-mother-name' => 'Mother',
            'applicant-mobile-no' => '9' . random_int(100000000, 999999999),
            'applicant-email-id' => 'test@example.com',
            'applicant-aadhaar-no' => '1' . random_int(10000000000, 99999999999),
            'applicant-caste' => 'OBC',
            'applicant-gender' => 'Male',
            'applicant-religion' => 'Hindu',
            'applicant-physicallychallenged' => 'Yes',
            'applicant-blood-grp' => 'A+',
            'applicant-category-document' => UploadedFile::fake()->createWithContent('category.pdf', '%PDF-1.4 test'),
            'applicant-disability-document' => UploadedFile::fake()->createWithContent('disability.pdf', '%PDF-1.4 test'),
            'applicant-course-department' => $this->course->department,
            'applicant-course' => $this->course->academic_course_name,
            'applicant-course-duration' => '3 Months',
            'applicant-months' => 'January',
            'applicant-year' => (string) date('Y'),
            'applicant-session' => '2026-2027',
            'applicant-nationality' => 'Indian',
            'applicant-village' => 'Village',
            'applicant-post' => 'Post',
            'applicant-district' => 'District',
            'applicant-state' => 'Bihar',
            'applicant-city' => 'City',
            'applicant-zip' => '800001',
            'applicant-dob' => '2000-01-01',
            'applicant-centre' => $this->institute->institute_name,
            'applicant-profile-img' => $png,
            'applicant-aadhaar-img' => $pdf,
            'applicant-signature' => $png,
        ];
    }

    private function academicPayload(): array
    {
        return [
            'applicant-class-tenschoolorinstitution' => 'School',
            'applicant-class-tenboardorcouncil' => 'Board',
            'applicant-class-tenfullmarks' => '500',
            'applicant-class-tenmarksobtained' => '450',
            'applicant-class-tensupporteddocument' => UploadedFile::fake()->createWithContent('tenth.pdf', '%PDF-1.4 test'),
            'applicant-class-twschoolinstitution' => '',
            'applicant-class-twboardorcouncil' => '',
            'applicant-class-twfullmarks' => '',
            'applicant-class-twmarksobtained' => '',
            'admin-last-qualification' => '10th Pass Or Equivalent',
        ];
    }
}
