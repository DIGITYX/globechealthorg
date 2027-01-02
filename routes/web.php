<?php
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\EnrollmentVerificationController;
use App\Http\Controllers\PledgeController;
use App\Http\Controllers\StudentSupportController;
use App\Http\Controllers\DocumentVerificationController;
use App\Http\Controllers\ActivityImageController;
use Illuminate\Support\Facades\Route;
Route::controller(HomeController::class)->group(function () {
    Route::get("/", "index")->name("login");
    Route::get("landingcontent", "LandingComponent")->name(
        "fetch-landing-content",
    );
    Route::get("landingnotice", "LandingNotice")->name("fetch-landing-notice");
    Route::get("landinglatestnews", "LandingLatestNews")->name("fetch-landing-latest-news");
    Route::get("career-paths", "CareerPaths")->name("fetch-career-paths");
    Route::get("career-path/{id}", "CareerPathDetail")->name("career-path-detail");
    Route::get("aha-edge-paths", "AhaEdgePaths")->name("fetch-aha-edge-paths");
    Route::get("aha-edge-path/{id}", "AhaEdgePathDetail")->name("aha-edge-path-detail");
    Route::get("track-visitor", "TrackVisitor")->name("track-visitor");
});
// ─── Shared by the admin AND the institute (centre) panel ───
// The institute's two-step "student application" form saves its academic step
// from a centre session, and asks for course eligibility/fees while filling
// it. These sat behind auth:admin, so every centre request was answered with a
// redirect/401 and the academic step could never be saved.
Route::middleware("auth:admin,center")->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::post(
            "add-student-academic-basic-details",
            "AddStudentAcademicBasicDetails",
        )->name("add-student-academic-basic-details");
        Route::get('/academics/course-details', 'GetCourseDetails')->name('academics-course-details');
    });
});
// The admin dashboard script as a cached file (App\Support\AdminScript).
Route::get("admin/app-script", [\App\Http\Controllers\AdminScriptController::class, 'show'])->middleware("auth:admin")->name("admin-app-js");
// Fellowship: certificate and ID card only (no marksheet). Opens inside the admin dashboard.
Route::middleware("auth:admin")->controller(\App\Http\Controllers\FellowshipController::class)->prefix('admin/fellowship')->group(function () {
    Route::get("/", "index")->name("fellowship-index");
    Route::get("create", "create")->name("fellowship-create");
    Route::post("/", "store")->name("fellowship-store");
    Route::get("settings", "settings")->name("fellowship-settings");
    Route::post("settings", "saveSettings")->name("fellowship-settings-save");
    Route::get("{id}", "show")->whereNumber('id')->name("fellowship-show");
    Route::get("{id}/edit", "edit")->whereNumber('id')->name("fellowship-edit");
    Route::post("{id}", "update")->whereNumber('id')->name("fellowship-update");
    Route::post("{id}/status", "status")->whereNumber('id')->name("fellowship-status");
    Route::post("{id}/approve", "approve")->whereNumber('id')->name("fellowship-approve");
    Route::post("{id}/reject", "reject")->whereNumber('id')->name("fellowship-reject");
    Route::post("{id}/reopen", "reopen")->whereNumber('id')->name("fellowship-reopen");
    Route::get("{id}/certificate", "certificate")->whereNumber('id')->name("fellowship-certificate");
    Route::get("{id}/id-card", "idCard")->whereNumber('id')->name("fellowship-id-card");
});
// Fellowship admission by a study centre (centre dashboard).
Route::middleware("auth:center")->controller(\App\Http\Controllers\FellowshipCentreController::class)->prefix('institute/fellowship')->group(function () {
    Route::get("/", "index")->name("centre-fellowship-index");
    Route::get("apply", "create")->name("centre-fellowship-create");
    Route::post("apply", "store")->middleware('throttle:20,1')->name("centre-fellowship-store");
    Route::get("{id}", "show")->whereNumber('id')->name("centre-fellowship-show");
    Route::get("{id}/certificate", "certificate")->whereNumber('id')->name("centre-fellowship-certificate");
    Route::get("{id}/id-card", "idCard")->whereNumber('id')->name("centre-fellowship-id-card");
});
// Online Fellowship application (website).
Route::controller(\App\Http\Controllers\FellowshipApplyController::class)->group(function () {
    Route::get("fellowship/apply", "form")->name("fellowship-apply");
    Route::post("fellowship/apply", "submit")->middleware('throttle:5,1')->name("fellowship-apply-submit");
    Route::get("fellowship/apply/done", "done")->name("fellowship-apply-done");
    Route::get("fellowship/status", "status")->middleware('throttle:20,1')->name("fellowship-status-check");
});
Route::get("fellowship/verify", [\App\Http\Controllers\FellowshipController::class, 'verify'])->middleware('throttle:30,1')->name("fellowship-verify");
Route::get("fellowship/verify/{token}", [\App\Http\Controllers\FellowshipController::class, 'verifyShow'])->where('token', '[a-z0-9]{24}')->middleware('throttle:60,1')->name("fellowship-verify-show");
// QR codes and barcodes for certificates, marksheets, transcripts and ID cards, drawn on
// this server. These replace quickchart.io, which was being sent each student's name,
// enrollment number and course, and which every one of those documents depended on.
// Generous throttle: one printed document can ask for several of these at once.
Route::get("qr", [\App\Http\Controllers\CodeImageController::class, 'qr'])->middleware('throttle:240,1')->name("code-qr");
Route::get("barcode", [\App\Http\Controllers\CodeImageController::class, 'barcode'])->middleware('throttle:240,1')->name("code-barcode");
// Other institutes on the platform: their own plan, renewal and payment proof.
Route::middleware("auth:admin")->controller(\App\Http\Controllers\TenantBillingController::class)->group(function () {
    Route::get("admin/plan", "show")->name("admin-plan");
    Route::post("admin/plan/payment", "submit")->name("admin-plan-payment")->middleware('throttle:6,1');
});
Route::middleware("auth:admin")->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get("admin-dashboard", "index")->middleware(\App\Http\Middleware\CompactHtml::class)->name("admindashboard");
        Route::post("admin-logout", "destroy")->name("logout");
        Route::post("update-landing-content", "UpdateLandingContent")->name(
            "update-landing-content",
        );
        Route::post("create-campus-content", "CreateCampusContent")->name(
            "create-campus-content",
        );
        Route::get("about-content-page", "AboutContentPage")->name("about-content-page");
        Route::post("save-about-content", "SaveAboutContent")->name("save-about-content");
        Route::get("fetch-about-content/{page}", "FetchAboutContent")->name("fetch-about-content");
        Route::post("reset-about-section", "ResetAboutSection")->name("reset-about-section");
        Route::get("fetch-campus-content", "FetchCampusContent")->name(
            "fetch-campus-content",
        );
        Route::delete(
            "delete-campus-content/{id}",
            "DeleteCampusContent",
        )->name("delete-campus-content");
    // Activity image upload/delete (for footer Activities submenu pages).
    Route::post("activity-upload-image", [ActivityImageController::class, "upload"])
    ->name("activity-upload-image");
    Route::delete("activity-delete-image", [ActivityImageController::class, "delete"])
    ->name("activity-delete-image");
    Route::post("update-campus-content/{id}", "UpdateCampusContent")->name(
        "update-campus-content",
    );
    Route::post("create-notice-content", "CreatenoticeContent")->name(
        "create-notice-content",
    );
    Route::delete(
        "delete-notice-content/{id}",
    "DeleteNoticeContent",
        )->name("delete-notice-content");
    Route::post("update-notice-content/{id}", "UpdateNoticeContent")->name(
        "update-notice-content",
    );
    Route::get("fetch-notice-content", "FetchNoticeContent")->name(
        "fetch-notice-content",
    );
    // Latest News
    Route::post("add-latest-news", "AddLatestNews")->name(
        "add-latest-news",
    );
    Route::get("fetch-latest-news", "FetchLatestNews")->name(
        "fetch-latest-news",
    );
    Route::post("update-latest-news/{id}", "UpdateLatestNews")->name(
        "update-latest-news",
    );
    Route::delete("delete-latest-news/{id}", "DeleteLatestNews")->name(
        "delete-latest-news",
    );
    Route::post("create-course-content", "CreatecourseContent")->name(
        "create-course-content",
    );
    Route::get("fetch-course-content", "FetchCourseContent")->name(
        "fetch-course-content",
    );
    Route::delete(
        "delete-course-content/{id}",
    "DeleteCourseContent",
        )->name("delete-course-content");
    Route::post("update-course-content/{id}", "UpdateCourseContent")->name(
        "update-course-content",
    );
    Route::post("create-video-content", "CreatevideoContent")->name(
        "create-video-content",
    );
    Route::get("fetch-video-content", "FetchVideoContent")->name(
        "fetch-video-content",
    );
    Route::delete("delete-video-content/{id}", "DeleteVideoContent")->name(
        "delete-video-content",
    );
    Route::post("update-video-content/{id}", "UpdateVideosContent")->name(
        "update-youtube-content",
    );
    Route::post("create-partner-content", "CreatepartnerContent")->name(
        "create-partner-content",
    );
    Route::get("fetch-partner-content", "FetchPartnerContent")->name(
        "fetch-partner-content",
    );
    Route::delete(
        "delete-partner-content/{id}",
    "DeletePlacementContent",
        )->name("delete-placement-content");
    Route::post(
        "update-partner-content/{id}",
    "UpdatePartnerContent",
        )->name("update-partner-content");
    Route::post("create-member-content", "CreatememberContent")->name(
        "create-member-content",
    );
    Route::get("fetch-member-content", "FetchMemberContent")->name(
        "fetch-member-content",
    );
    Route::delete(
        "delete-member-content/{id}",
    "DeleteMemberContent",
        )->name("delete-member-content");
    Route::post("update-member-content/{id}", "UpdateMemberContent")->name(
        "update-member-content",
    );
    Route::post("create-blog-content", "CreateblogContent")->name(
        "create-blog-content",
    );
    Route::get("fetch-blog-content", "FetchBlogContent")->name(
        "fetch-blog-content",
    );
    Route::delete("delete-blogs-content/{id}", "DeleteBlogContent")->name(
        "delete-blogs-content",
    );
    Route::post("update-blog-content/{id}", "UpdateBlogContent")->name(
        "update-blog-content",
    );
    Route::post(
        "add-student-personal-details",
    "AddStudentPersonalDetails",
        )->name("add-student-personal-details");
    Route::post(
        "add-student-academic-pg-details",
    "AddStudentAcademicPgDetails",
        )->name("add-student-academic-pg-details");
    Route::post(
        "add-applicant-online-payment-details",
    "AddapplicantonlinePaymentDetails",
        )->name("add-applicant-online-payment-details");
    Route::post(
        "add-applicant-offline-payment-details",
    "AddapplicantofflinePaymentDetails",
        )->name("add-applicant-offline-payment-details");
    Route::post(
        "approved-online-admission",
    "ApproveonlineAdmission",
        )->name("approved-online-admission");
    Route::post("reject-online-admission", "RejectonlineAdmission")->name(
        "reject-online-admission",
    );
    Route::post("delete-online-admission", "DeleteonlineAdmission")->name(
        "delete-online-admission",
    );
    Route::get("fetch-online-student-admissions", "FetchOnlineStudentAdmissions")->name("fetch-online-student-admissions");
    Route::post("save-online-enrollment", "SaveOnlineEnrollment")->name("save-online-enrollment");
    Route::post("add-course", "AddCourse")->name("add-course-admin");
    Route::post("add-department", "AddDepartment")->name(
        "add-course-department",
    );
    Route::post("update-department", "updateDepartment")->name(
        "update-department",
    );
    Route::post("delete-department", "DeleteDepartment")->name(
        "delete-department",
    );
    Route::get("fetch-departments", "FetchDepartments")->name(
        "fetch-departments",
    );
    // course-fetch moved to public routes below
    Route::post("duration-fetch", "DurationFetch")->name("duration-fetch");
    Route::post("courses-for-syllabus", "FetchCoursesForSyllabus")->name("courses-for-syllabus");
    Route::post("add-eligibility", "AddEligibility")->name("add-eligibility");
    Route::post("fetch-eligibility", "FetchEligibility")->name("fetch-eligibility");
    Route::patch("update-eligibility", "UpdateEligibility")->name("update-eligibility");
    Route::delete("delete-eligibility", "DeleteEligibility")->name("delete-eligibility");
    Route::post("add-syllabus", "AddSyllabus")->name("add-syllabus");
    Route::patch("update-syllabus", "UpdateSyllabus")->name("update-syllabus");
    Route::delete("delete-syllabus", "DeleteSyllabus")->name("delete-syllabus");
    Route::post("fetch-syllabus-by-department", "FetchSyllabusByDepartment")->name("fetch-syllabus-by-department");
    Route::get("syllabus/max-subject-code", "GetMaxSubjectCode")->name("syllabus-max-subject-code");
    Route::post("syllabus/check-hours", "CheckSyllabusCourseHours")->name("syllabus-check-hours");
    Route::post("syllabus/save-hours", "SaveSyllabusCourseHours")->name("syllabus-save-hours");
    Route::get("syllabus/pdf", "GenerateSyllabusPdf")->name("admin-syllabus-pdf");
    // Datesheet
    Route::post("datesheet/year-sems", "FetchDatesheetYearSems")->name("datesheet-year-sems");
    Route::post("datesheet/subjects", "FetchDatesheetSubjects")->name("datesheet-subjects");
    Route::post("datesheet/save", "SaveDatesheet")->name("datesheet-save");
    Route::get("datesheet/fetch", "FetchDatesheet")->name("datesheet-fetch");
    Route::delete("datesheet/delete-row", "DeleteDatesheetRow")->name("datesheet-delete-row");
    Route::get("datesheet/pdf", "GenerateDatesheetPdf")->name("datesheet-pdf");
    Route::delete("datesheet/delete-group", "DeleteDatesheetGroup")->name("datesheet-delete-group");
    // Exam Held
    Route::post("exam-held/year-sems", "FetchExamHeldYearSems")->name("exam-held-year-sems");
    Route::post("exam-held/save", "SaveExamHeld")->name("exam-held-save");
    Route::get("exam-held/fetch", "FetchExamHeld")->name("exam-held-fetch");
    Route::delete("exam-held/delete-row", "DeleteExamHeldRow")->name("exam-held-delete-row");
    Route::post("add-institute", "Addinstitute")->name("add-institute");
    Route::post("update-institute", "UpdateInstitute")->name("update-institute");
    Route::post("toggle-institute-status", "ToggleInstituteStatus")->name("toggle-institute-status");
    Route::get("get-institute/{id}", "GetInstitute")->name("get-institute");
    Route::post(
        "fetch-course-details",
    "fetchByDepartmentwiseCourse",
        )->name("fetchcourse-by-department");
    Route::delete("delete-academic-course", "DeleteAcadmicCourse")->name(
        "delete-academic-course",
    );
    Route::get("fetch-academic-details/{enrollmentNo}", "FetchAcademicDetails")->name("fetch-academic-details");
    Route::patch("update-academic-course", "UpdateAcademicCourse")->name(
        "update-academic-course",
    );
    Route::get("studentidcard/{enrollmentno}", "StudentIdCard")->name(
        "student-id-card",
    );
    Route::get("edit-marksheet/{enrollmentno}", "EditMarksheet")->name(
        "marksheet-edit",
    );
    Route::post("entry-marksheet-data", "MarksheetEntry")->name(
        "marksheet-submit",
    );
    Route::get("marksheet/{enrollmentno}", "marksheet")->name(
        "marksheet-show",
    );
    Route::get("marksheet/{enrollmentno}/2", "marksheetsecond")->name(
        "marksheet-show-second",
    );
    Route::get("marksheet/{enrollmentno}/3", "marksheetthird")->name(
        "marksheet-show-third",
    );
    Route::get("marksheet/{enrollmentno}/4", "marksheetfourth")->name(
        "marksheet-show-fourth",
    );
    Route::post("add-signature", "AddSignature")->name("add-signature");
    Route::get("admin-password-change", "AdminPasschange")->name(
        "admin-password-change",
    );
    Route::patch("admin-password-save", "AdminPasswordSave")->name(
        "admin-password-save",
    );
    Route::post("old-student-admission", "OldStudentAdmission")->name(
        "old-student-admission",
    );
    Route::get("admin/old-student/resolve-fee", "ResolveOldFeeAdmin")->name(
        "admin-old-student-resolve-fee",
    );
    Route::get("certificate/{enrollmentno}", "certificate")->name(
        "certificate-view",
    );
    Route::get("migration-card/{enrollmentno}", "MigrationCard")->name(
        "migration-card",
    );
    Route::get("transcript-card/{enrollmentno}", "TranscriptCard")->name(
        "transcript-card",
    );
    Route::get(
        "edit-old-marksheet/{enrollmentno}",
    "EditOldMarksheet",
        )->name("old-marksheet-edit");
    Route::get("old-marksheet/{enrollmentno}", "Oldmarksheet")->name(
        "old-marksheet-show",
    );
    Route::get(
        "old-marksheet/{enrollmentno}/2",
    "Oldmarksheetsecond",
        )->name("old-marksheet-show-second");
    Route::get("old-marksheet/{enrollmentno}/3", "Oldmarksheetthird")->name(
        "old-marksheet-show-third",
    );
    Route::get(
        "old-marksheet/{enrollmentno}/4",
    "Oldmarksheetfourth",
        )->name("old-marksheet-show-fourth");
    Route::get("old-certificate/{enrollmentno}", "OldCertificate")->name(
        "old-certificate",
    );
    Route::get("226-certificate/{enrollmentno}", "View226Certificate")->name(
        "226-certificate",
    );
    Route::post(
        "approved-center-admission",
    "ApprovecenterAdmission",
        )->name("approved-center-admission");
    Route::post(
        "reject-institute-admission",
    "RejectInstituteAdmission",
        )->name("reject-institute-admission");
    Route::post(
        "delete-institute-admission",
    "DeleteinstituteAdmission",
        )->name("delete-institute-admission");
    Route::get(
        "date-entry-marksheet-institute/{enrollmentno}",
    "DateentryEditMarksheetInstitute",
        )->name("date-entry-marksheet-edit-institute");
    Route::get(
        "marksheet-institute-view/{enrollmentno}",
    "Institutemarksheetview",
        )->name("marksheet-show-institute-view");
    Route::get(
        "marksheet-institute-view/{enrollmentno}/2",
    "Institutemarksheetsecondview",
        )->name("marksheet-show-second-Institute-view");
    Route::get(
        "marksheet-institute-view/{enrollmentno}/3",
    "Institutemarksheetthirdview",
        )->name("marksheet-show-third-Institute-view");
    Route::get(
        "marksheet-institute-view/{enrollmentno}/4",
    "Institutemarksheetfourthview",
        )->name("marksheet-show-fourth-Institute-view");
    Route::post("approve-centre-old-student", "ApproveOldStudent")->name(
        "approve-centre-old-student",
    );
    Route::post("entry-old-marksheet-data", "OldMarksheetEntry")->name(
        "old-marksheet-submit",
    );
    // Passout Students
    Route::get("passout-students", "PassoutStudents")->name(
        "passout-students",
    );
    Route::get("fetch-passout-students", "FetchPassoutStudents")->name(
        "fetch-passout-students",
    );
    Route::get("passout/check/{enrollmentNo}", "EligibilityCheck");
    Route::post("passout/direct", "AdminDirectPassout")->name("admin-passout-direct");
    Route::post("passout/approve/{id}", "ApprovePassoutById")->name("admin-passout-approve");
    Route::post("passout/reject/{id}", "RejectPassoutById")->name("admin-passout-reject");
    Route::get("passout/consolidated-marksheet/{enrollmentno}", "AdminConsolidatedMarksheet");
    Route::get("passout/migration-card/{enrollmentno}", "AdminMigrationCard");
    Route::get("passout/transcript-card/{enrollmentno}", "AdminTranscriptCard");
    Route::get("passout/search-candidates", "SearchPassoutCandidates")->name("admin-passout-search");
    Route::get("admin/institutes/list", "InstituteListForDropdown")->name("admin-institutes-list");
    Route::get("admin/institute/affiliation-certificate/{id}", "InstituteAffiliationCertificate")->name("admin-institute-affiliation-cert");
    Route::get("admin/institute/certificate-ready", "FetchCertificateReadyStudents")->name("admin-institute-certificate-ready");
    Route::get("admin/institute-student-certificate/{enrollmentNo}", "InstituteStudentCertificate")->name("admin-institute-student-certificate");
    // Clg Admission - Old Students View
    Route::get("admin/clg-admissions", "FetchClgAdmissions")->name("admin-clg-admissions");
    Route::get("admin/clg-certificates", "FetchClgCertificates")->name("admin-clg-certificates");
    Route::get("admin/clg-marksheet/{enrolmentno}/{marksheet_id?}", "ViewClgMarksheet")->name("admin-clg-marksheet");
    Route::post("admin/clg-student-update", "UpdateClgStudentDetails")->name("admin-clg-student-update");
    Route::get("admin/clg-admission-old", "FetchClgAdmissionOld")->name("admin-clg-admission-old");
    Route::get("admin/old-student-institute-apps", "FetchOldStudentInstituteApps")->name("admin-old-student-institute-apps");
    Route::get("admin/old-student-certificate-ready", "FetchOldStudentCertificateReady")->name("admin-old-student-certificate-ready");
    Route::get("admin/student-226-certificate-ready", "Fetch226StudentCertificateReady")->name("admin-226-student-certificate-ready");
    Route::post("admin/old-student-admission/approve", "ApproveOldStudentAdmission")->name("admin-old-student-admission-approve");
    Route::post("admin/old-student-admission/reject", "RejectOldStudentAdmission")->name("admin-old-student-admission-reject");
    Route::get("admin/old-student-details/{id}", "GetOldStudentDetailsAdmin")->name("admin-old-student-details");
    Route::get("rahsc-certificate/{id}", "RahscCertificate")->name("rahsc-certificate");
    // Document fees + Old Student Transcript (admin side)
    Route::get("admin/document-fees", "FetchOldDocumentFees")->name("admin-old-document-fees");
    Route::post("admin/document-fees/save", "SaveOldDocumentFee")->name("admin-old-document-fee-save");
    Route::post("admin/document-fees/delete/{id}", "DeleteOldDocumentFee")->name("admin-old-document-fee-delete");
    Route::get("admin/226-document-fees", "Fetch226DocumentFees")->name("admin-226-document-fees");
    Route::post("admin/226-document-fees/save", "Save226DocumentFee")->name("admin-226-document-fee-save");
    // 22-26 LOR (Letter of Recommendation)
    Route::get("admin/226-lors", "Fetch226Lors")->name("admin-226-lors");
    Route::post("admin/226-lor/approve", "Approve226Lor")->name("admin-226-lor-approve");
    Route::post("admin/226-lor/reject", "Reject226Lor")->name("admin-226-lor-reject");
    Route::get("admin/226-lor/view/{lorId}", "View226Lor")->name("admin-226-lor-view");
    // 22-26 certificate documents (provisional/character/bonafide/transfer/course-completion/attendance)
    foreach (["provisional", "character", "bonafide", "transfer", "course-completion", "attendance"] as $certKey) {
    $docKey = str_replace("-", "_", $certKey);
    Route::get("admin/226-{$certKey}s", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->Fetch226Certs($r, "{$docKey}"))->name("admin-226-{$certKey}s");
    Route::post("admin/226-{$certKey}/approve", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->Approve226Cert($r, "{$docKey}"))->name("admin-226-{$certKey}-approve");
    Route::post("admin/226-{$certKey}/reject", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->Reject226Cert($r, "{$docKey}"))->name("admin-226-{$certKey}-reject");
    Route::get("admin/226-{$certKey}/view/{certId}", fn (\Illuminate\Http\Request $r, $certId) => app(\App\Http\Controllers\AdminController::class)->View226Cert($r, "{$docKey}", $certId))->name("admin-226-{$certKey}-view");
    }
    Route::get("admin/226-mois", "Fetch226Moi")->name("admin-226-mois");
    Route::post("admin/226-moi/approve", "Approve226Moi")->name("admin-226-moi-approve");
    Route::post("admin/226-moi/reject", "Reject226Moi")->name("admin-226-moi-reject");
    Route::get("admin/226-moi/view/{moiId}", "View226Moi")->name("admin-226-moi-view");
    // 22-26 Migration Card + Consolidated Marksheet
    Route::get("admin/226-migrations", "Fetch226Migration")->name("admin-226-migrations");
    Route::post("admin/226-migration/approve", "Approve226Migration")->name("admin-226-migration-approve");
    Route::post("admin/226-migration/reject", "Reject226Migration")->name("admin-226-migration-reject");
    Route::get("admin/226-migration/view/{migrationId}", "View226Migration")->name("admin-226-migration-view");
    Route::get("admin/226-consolidateds", "Fetch226Consolidated")->name("admin-226-consolidateds");
    Route::post("admin/226-consolidated/approve", "Approve226Consolidated")->name("admin-226-consolidated-approve");
    Route::post("admin/226-consolidated/reject", "Reject226Consolidated")->name("admin-226-consolidated-reject");
    Route::get("admin/226-consolidated/view/{consolidatedId}", "View226Consolidated")->name("admin-226-consolidated-view");
    // 22-26 Duplicate Documents
    Route::get("admin/226-duplicates", "Fetch226Duplicates")->name("admin-226-duplicates");
    Route::post("admin/226-duplicate/approve", "Approve226Duplicate")->name("admin-226-duplicate-approve");
    Route::post("admin/226-duplicate/reject", "Reject226Duplicate")->name("admin-226-duplicate-reject");
    Route::get("admin/226-duplicate/view/{dupId}", "AdminView226Duplicate")->name("admin-226-duplicate-view");
    // New-student document flows (mirror of the 22-26 admin routes)
    Route::get("admin/new-transcripts", "FetchNewTranscripts")->name("admin-new-transcripts");
    Route::post("admin/new-transcript/approve-request", "ApproveNewTranscriptRequest")->name("admin-new-transcript-approve-request");
    Route::post("admin/new-transcript/reject", "RejectNewTranscript")->name("admin-new-transcript-reject");
    Route::post("admin/new-transcript/final-approve", "ApproveNewTranscriptFinal")->name("admin-new-transcript-final-approve");
    Route::get("admin/new-transcript/hours/{transcriptId}", "FetchNewTranscriptHours")->name("admin-new-transcript-hours");
    Route::get("admin/new-transcript/view/{transcriptId}", "ViewNewTranscript")->name("admin-new-transcript-view");
    Route::get("admin/new-lors", "FetchNewLors")->name("admin-new-lors");
    Route::post("admin/new-lor/approve", "ApproveNewLor")->name("admin-new-lor-approve");
    Route::post("admin/new-lor/reject", "RejectNewLor")->name("admin-new-lor-reject");
    Route::get("admin/new-lor/view/{lorId}", "ViewNewLor")->name("admin-new-lor-view");
    Route::get("admin/new-mois", "FetchNewMoi")->name("admin-new-mois");
    Route::post("admin/new-moi/approve", "ApproveNewMoi")->name("admin-new-moi-approve");
    Route::post("admin/new-moi/reject", "RejectNewMoi")->name("admin-new-moi-reject");
    Route::get("admin/new-moi/view/{moiId}", "ViewNewMoi")->name("admin-new-moi-view");
    Route::get("admin/new-migrations", "FetchNewMigration")->name("admin-new-migrations");
    Route::post("admin/new-migration/approve", "ApproveNewMigration")->name("admin-new-migration-approve");
    Route::post("admin/new-migration/reject", "RejectNewMigration")->name("admin-new-migration-reject");
    Route::get("admin/new-migration/view/{migrationId}", "ViewNewMigration")->name("admin-new-migration-view");
    Route::get("admin/new-consolidateds", "FetchNewConsolidated")->name("admin-new-consolidateds");
    Route::post("admin/new-consolidated/approve", "ApproveNewConsolidated")->name("admin-new-consolidated-approve");
    Route::post("admin/new-consolidated/reject", "RejectNewConsolidated")->name("admin-new-consolidated-reject");
    Route::get("admin/new-consolidated/view/{consolidatedId}", "ViewNewConsolidated")->name("admin-new-consolidated-view");
    // New-student certificate documents (provisional/character/bonafide/transfer/course-completion/attendance)
    foreach (["provisional", "character", "bonafide", "transfer", "course-completion", "attendance"] as $certKey) {
    $docKey = str_replace("-", "_", $certKey);
    Route::get("admin/new-{$certKey}s", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->FetchNewCerts($r, "{$docKey}"))->name("admin-new-{$certKey}s");
    Route::post("admin/new-{$certKey}/approve", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->ApproveNewCert($r, "{$docKey}"))->name("admin-new-{$certKey}-approve");
    Route::post("admin/new-{$certKey}/reject", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\AdminController::class)->RejectNewCert($r, "{$docKey}"))->name("admin-new-{$certKey}-reject");
    Route::get("admin/new-{$certKey}/view/{certId}", fn (\Illuminate\Http\Request $r, $certId) => app(\App\Http\Controllers\AdminController::class)->ViewNewCert($r, "{$docKey}", $certId))->name("admin-new-{$certKey}-view");
    }
    Route::get("admin/new-duplicates", "FetchNewDuplicates")->name("admin-new-duplicates");
    Route::post("admin/new-duplicate/approve", "ApproveNewDuplicate")->name("admin-new-duplicate-approve");
    Route::post("admin/new-duplicate/reject", "RejectNewDuplicate")->name("admin-new-duplicate-reject");
    Route::get("admin/new-duplicate/view/{dupId}", "AdminViewNewDuplicate")->name("admin-new-duplicate-view");
    // New-student document fee screen
    Route::get("admin/new-document-fees", "FetchNewDocumentFees")->name("admin-new-document-fees");
    Route::post("admin/new-document-fee/save", "SaveNewDocumentFee")->name("admin-new-document-fee-save");
    Route::get("admin/old-transcripts", "FetchAdminTranscripts")->name("admin-old-transcripts");
    Route::post("admin/old-transcript/approve-request", "ApproveTranscriptRequest")->name("admin-old-transcript-approve-request");
    Route::post("admin/old-transcript/reject", "RejectTranscriptRequest")->name("admin-old-transcript-reject");
    Route::post("admin/old-transcript/final-approve", "ApproveTranscriptFinal")->name("admin-old-transcript-final-approve");            Route::get("admin/old-transcript/view/{transcriptId}", "ViewOldStudentTranscript")->name("admin-old-transcript-view");
    Route::get("admin/old-transcript/hours/{transcriptId}", "FetchTranscriptHours")->name("admin-old-transcript-hours");
    Route::get("admin/226-transcripts", "Fetch226Transcripts")->name("admin-226-transcripts");
    Route::post("admin/226-transcript/approve-request", "Approve226TranscriptRequest")->name("admin-226-transcript-approve-request");
    Route::post("admin/226-transcript/reject", "Reject226Transcript")->name("admin-226-transcript-reject");
    Route::post("admin/226-transcript/final-approve", "Approve226TranscriptFinal")->name("admin-226-transcript-final-approve");
    Route::get("admin/226-transcript/hours/{transcriptId}", "Fetch226TranscriptHours")->name("admin-226-transcript-hours");
    Route::get("admin/226-transcript/view/{transcriptId}", "View226Transcript")->name("admin-226-transcript-view");
    // Attendance records (22-26 + new) — transcript flow without marks
    Route::get("admin/attendance-records", "FetchAttendanceRecords")->name("admin-attendance-records");
    Route::post("admin/attendance-record/approve-request", "ApproveAttendanceRequest")->name("admin-attendance-record-approve-request");
    Route::post("admin/attendance-record/reject", "RejectAttendanceRecord")->name("admin-attendance-record-reject");
    Route::post("admin/attendance-record/final-approve", "ApproveAttendanceFinal")->name("admin-attendance-record-final-approve");
    Route::get("admin/attendance-record/hours/{id}", "FetchAttendanceHours")->name("admin-attendance-record-hours");
    Route::get("admin/attendance-record/view/{id}", "AdminAttendanceView")->name("admin-attendance-record-view");
    Route::get("admin/attendance-record/print/{id}", "AdminAttendancePrint")->name("admin-attendance-record-print");
    Route::get("admin/old-duplicates", "FetchOldDuplicateApplications")->name("admin-old-duplicates");
    Route::post("admin/old-duplicate/approve", "ApproveOldDuplicateApplication")->name("admin-old-duplicate-approve");
    Route::post("admin/old-duplicate/reject", "RejectOldDuplicateApplication")->name("admin-old-duplicate-reject");
    Route::get("admin/old-duplicate/view/{dupId}", "AdminViewOldDuplicate")->name("admin-old-duplicate-view");
    // Old Department / Course / Subject views
    Route::get("admin/old-departments", "FetchOldDepartments")->name("admin-old-departments");
    Route::get("admin/old-courses", "FetchOldCourses")->name("admin-old-courses");
    Route::get("admin/old-batch-months", "FetchOldBatchMonthsAdmin")->name("admin-old-batch-months-fetch");
    Route::get("admin/old-subjects", "FetchOldSubjects")->name("admin-old-subjects");
    // Student 22-26
    Route::post("student-22-26-admission", "Student226Admission")->name("student-226-admission");
    Route::get("admin/student-22-26/resolve-fee", "Resolve226FeeAdmin")->name("admin-student-226-resolve-fee");
    Route::get("admin/student-22-26/batch-months", "Fetch226BatchMonthsAdmin")->name("admin-student-226-batch-months");
    Route::get("admin/student-22-26-apps", "Fetch226StudentInstituteApps")->name("admin-student-226-apps");
    Route::get("admin/students-multiple-courses", "FetchStudentsMultipleCourses")->name("admin-students-multiple-courses");
    Route::post("admin/student-22-26-admission/approve", "Approve226StudentAdmission")->name("admin-student-226-admission-approve");
    Route::post("admin/student-22-26-admission/reject", "Reject226StudentAdmission")->name("admin-student-226-admission-reject");
    Route::get("admin/student-22-26-details/{id}", "Get226StudentDetailsAdmin")->name("admin-student-226-details");
    Route::get("admin/student-22-26-subjects", "Fetch226Subjects")->name("admin-student-226-subjects");
    Route::post("admin/student-22-26-subject/add", "Add226Subject")->name("admin-student-226-subject-add");
    // Pledge Management
    Route::get("fetch-pledges", "FetchPledges")->name("fetch-pledges");
    Route::post("approve-pledge", "ApprovePledge")->name("approve-pledge");
    Route::post("reject-pledge", "RejectPledge")->name("reject-pledge");
    Route::post("delete-pledge", "DeletePledge")->name("delete-pledge");
    Route::get("fetch-pledge-setting", "GetPledgeSetting")->name("fetch-pledge-setting");
    Route::post("save-pledge-setting", "SavePledgeSetting")->name("save-pledge-setting");
    Route::get("pledge-certificate/{id}", "AdminPledgeCertificate")->name("admin-pledge-certificate");
    // Enrollment Verification Management
    Route::get("fetch-enrollment-verifications", "FetchEnrollmentVerifications")->name("fetch-enrollment-verifications");
    Route::post("approve-enrollment-verification", "ApproveEnrollmentVerification")->name("approve-enrollment-verification");
    Route::post("reject-enrollment-verification", "RejectEnrollmentVerification")->name("reject-enrollment-verification");
    Route::post("delete-enrollment-verification", "DeleteEnrollmentVerification")->name("delete-enrollment-verification");
    Route::get("fetch-enrollment-verification-fee", "GetEnrollmentVerificationFee")->name("fetch-enrollment-verification-fee");
    Route::post("save-enrollment-verification-fee", "SaveEnrollmentVerificationFee")->name("save-enrollment-verification-fee");
    Route::get("fetch-landing-statistics", "FetchLandingStatistics")->name("fetch-landing-statistics");
    // Career Path
    Route::post("create-career-path-content", "CreateCareerPathContent")->name("create-career-path-content");
    Route::get("fetch-career-path-content", "FetchCareerPathContent")->name("fetch-career-path-content");
    Route::delete("delete-career-path-content/{id}", "DeleteCareerPathContent")->name("delete-career-path-content");
    Route::post("update-career-path-content/{id}", "UpdateCareerPathContent")->name("update-career-path-content");
    Route::post("toggle-career-path-visibility", "ToggleCareerPathVisibility")->name("toggle-career-path-visibility");
    // AHA Edge
    Route::post("create-aha-edge-content", "CreateAhaEdgeContent")->name("create-aha-edge-content");
    Route::get("fetch-aha-edge-content", "FetchAhaEdgeContent")->name("fetch-aha-edge-content");
    Route::delete("delete-aha-edge-content/{id}", "DeleteAhaEdgeContent")->name("delete-aha-edge-content");
    Route::post("update-aha-edge-content/{id}", "UpdateAhaEdgeContent")->name("update-aha-edge-content");
    Route::post("toggle-aha-edge-visibility", "ToggleAhaEdgeVisibility")->name("toggle-aha-edge-visibility");
    Route::post("update-aha-edge-image", "UpdateAhaEdgeImage")->name("update-aha-edge-image");
    // Admin Info
    Route::post("save-admin-info", "SaveAdminInfo")->name("save-admin-info");
    Route::get("fetch-admin-info", "FetchAdminInfo")->name("fetch-admin-info");
    Route::post("toggle-admin-info", "ToggleAdminInfo")->name("toggle-admin-info");
    // Contact Us messages
    Route::get("fetch-contact-messages", "FetchContactMessages")->name("fetch-contact-messages");
    Route::post("toggle-contact-message-read", "ToggleContactMessageRead")->name("toggle-contact-message-read");
    Route::post("delete-contact-message", "DeleteContactMessage")->name("delete-contact-message");
    // Careers: job postings + applications
    Route::get("fetch-career-jobs", "FetchCareerJobs")->name("fetch-career-jobs");
    Route::post("save-career-job", "SaveCareerJob")->name("save-career-job");
    Route::post("toggle-career-job-status", "ToggleCareerJobStatus")->name("toggle-career-job-status");
    Route::post("delete-career-job", "DeleteCareerJob")->name("delete-career-job");
    Route::get("fetch-career-applications", "FetchCareerApplications")->name("fetch-career-applications");
    Route::post("toggle-career-application-read", "ToggleCareerApplicationRead")->name("toggle-career-application-read");
    Route::post("delete-career-application", "DeleteCareerApplication")->name("delete-career-application");
    Route::get("download-career-resume/{id}", "DownloadCareerResume")->name("download-career-resume");
    // Employer registrations (Placement → Register Your Organisation)
    Route::get("fetch-employer-registrations", "FetchEmployerRegistrations")->name("fetch-employer-registrations");
    Route::post("toggle-employer-registration-read", "ToggleEmployerRegistrationRead")->name("toggle-employer-registration-read");
    Route::post("update-employer-registration-status", "UpdateEmployerRegistrationStatus")->name("update-employer-registration-status");
    Route::post("delete-employer-registration", "DeleteEmployerRegistration")->name("delete-employer-registration");
    Route::get("download-employer-document/{id}", "DownloadEmployerDocument")->name("download-employer-document");
    // Membership applications + member engagement interests
    Route::get("fetch-membership-submissions", "FetchMembershipSubmissions")->name("fetch-membership-submissions");
    Route::post("toggle-membership-submission-read", "ToggleMembershipSubmissionRead")->name("toggle-membership-submission-read");
    Route::post("update-membership-submission-status", "UpdateMembershipSubmissionStatus")->name("update-membership-submission-status");
    Route::get("download-membership-file/{id}/{field}", "DownloadMembershipFile")->name("download-membership-file");
    Route::get("download-membership-payment/{id}", "DownloadMembershipPayment")->name("download-membership-payment");

    // Institute Zone → online affiliation: the applications pane and its review
    // actions (approving one creates the institute, so it appears in View
    // Institute).
    Route::get("affiliation-applications", "AffiliationApplicationsPage")->name("affiliation-applications-page");
    Route::get("affiliation-applications-data", "FetchAffiliationApplications")->name("fetch-affiliation-applications");
    Route::get("affiliation-application/{id}", "FetchAffiliationApplication")->name("fetch-affiliation-application");
    Route::post("update-affiliation-application-status", "UpdateAffiliationApplicationStatus")->name("update-affiliation-application-status");
    Route::post("toggle-affiliation-application-read", "ToggleAffiliationApplicationRead")->name("toggle-affiliation-application-read");
    Route::get("download-affiliation-file/{id}/{field}/{index?}", "DownloadAffiliationFile")->name("download-affiliation-file");

    // Navbar → Student Support → online exam form fill up: the "form" pane
    // listing forms submitted from the public /exam-form page, its review and
    // the uploaded-document downloads.
    Route::get("exam-form-applications", "ExamFormApplicationsPage")->name("exam-form-applications-page");
    Route::get("exam-form-applications-data", "FetchExamFormApplications")->name("fetch-exam-form-applications");
    Route::get("exam-form-application/{id}", "FetchExamFormApplication")->name("fetch-exam-form-application");
    Route::post("update-exam-form-application-status", "UpdateExamFormApplicationStatus")->name("update-exam-form-application-status");
    Route::get("download-exam-form-file/{id}/{field}/{index?}", "DownloadExamFormFile")->name("download-exam-form-file");
    // Bank Details
    Route::post("save-bank-details", "SaveBankDetails")->name("save-bank-details");
    Route::get("fetch-bank-details", "FetchBankDetails")->name("fetch-bank-details");
    // University Courses
    Route::get("fetch-university-courses", "FetchUniversityCourses")->name("fetch-university-courses");
    Route::post("save-university-course", "SaveUniversityCourse")->name("save-university-course");
    Route::post("update-landing-statistics", "UpdateLandingStatistics")->name("update-landing-statistics");
    // Testimonials
    Route::post(
        "create-testimonial-content",
    "CreateTestimonialContent",
        )->name("create-testimonial-content");
    Route::get(
        "fetch-testimonial-content",
    "FetchTestimonialContent",
        )->name("fetch-testimonial-content");
    Route::delete(
        "delete-testimonial-content/{id}",
    "DeleteTestimonialContent",
        )->name("delete-testimonial-content");
    Route::post(
        "update-testimonial-content/{id}",
    "UpdateTestimonialContent",
        )->name("update-testimonial-content");
    // Academics - Session
    Route::post("academics/session", "AddAcademicSession")->name(
        "academics-add-session",
    );
    Route::get("academics/session", "FetchAcademicSessions")->name(
        "academics-fetch-sessions",
    );
    Route::patch("academics/session/{id}/toggle-status", "ToggleAcademicSessionStatus")->name(
        "academics-toggle-session-status",
    );
    Route::patch("academics/session/{id}/set-current", "SetCurrentSession")->name(
        "academics-set-current-session",
    );
    Route::patch("academics/session/{id}", "UpdateAcademicSession")->name(
        "academics-update-session",
    );
    // Academics - Occupied
    Route::get("academics/occupied", "FetchOccupied")->name(
        "academics-fetch-occupied",
    );
    Route::post("academics/occupied", "AddOccupied")->name(
        "academics-add-occupied",
    );
    Route::patch("academics/occupied/{id}", "UpdateOccupied")->name(
        "academics-update-occupied",
    );
    Route::delete("academics/occupied/{id}", "DeleteOccupied")->name(
        "academics-delete-occupied",
    );
    Route::get("academics/occupied/check", "CheckSeatAvailability")->name(
        "academics-check-seat",
    );
    Route::post("academics/occupied/expire-pending", "FreePendingSeatsAfterExpiry")->name(
        "academics-expire-pending",
    );
    // Course Batches
    Route::get("/academics/batches", "GetCourseBatchMonths")->name("academics-get-batches");
    Route::post("/academics/batches", "AddCourseBatch")->name("academics-add-batch");
    Route::get("/academics/batches/fetch", "FetchCourseBatches")->name("academics-fetch-batches");
    Route::delete("/academics/batches/delete-by-course-session", "DeleteCourseBatchByCourseSession")->name("academics-delete-batch-by-course-session");
    Route::delete("/academics/batches/{id}", "DeleteCourseBatch")->name("academics-delete-batch");
    Route::patch("/academics/batches/toggle-status", "ToggleCourseBatchStatus")->name("academics-toggle-batch-status");
    // Academics Old - Session (using session_old table)
    Route::post("academics-old/session", "AddOldAcademicSession")->name("academics-old-add-session");
    Route::get("academics-old/session", "FetchOldAcademicSessions")->name("academics-old-fetch-sessions");
    Route::patch("academics-old/session/{id}/toggle-status", "ToggleOldAcademicSessionStatus")->name("academics-old-toggle-session-status");
    // Set-current removed — old student money cut is by institute's allotted fee tier, not session.
    Route::patch("academics-old/session/{id}", "UpdateOldAcademicSession")->name("academics-old-update-session");
    Route::delete("academics-old/session/{id}", "DeleteOldAcademicSession")->name("academics-old-delete-session");
    // Academics Old - Occupied (using occupied_old table)
    Route::get("academics-old/occupied", "FetchOldOccupied")->name("academics-old-fetch-occupied");
    Route::post("academics-old/occupied", "AddOldOccupied")->name("academics-old-add-occupied");
    Route::get("academics-old/occupied/check-seat", "CheckOldSeatAvailability")->name("academics-old-check-seat");
    Route::get("academics-old/occupied/batch-months", "GetOldBatchMonths")->name("academics-old-get-batch-months");
    Route::patch("academics-old/occupied/{id}", "UpdateOldOccupied")->name("academics-old-update-occupied");
    Route::delete("academics-old/occupied/{id}", "DeleteOldOccupied")->name("academics-old-delete-occupied");
    // Academics Old - Batch Schedule (using batch_schedule_old table)
    Route::post("/academics-old/batches", "AddOldBatchSchedule")->name("academics-old-add-batch");
    Route::get("/academics-old/batches/fetch", "FetchOldBatchSchedules")->name("academics-old-fetch-batches");
    Route::delete("/academics-old/batches/delete", "DeleteOldBatchSchedule")->name("academics-old-delete-batch");
    Route::patch("/academics-old/batches/toggle-status", "ToggleOldBatchScheduleStatus")->name("academics-old-toggle-batch-status");
    Route::patch("/academics-old/batches/{id}", "UpdateOldBatchSchedule")->name("academics-old-update-batch");
    Route::get("/academics-old/sessions/fetch", "FetchOldSessionsForBatch")->name("academics-old-fetch-sessions-for-batch");
    // Academics Old - Exam Held (using exam_held_old table)
    Route::post("academics-old/exam-held/year-sems", "FetchOldExamHeldYearSems")->name("academics-old-exam-held-year-sems");
    Route::post("academics-old/exam-held", "AddOldExamHeld")->name("academics-old-add-exam-held");
    Route::get("academics-old/exam-held", "FetchOldExamHeld")->name("academics-old-fetch-exam-held");
    Route::delete("academics-old/exam-held/{id}", "DeleteOldExamHeld")->name("academics-old-delete-exam-held");
    Route::patch("academics-old/exam-held/{id}", "UpdateOldExamHeld")->name("academics-old-update-exam-held");
    // Academics Old - Add Department (using clg_department_old)
    Route::post("academics-old/add-department", "AddOldClgDepartment")->name("academics-old-add-department");
    Route::post("academics-old/update-department", "UpdateOldClgDepartment")->name("academics-old-update-department");
    Route::post("academics-old/delete-department", "DeleteOldClgDepartment")->name("academics-old-delete-department");
    Route::get("academics-old/fetch-departments", "FetchOldClgDepartments")->name("academics-old-fetch-departments");
    // Academics Old - Add Course (using clg_skill_development)
    Route::post("academics-old/add-course", "AddOldClgCourse")->name("academics-old-add-course");
    Route::post("academics-old/update-course", "UpdateOldClgCourse")->name("academics-old-update-course");
    Route::post("academics-old/delete-course", "DeleteOldClgCourse")->name("academics-old-delete-course");
    Route::post("academics-old/fetch-course-details", "FetchOldCoursesByDepartment")->name("academics-old-fetch-courses-by-dept");
    // Academics Old - Center Fee Management (old_center_fees)
    Route::get("academics-old/center-fees", "FetchOldCenterFees")->name("academics-old-center-fees-fetch");
    Route::post("academics-old/center-fees", "SaveOldCenterFee")->name("academics-old-center-fees-save");
    Route::delete("academics-old/center-fees/{id}", "DeleteOldCenterFee")->name("academics-old-center-fees-delete");
    // ====================== Academics 22-26 ======================
    // Session (session_22_26)
    Route::post("academics-22-26/session", "Add226AcademicSession")->name("academics-22-26-add-session");
    Route::get("academics-22-26/session", "Fetch226AcademicSessions")->name("academics-22-26-fetch-sessions");
    Route::patch("academics-22-26/session/{id}/toggle-status", "Toggle226AcademicSessionStatus")->name("academics-22-26-toggle-session-status");
    Route::patch("academics-22-26/session/{id}/set-current", "Set226CurrentSession")->name("academics-22-26-set-current-session");
    Route::patch("academics-22-26/session/clear-current", "Clear226CurrentSession")->name("academics-22-26-clear-current-session");
    Route::patch("academics-22-26/session/{id}", "Update226AcademicSession")->name("academics-22-26-update-session");
    Route::delete("academics-22-26/session/{id}", "Delete226AcademicSession")->name("academics-22-26-delete-session");
    // Occupied (occupied_22_26)
    Route::get("academics-22-26/occupied", "Fetch226Occupied")->name("academics-22-26-fetch-occupied");
    Route::post("academics-22-26/occupied", "Add226Occupied")->name("academics-22-26-add-occupied");
    Route::get("academics-22-26/occupied/check-seat", "Check226SeatAvailability")->name("academics-22-26-check-seat");
    Route::get("academics-22-26/occupied/batch-months", "Get226BatchMonths")->name("academics-22-26-get-batch-months");
    Route::patch("academics-22-26/occupied/{id}", "Update226Occupied")->name("academics-22-26-update-occupied");
    Route::delete("academics-22-26/occupied/{id}", "Delete226Occupied")->name("academics-22-26-delete-occupied");
    // Batch Schedule (batch_schedule_22_26)
    Route::post("/academics-22-26/batches", "Add226BatchSchedule")->name("academics-22-26-add-batch");
    Route::get("/academics-22-26/batches/fetch", "Fetch226BatchSchedules")->name("academics-22-26-fetch-batches");
    Route::delete("/academics-22-26/batches/delete", "Delete226BatchSchedule")->name("academics-22-26-delete-batch");
    Route::patch("/academics-22-26/batches/toggle-status", "Toggle226BatchScheduleStatus")->name("academics-22-26-toggle-batch-status");
    Route::patch("/academics-22-26/batches/{id}", "Update226BatchSchedule")->name("academics-22-26-update-batch");
    Route::get("/academics-22-26/sessions/fetch", "Fetch226SessionsForBatch")->name("academics-22-26-fetch-sessions-for-batch");
    // Exam Held (exam_held_22_26)
    Route::post("academics-22-26/exam-held/year-sems", "Fetch226ExamHeldYearSems")->name("academics-22-26-exam-held-year-sems");
    Route::post("academics-22-26/exam-held", "Add226ExamHeld")->name("academics-22-26-add-exam-held");
    Route::get("academics-22-26/exam-held", "Fetch226ExamHeld")->name("academics-22-26-fetch-exam-held");
    Route::delete("academics-22-26/exam-held/{id}", "Delete226ExamHeld")->name("academics-22-26-delete-exam-held");
    Route::patch("academics-22-26/exam-held/{id}", "Update226ExamHeld")->name("academics-22-26-update-exam-held");
    // Department (clg_department_22_26)
    Route::post("academics-22-26/add-department", "Add226ClgDepartment")->name("academics-22-26-add-department");
    Route::post("academics-22-26/update-department", "Update226ClgDepartment")->name("academics-22-26-update-department");
    Route::post("academics-22-26/delete-department", "Delete226ClgDepartment")->name("academics-22-26-delete-department");
    Route::get("academics-22-26/fetch-departments", "Fetch226ClgDepartments")->name("academics-22-26-fetch-departments");
    // Course (clg_skill_development_22_26)
    Route::post("academics-22-26/add-course", "Add226ClgCourse")->name("academics-22-26-add-course");
    Route::post("academics-22-26/update-course", "Update226ClgCourse")->name("academics-22-26-update-course");
    Route::post("academics-22-26/delete-course", "Delete226ClgCourse")->name("academics-22-26-delete-course");
    Route::post("academics-22-26/fetch-course-details", "Fetch226CoursesByDepartment")->name("academics-22-26-fetch-courses-by-dept");
    // Center Fee Management (old_center_fees_22_26)
    Route::get("academics-22-26/center-fees", "Fetch226CenterFees")->name("academics-22-26-center-fees-fetch");
    Route::post("academics-22-26/center-fees", "Save226CenterFee")->name("academics-22-26-center-fees-save");
    Route::delete("academics-22-26/center-fees/{id}", "Delete226CenterFee")->name("academics-22-26-center-fees-delete");
    // Paginated lists for 22-26 views
    Route::get("admin/226-departments", "Fetch226Departments")->name("admin-226-departments");
    Route::get("admin/226-courses", "Fetch226Courses")->name("admin-226-courses");
    // Wallet
    Route::get("admin/wallet", "WalletIndex")->name("admin-wallet-index");
    Route::post("admin/wallet/topup", "DirectTopUp")->name("admin-wallet-topup");
    Route::get("admin/wallet/requests", "PendingRequests")->name("admin-wallet-requests");
    Route::post("admin/wallet/requests/{id}/approve", "ApproveRequest")->name("admin-wallet-approve");
    Route::post("admin/wallet/requests/{id}/reject", "RejectRequest")->name("admin-wallet-reject");
    Route::get("admin/wallet/transactions/{instituteId}", "InstituteTransactions")->name("admin-wallet-transactions");
    // Institute Renewal Management
    Route::get("admin/renewal/plans", "GetRenewalPlans")->name("admin-renewal-plans-fetch");
    Route::post("admin/renewal/plans", "UpdateRenewalPlans")->name("admin-renewal-plans-update");
    Route::get("admin/renewal/requests", "GetPendingRenewalRequests")->name("admin-renewal-requests-pending");
    Route::post("admin/renewal/requests/{id}/approve", "ApproveRenewalRequest")->name("admin-renewal-approve");
    Route::post("admin/renewal/requests/{id}/reject", "RejectRenewalRequest")->name("admin-renewal-reject");
    Route::get("admin/renewal/certificates", "GetRenewalCertificates")->name("admin-renewal-certificates");
    Route::get("admin/renewal/certificate/{id}", "InstituteRenewalCertificate")->name("admin-institute-renewal-cert");
    // Center Fee Management
    Route::get("admin/center-fees", "FetchCenterFees")->name("admin-center-fees-fetch");
    Route::post("admin/center-fees", "SaveCenterFee")->name("admin-center-fees-save");
    Route::delete("admin/center-fees/{id}", "DeleteCenterFee")->name("admin-center-fees-delete");
    // Institute Affiliation Management
    Route::get("admin/institute-affiliations", "FetchInstituteAffiliations")->name("admin-institute-affiliations-fetch");
    Route::post("admin/institute-affiliations", "SaveInstituteAffiliation")->name("admin-institute-affiliations-save");
    Route::delete("admin/institute-affiliations/{id}", "DeleteInstituteAffiliation")->name("admin-institute-affiliations-delete");
    // Institute Marksheet Approval Flow
    Route::get("admin/institute-admissions", "FetchInstituteAdmissions")->name("admin-institute-admissions");
    Route::get("admin/institute-admissions/months", "FetchApprovedAdmissionMonths")->name("admin-institute-admissions-months");
    Route::get("admin/institute-marksheet/pending", "FetchPendingMarksheets")->name("admin-marksheet-pending");
    Route::get("admin/institute-marksheet/approved", "FetchApprovedMarksheets")->name("admin-marksheet-approved");
    Route::get("admin/institute-marksheet/approved/months", "FetchApprovedMarksheetMonths")->name("admin-marksheet-approved-months");
    Route::get("admin/institute-marksheet/exam-held-options/{semesterId}", "FetchExamHeldForSemester")->name("admin-marksheet-exam-held-options");
    Route::post("admin/institute-marksheet/semester/approve", "ApproveSemester")->name("admin-marksheet-semester-approve");
    Route::get("admin/marksheet-back", "MarksheetBack")->name("admin-marksheet-back");
    Route::get("admin/old-marksheet/back", "OldMarksheetBack")->name("admin-old-marksheet-back");
    Route::get("admin/student-226-marksheet/back", "View226MarksheetBack")->name("admin-226-marksheet-back");
    // Admin Institute Marksheet Entry (Auto-Approve)
    Route::get("admin/institute-marksheet/edit/{enrollmentno}", "AdminInstituteMarksheetEdit")->name("admin-institute-marksheet-edit");
    Route::post("admin/institute-marksheet/save", "AdminInstituteMarksheetSave")->name("admin-institute-marksheet-save");
    Route::post("admin/institute-marksheet/semester/reject", "RejectSemester")->name("admin-marksheet-semester-reject");
    Route::post("admin/institute-marksheet/semester/ajax-save", "AdminInstituteMarksheetSemesterSave")->name("admin-institute-marksheet-semester-save");
    Route::get("admin/institute-marksheet/semester/view/{semesterId}", "ViewSemesterMarksheet")->name("admin-marksheet-semester-view");
    // ─── Admin Old Marksheet (semester-based for old students) ───
    Route::get("admin/old-marksheet/edit/{enrollmentno}", "AdminInstituteOldMarksheetEdit")->name("admin-old-marksheet-edit");
    Route::post("admin/old-marksheet/semester/ajax-save", "AdminInstituteOldMarksheetSemesterSave")->name("admin-old-marksheet-semester-save");
    Route::get("admin/old-marksheet/pending", "FetchOldPendingMarksheets")->name("admin-old-marksheet-pending");
    Route::get("admin/old-marks-entry/list", "FetchOldMarksEntryList")->name("admin-old-marks-entry-list");
    Route::get("admin/old-marksheet/approved", "FetchOldApprovedMarksheets")->name("admin-old-marksheet-approved");
    Route::get("admin/old-marksheet/approved/months", "FetchOldApprovedMarksheetMonths")->name("admin-old-marksheet-approved-months");
    Route::get("admin/old-marksheet/exam-held-options/{semesterId}", "FetchOldExamHeldForSemester")->name("admin-old-marksheet-exam-held-options");
    Route::post("admin/old-marksheet/semester/approve", "ApproveOldSemester")->name("admin-old-marksheet-semester-approve");
    Route::post("admin/old-marksheet/semester/reject", "RejectOldSemester")->name("admin-old-marksheet-semester-reject");
    Route::get("admin/old-marksheet/semester/view/{semesterId}", "ViewOldSemesterMarksheet")->name("admin-old-marksheet-semester-view");
    Route::get("admin/old-marksheet/semester/download/{semesterId}", "DownloadOldSemesterMarksheetPdf")->name("admin-old-marksheet-download-pdf");
    Route::get("admin/student-226-marksheet/edit/{enrollmentno}", "Admin226MarksheetEdit")->name("admin-226-marksheet-edit");
    Route::post("admin/student-226-marksheet/semester/ajax-save", "Admin226MarksheetSemesterSave")->name("admin-226-marksheet-semester-save");
    Route::get("admin/student-226-marksheet/pending", "Fetch226PendingMarksheets")->name("admin-226-marksheet-pending");
    Route::get("admin/student-226-marks-entry/list", "Fetch226MarksEntryList")->name("admin-226-marks-entry-list");
    Route::get("admin/student-226-marksheet/approved", "Fetch226ApprovedMarksheets")->name("admin-226-marksheet-approved");
    Route::get("admin/student-226-marksheet/approved/months", "Fetch226ApprovedMarksheetMonths")->name("admin-226-marksheet-approved-months");
    Route::get("admin/student-226-marksheet/exam-held-options/{semesterId}", "Fetch226ExamHeldForSemester")->name("admin-226-marksheet-exam-held-options");
    Route::post("admin/student-226-marksheet/semester/approve", "Approve226Semester")->name("admin-226-marksheet-semester-approve");
    Route::post("admin/student-226-marksheet/semester/reject", "Reject226Semester")->name("admin-226-marksheet-semester-reject");
    Route::get("admin/student-226-marksheet/semester/view/{semesterId}", "View226SemesterMarksheet")->name("admin-226-marksheet-semester-view");
    Route::get("admin/student-226-marksheet/semester/download/{semesterId}", "Download226SemesterMarksheetPdf")->name("admin-226-marksheet-download-pdf");
    // Admit Cards
    Route::get("admin/admit-cards", "FetchAdmitCards")->name("admin-admit-cards");
    Route::post("admin/admit-cards/approve-all", "ApproveAllAdmitCards")->name("admin-admit-cards-approve-all");
    Route::post("admin/admit-cards/toggle-hold/{id}", "ToggleAdmitCardHold")->name("admin-admit-cards-toggle-hold");
    Route::get("admin/admit-card/pdf/{studentId}", "GenerateAdmitCardPdf")->name("admin-admit-card-pdf");
    Route::get("admin/id-card/{enrollmentNo}", "GenerateIdCard")->name("admin-id-card");
    Route::get("admin/institute/id-card/{id}", "GenerateInstituteIdCard")->name("admin-institute-id-card");
    Route::get("admin/student-22-26/id-card/{enrollmentNo}", "Generate226StudentIdCard")->name("admin-226-student-id-card");
    // Admit Card Cascade Filters
    Route::get("admin/admit-cards/sessions", "FetchAdmitCardSessions")->name("admin-admit-cards-sessions");
    Route::get("admin/admit-cards/years-sems", "FetchAdmitCardYearsSems")->name("admin-admit-cards-years-sems");
    Route::get("admin/admit-cards/batches", "FetchAdmitCardBatches")->name("admin-admit-cards-batches");
    });
    Route::get('admin/document-verification', [DocumentVerificationController::class, 'scanner'])->name('document-scanner');
    Route::post('admin/document-verification', [DocumentVerificationController::class, 'scan'])->name('document-scan');
    Route::get('admin/audit-log/admin', [\App\Http\Controllers\AuditLogController::class, 'adminLogs'])->name('audit-log-admin');
    Route::get('admin/audit-log/center', [\App\Http\Controllers\AuditLogController::class, 'centerLogs'])->name('audit-log-center');
});
Route::get('verify/document/{token}', [DocumentVerificationController::class, 'show'])->name('document-verify');
Route::get('verify/institute-document/{token}', [DocumentVerificationController::class, 'showInstitute'])->name('institute-document-verify');
// PUBLIC Authentication-No verification (Document Auth system Phase 2) —
// registry driven, additive. Registered AFTER the legacy token routes above
// (which use two path segments) so they remain untouched.
Route::get('verify', [DocumentVerificationController::class, 'authLanding'])->name('verify-landing');
// The pattern is deliberately loose. It used to be exactly [A-Za-z0-9]{12},
// which meant the verification form on /verify sent anyone whose code was a
// different length straight to a bare 404: the landing action redirects to
// this route with whatever was typed, and route() does not check the where()
// pattern. Real people hit it - the access log has /verify/G221001106 (a real
// 22-26 enrolment number) and /verify/WNM3XR2C. The controller already
// answers an unknown code with a proper INVALID page, so letting anything
// code-shaped through is both kinder and more honest than a 404.
// Single segment only - no slash in the class, or this would swallow paths
// like verify/a/b. The throttle matches fellowship-verify-show: the lookup is
// public and now accepts far more shapes, so cap the guessing rate.
Route::get('verify/{authNo}', [DocumentVerificationController::class, 'verifyByAuthNo'])
    ->where('authNo', '[A-Za-z0-9][A-Za-z0-9-]{0,39}')
    ->middleware('throttle:60,1')
    ->name('verify-auth');
Route::controller(AuthenticationController::class)->group(function () {
    Route::get("admin-login", "Adminlogin")->name("Adminlogin");
    Route::get("employee-login", "Employeelogin")->name("Employeelogin");
    Route::get("center-login", "Centerlogin")->name("Centerlogin");
    Route::get("student-login", "Studentlogin")->name("Studentlogin");
    Route::get("member-login", "Memberlogin")->name("Memberlogin");
    Route::post("admin-verify", "AdminCheck")->name("admin-login-form")->middleware('throttle:login');
    Route::post("employee-verify", "EmployeeCheck")->name(
        "employee-login-form",
    )->middleware('throttle:login');
    Route::post("center-verify", "CenterCheck")->name("center-login-form")->middleware('throttle:login');
    Route::post("student-verify", "StudentCheck")->name("student-login-form");
    Route::post("member-verify", "MemberCheck")->name("member-login-form");
});
// Staff portal (Employee Login): exam staff and teachers.
Route::middleware(\App\Http\Middleware\EnsureStaff::class)->controller(\App\Http\Controllers\StaffController::class)->group(function () {
    Route::get("staff-dashboard", "dashboard")->name("staff-dashboard");
    Route::post("staff/password", "changePassword")->name("staff-password")->middleware('throttle:10,1');
    Route::post("staff/logout", "logout")->name("staff-logout");
});
Route::middleware(\App\Http\Middleware\EnsureStaff::class)->controller(\App\Http\Controllers\StaffPayslipController::class)->group(function () {
    Route::get("staff/payslips", "index")->name("staff-payslips");
    Route::get("staff/payslips/{id}", "show")->whereNumber('id')->name("staff-payslip");
});
// Admin: staff accounts / roles and exam-mode review (Online Exam, step 1).
Route::middleware("auth:admin")->controller(\App\Http\Controllers\AdminStaffController::class)->group(function () {
    Route::get("admin/staff", "index")->name("admin-staff");
    Route::post("admin/staff", "store")->name("admin-staff-store");
    Route::post("admin/staff/{staff}", "update")->name("admin-staff-update");
    Route::get("admin/exam-mode", "examModes")->name("admin-exam-mode");
    Route::post("admin/exam-mode", "decideExamMode")->name("admin-exam-mode-decide");
});
// Analytics dashboards (charts and KPIs).
Route::get("admin/analytics", [\App\Http\Controllers\AnalyticsController::class, "admin"])->middleware("auth:admin")->name("admin-analytics");
Route::get("institute/analytics", [\App\Http\Controllers\AnalyticsController::class, "centre"])->middleware("auth:center")->name("center-analytics");
// Global search (Ctrl+K) and Student 360 for admins and study centres (checked in the controller).
Route::get("panel/search", [\App\Http\Controllers\PanelSearchController::class, "search"])->middleware("throttle:90,1")->name("panel-search");
Route::get("panel/student/{source}/{enrollment}", [\App\Http\Controllers\PanelSearchController::class, "student"])->where("enrollment", ".+")->name("student-360");

Route::get("google-reviews", [\App\Http\Controllers\GoogleReviewsController::class, "show"])->middleware("throttle:30,1")->name("google-reviews");

Route::controller(\App\Http\Controllers\IntegrationsController::class)->prefix("admin/integrations")->middleware("auth:admin")->group(function () {
    Route::get("/", "index")->name("admin-integrations");
    Route::post("google", "saveGoogle")->middleware("throttle:10,1")->name("admin-integrations-google");
    Route::post("google/test", "testGoogle")->middleware("throttle:10,1")->name("admin-integrations-google-test");
    Route::post("razorpay", "saveRazorpay")->middleware("throttle:10,1")->name("admin-integrations-razorpay");
    Route::post("razorpay/test", "testRazorpay")->middleware("throttle:10,1")->name("admin-integrations-razorpay-test");
    Route::post("turnstile", "saveTurnstile")->middleware("throttle:10,1")->name("admin-integrations-turnstile");
    Route::post("assistant-ai", "saveAi")->middleware("throttle:10,1")->name("admin-integrations-assistant-ai");
    Route::post("mail/test", "testMail")->middleware("throttle:10,1")->name("admin-integrations-mail-test");
});

// Office: the downloads library and the fraud reports. Nothing is deleted in
// either - a file is switched off and a report is closed with a finding.
Route::controller(\App\Http\Controllers\DownloadsController::class)->prefix("admin/downloads")->middleware("auth:admin")->group(function () {
    Route::get("/", "manage")->name("admin-downloads");
    Route::post("/", "save")->name("admin-downloads-save");
    Route::post("{id}", "save")->whereNumber("id")->name("admin-downloads-save-one");
    Route::post("{id}/toggle", "toggle")->whereNumber("id")->name("admin-downloads-toggle");
});

Route::controller(\App\Http\Controllers\FraudReportController::class)->prefix("admin/fraud-reports")->middleware("auth:admin")->group(function () {
    Route::get("/", "manage")->name("admin-fraud-reports");
    Route::post("{id}/status", "setStatus")->whereNumber("id")->name("admin-fraud-report-status");
    Route::get("{id}/evidence", "evidence")->whereNumber("id")->name("admin-fraud-report-evidence");
});

// Online payments (Razorpay): centre wallet top-up, student portal activation.
Route::controller(\App\Http\Controllers\RazorpayController::class)->group(function () {
    Route::post("pay/wallet/order", "walletOrder")->middleware(["auth:center", "throttle:10,1"])->name("rzp-wallet-order");
    Route::post("pay/portal/order", "portalOrder")->middleware("throttle:10,1")->name("rzp-portal-order");
    Route::post("pay/exam/order", "examOrder")->middleware("throttle:10,1")->name("rzp-exam-order");
    Route::post("pay/admission/order", "admissionOrder")->middleware("throttle:10,1")->name("rzp-admission-order");
    Route::post("pay/fees/order", "feeOrder")->middleware("throttle:10,1")->name("rzp-fee-order");
    Route::post("pay/verify", "verify")->middleware("throttle:30,1")->name("rzp-verify");
    Route::post("pay/failed", "failed")->middleware("throttle:30,1")->name("rzp-failed");
    Route::post("razorpay/webhook", "webhook")->middleware("throttle:120,1")->name("rzp-webhook");
    Route::get("admin/online-payments", "index")->middleware("auth:admin")->name("admin-online-payments");
});

// Installable panels (PWA): manifest, icons, service worker, start and offline pages.
Route::controller(\App\Http\Controllers\PwaController::class)->group(function () {
    Route::get("manifest.webmanifest", "manifest")->name("pwa-manifest");
    Route::get("pwa/icon/{size}/{purpose}.png", "icon")->whereNumber("size")->whereIn("purpose", ["any", "maskable"])->name("pwa-icon");
    Route::get("sw.js", "worker")->name("pwa-worker");
    Route::get("panel/app", "app")->name("pwa-app");
    Route::get("offline", "offline")->name("pwa-offline");
});

// Security pro: own Security page (admin, centre or staff) and the admin audit log.
Route::controller(\App\Http\Controllers\PanelSecurityController::class)->prefix("panel/security")->middleware("throttle:60,1")->group(function () {
    Route::get("/", "index")->name("panel-security");
    Route::post("app/start", "startApp")->name("panel-security-app-start");
    Route::post("app/confirm", "confirmApp")->middleware("throttle:10,1")->name("panel-security-app-confirm");
    Route::post("app/cancel", "cancelSetup")->name("panel-security-app-cancel");
    Route::post("app/disable", "disableApp")->middleware("throttle:10,1")->name("panel-security-app-disable");
    Route::post("app/recovery", "recoveryCodes")->middleware("throttle:10,1")->name("panel-security-recovery");
    Route::post("sessions/{id}/end", "endSession")->whereNumber("id")->name("panel-security-end");
    Route::post("sessions/end-others", "endOthers")->name("panel-security-end-others");
});
Route::controller(\App\Http\Controllers\SecurityAuditController::class)->prefix("admin/security-log")->middleware("auth:admin")->group(function () {
    Route::get("/", "index")->name("admin-audit-log");
    Route::post("sessions/{id}/end", "endSession")->whereNumber("id")->name("admin-session-end");
    Route::post("users/{guard}/{userId}/sign-out", "endUser")->whereIn("guard", ["admin", "center", "staff"])->name("admin-user-signout");
    Route::post("users/{guard}/{userId}/app-off", "appOff")->whereIn("guard", ["admin", "center", "staff"])->name("admin-app-off");
    Route::post("help-code", "helpCode")->middleware("throttle:20,1")->name("admin-login-help-code");
});
// Mobile app: students signed in on the app (admin can sign one out).
Route::middleware("auth:admin")->controller(\App\Http\Controllers\AdminAppSigninController::class)->group(function () {
    Route::get("admin/app-signins", "index")->name("admin-app-signins");
    Route::post("admin/app-signins/{id}/revoke", "revoke")->whereNumber('id')->name("admin-app-signins-revoke");
});
// Online Exam Portal (students). Only these exam pages are time-gated; the student portal is always open.
Route::middleware(\App\Http\Middleware\EnsurePortalActive::class)->controller(\App\Http\Controllers\StudentExamController::class)->group(function () {
    Route::get("online-exam", "index")->name("online-exam");
    Route::get("online-exam/results", "results")->name("online-exam-results");
    Route::get("online-exam/results/{attemptId}/reevaluation", [\App\Http\Controllers\ExamReevalController::class, "form"])->whereNumber('attemptId')->name("online-exam-reeval");
    Route::post("online-exam/results/{attemptId}/reevaluation", [\App\Http\Controllers\ExamReevalController::class, "request"])->whereNumber('attemptId')->name("online-exam-reeval-request")->middleware('throttle:10,1');
    Route::post("online-exam/{examId}/start", "start")->whereNumber('examId')->name("online-exam-start")->middleware('throttle:20,1');
    Route::get("online-exam/attempt/{attemptId}", "take")->whereNumber('attemptId')->name("online-exam-take");
    Route::get("online-exam/attempt/{attemptId}/paper", "paper")->whereNumber('attemptId')->middleware('throttle:60,1');
    Route::post("online-exam/attempt/{attemptId}/save", "save")->whereNumber('attemptId')->middleware('throttle:300,1');
    Route::post("online-exam/attempt/{attemptId}/ping", "ping")->whereNumber('attemptId')->middleware('throttle:30,1');
    Route::post("online-exam/attempt/{attemptId}/event", "event")->whereNumber('attemptId')->middleware('throttle:60,1');
    Route::post("online-exam/attempt/{attemptId}/snap", "snap")->whereNumber('attemptId')->middleware('throttle:12,1');
    Route::post("online-exam/attempt/{attemptId}/submit", "submit")->whereNumber('attemptId')->middleware('throttle:20,1');
});
// Online Class (Google Meet). Students: only through the portal Join button.
Route::middleware(\App\Http\Middleware\EnsurePortalActive::class)->controller(\App\Http\Controllers\StudentClassController::class)->group(function () {
    Route::get("online-class", "index")->name("online-class");
    Route::get("online-class/{id}/join", "join")->whereNumber('id')->name("online-class-join")->middleware('throttle:30,1');
    Route::get("online-class/{id}/material/{materialId}", "material")->whereNumber(['id', 'materialId'])->name("online-class-material");
});
// Attendance register: teachers / academic admins / admin / study centres take it; students see their own.
Route::middleware(\App\Http\Middleware\EnsureAttendanceTaker::class)->prefix('attendance')->controller(\App\Http\Controllers\AttendanceController::class)->group(function () {
    Route::get("/", "index")->name("attendance");
    Route::post("/", "start")->name("attendance-start");
    Route::get("register", "register")->name("attendance-register");
    Route::get("{id}", "take")->whereNumber('id')->name("attendance-take");
    Route::post("{id}/save", "save")->whereNumber('id')->name("attendance-save");
    Route::post("{id}/delete", "destroy")->whereNumber('id')->name("attendance-delete");
    Route::get("{id}/qr", "qr")->whereNumber('id')->name("attendance-qr");
    Route::post("{id}/qr", "qrToggle")->whereNumber('id')->name("attendance-qr-toggle");
    Route::get("{id}/qr/live", "qrLive")->whereNumber('id')->name("attendance-qr-live")->middleware('throttle:60,1');
    Route::post("{id}/qr/finish", "qrFinish")->whereNumber('id')->name("attendance-qr-finish");
});
// QR attendance: the link inside the class QR (students scan with their phone).
Route::get("a/{token}", [\App\Http\Controllers\AttendanceController::class, "scan"])->where('token', '[0-9a-f-]{20,50}')->name("attendance-scan")->middleware('throttle:30,1');
Route::match(['get', 'post'], "attendance-scan", [\App\Http\Controllers\AttendanceController::class, "scanConfirm"])->name("attendance-scan-confirm")->middleware('throttle:30,1');
Route::middleware(\App\Http\Middleware\EnsureAttendanceTaker::class)->controller(\App\Http\Controllers\PerformanceController::class)->group(function () {
    Route::get("performance", "index")->name("performance");
    Route::get("performance/{source}/{enr}", "show")->where(['source' => '[a-z0-9_]+', 'enr' => '[A-Za-z0-9/_-]+'])->name("performance-student");
});
Route::get("my-progress", [\App\Http\Controllers\PerformanceController::class, "mine"])->name("my-progress")->middleware(\App\Http\Middleware\EnsurePortalActive::class);
Route::get("my-attendance", [\App\Http\Controllers\AttendanceController::class, "mine"])->name("my-attendance")->middleware(\App\Http\Middleware\EnsurePortalActive::class);

// Notification bell (students, staff, admin).
Route::controller(\App\Http\Controllers\NotificationController::class)->group(function () {
    Route::get("notifications", "index")->name("notifications");
    Route::get("notifications/feed", "feed")->name("notifications-feed")->middleware('throttle:120,1');
    Route::post("notifications/seen", "seen")->name("notifications-seen")->middleware('throttle:60,1');
});

// Reviews written by the council's own students and centres; the office approves
// each one before it shows on the landing page as a testimonial.
// No EnsurePortalActive here on purpose: a student who finished the course years
// ago is exactly who a review should come from, and writing one must not sit
// behind the portal activation fee. Signing in is still required.
Route::get("my-review", [\App\Http\Controllers\ReviewController::class, "student"])->name("student-review");
Route::post("my-review", [\App\Http\Controllers\ReviewController::class, "storeStudent"])->name("student-review-store")->middleware('throttle:5,1');
Route::post("institute/review", [\App\Http\Controllers\ReviewController::class, "storeCentre"])->name("centre-review-store")->middleware(['auth:center', 'throttle:5,1']);
Route::middleware("auth:admin")->controller(\App\Http\Controllers\ReviewController::class)->group(function () {
    Route::get("admin/reviews", "pending")->name("admin-reviews");
    Route::post("admin/reviews/{id}/approve", "approve")->whereNumber('id')->name("admin-review-approve");
    Route::post("admin/reviews/{id}/reject", "reject")->whereNumber('id')->name("admin-review-reject");
});

// Referral system: students refer new students; the office approves and pays the reward.
Route::get("refer", [\App\Http\Controllers\ReferralController::class, "index"])->name("refer")->middleware(\App\Http\Middleware\EnsurePortalActive::class);
Route::middleware(\App\Http\Middleware\EnsureAccounts::class)->prefix('erp/referrals')->controller(\App\Http\Controllers\ErpReferralController::class)->group(function () {
    Route::get("/", "index")->name("erp-referrals");
    Route::post("/", "store")->name("erp-referral-store");
    Route::post("rates", "rates")->name("erp-referral-rates");
    Route::post("{id}/approve", "approve")->whereNumber('id')->name("erp-referral-approve");
    Route::post("{id}/reject", "reject")->whereNumber('id')->name("erp-referral-reject");
    Route::post("{id}/pay", "pay")->whereNumber('id')->name("erp-referral-pay");
});

// Doubt clearance: students ask, teachers answer.
Route::middleware(\App\Http\Middleware\EnsurePortalActive::class)->controller(\App\Http\Controllers\DoubtController::class)->group(function () {
    Route::get("doubts", "index")->name("doubts");
    Route::post("doubts", "store")->name("doubt-store")->middleware('throttle:10,1');
    Route::get("doubts/{id}", "show")->whereNumber('id')->name("doubt");
    Route::post("doubts/{id}/reply", "reply")->whereNumber('id')->name("doubt-reply")->middleware('throttle:20,1');
    Route::post("doubts/{id}/solved", "solve")->whereNumber('id')->name("doubt-solve");
});
// Help & support tickets: students (/support), study centres (/institute/support, inside the centre dashboard), office help desk.
Route::controller(\App\Http\Controllers\SupportController::class)->group(function () {
    Route::get("support", "index")->name("support");
    Route::post("support", "store")->name("support-store")->middleware('throttle:10,1');
    Route::get("support/{id}", "show")->whereNumber('id')->name("support-show");
    Route::post("support/{id}/reply", "reply")->whereNumber('id')->name("support-reply")->middleware('throttle:20,1');
    Route::post("support/{id}/resolve", "resolve")->whereNumber('id')->name("support-resolve");
    Route::get("support/file/{messageId}", "file")->whereNumber('messageId')->name("support-file");
    Route::prefix("support-desk")->group(function () {
        Route::get("/", "desk")->name("support-desk");
        Route::get("{id}", "deskShow")->whereNumber('id')->name("support-desk-show");
        Route::post("{id}/reply", "deskReply")->whereNumber('id')->name("support-desk-reply")->middleware('throttle:60,1');
        Route::post("{id}/update", "deskUpdate")->whereNumber('id')->name("support-desk-update");
    });
});
Route::middleware("auth:center")->prefix("institute/support")->controller(\App\Http\Controllers\SupportController::class)->group(function () {
    Route::get("/", "index")->defaults('as', 'centre')->name("center-support");
    Route::post("/", "store")->defaults('as', 'centre')->name("center-support-store")->middleware('throttle:10,1');
    Route::get("{id}", "show")->whereNumber('id')->defaults('as', 'centre')->name("center-support-show");
    Route::post("{id}/reply", "reply")->whereNumber('id')->defaults('as', 'centre')->name("center-support-reply")->middleware('throttle:20,1');
    Route::post("{id}/resolve", "resolve")->whereNumber('id')->defaults('as', 'centre')->name("center-support-resolve");
});
Route::get("doubts/file/{messageId}", [\App\Http\Controllers\DoubtController::class, "file"])->whereNumber('messageId')->name("doubt-file");
Route::middleware(\App\Http\Middleware\EnsureClassStaff::class)->prefix('doubt-desk')->controller(\App\Http\Controllers\DoubtController::class)->group(function () {
    Route::get("/", "desk")->name("doubt-desk");
    Route::get("{id}", "deskShow")->whereNumber('id')->name("doubt-desk-show");
    Route::post("{id}/answer", "answer")->whereNumber('id')->name("doubt-answer")->middleware('throttle:60,1');
    Route::post("{id}/assign", "assign")->whereNumber('id')->name("doubt-assign");
});
Route::middleware(\App\Http\Middleware\EnsureClassStaff::class)->prefix('class-manage')->controller(\App\Http\Controllers\OnlineClassController::class)->group(function () {
    Route::get("/", "index")->name("class-manage");
    Route::get("new", "create")->name("class-create");
    Route::post("/", "store")->name("class-store");
    Route::get("{id}", "show")->whereNumber('id')->name("class-show");
    Route::get("{id}/edit", "edit")->whereNumber('id')->name("class-edit");
    Route::post("{id}", "update")->whereNumber('id')->name("class-update");
    Route::post("{id}/cancel", "cancel")->whereNumber('id')->name("class-cancel");
    Route::post("{id}/link", "updateLink")->whereNumber('id')->name("class-link");
    Route::get("{id}/start", "start")->whereNumber('id')->name("class-start");
    Route::post("{id}/attendance", "markAttendance")->whereNumber('id')->name("class-attendance");
    Route::post("{id}/materials", "addMaterial")->whereNumber('id')->name("class-material-add");
    Route::post("{id}/materials/{materialId}/remove", "deleteMaterial")->whereNumber(['id', 'materialId'])->name("class-material-delete");
    Route::get("{id}/materials/{materialId}", "downloadMaterial")->whereNumber(['id', 'materialId'])->name("class-material");
});
// ERP — student fees (admin or Accounts staff).
Route::middleware(\App\Http\Middleware\EnsureAccounts::class)->prefix('erp/fees')->controller(\App\Http\Controllers\ErpFeeController::class)->group(function () {
    Route::get("/", "dashboard")->name("erp-fees");
    Route::get("plans", "plans")->name("erp-plans");
    Route::post("plans", "storePlan")->name("erp-plan-store");
    Route::post("plans/build-all", "storeAllPlans")->name("erp-plan-store-all");
    Route::get("plans/{id}", "plan")->whereNumber('id')->name("erp-plan");
    Route::post("plans/{id}", "updatePlan")->whereNumber('id')->name("erp-plan-update");
    Route::post("plans/{id}/items", "addItem")->whereNumber('id')->name("erp-plan-item-store");
    Route::post("plans/{id}/items/{itemId}/delete", "deleteItem")->whereNumber(['id', 'itemId'])->name("erp-plan-item-delete");
    Route::get("students", "students")->name("erp-students");
    Route::post("accounts", "openAccount")->name("erp-account-open");
    Route::post("bulk", "bulkAssign")->name("erp-bulk");
    Route::get("accounts/{id}", "account")->whereNumber('id')->name("erp-account");
    Route::post("accounts/{id}", "updateAccount")->whereNumber('id')->name("erp-account-update");
    Route::post("accounts/{id}/dues", "addDue")->whereNumber('id')->name("erp-due-store");
    Route::post("accounts/{id}/dues/{dueId}/delete", "deleteDue")->whereNumber(['id', 'dueId'])->name("erp-due-delete");
    Route::post("accounts/{id}/receipts", "storeReceipt")->whereNumber('id')->name("erp-receipt-store")->middleware('throttle:30,1');
    Route::post("accounts/{id}/receipts/{receiptId}/cancel", "cancelReceipt")->whereNumber(['id', 'receiptId'])->name("erp-receipt-cancel");
    Route::get("receipts/{receiptId}", "receipt")->whereNumber('receiptId')->name("erp-receipt");
    Route::get("dues", "dues")->name("erp-dues");
    Route::post("auto-open", "saveAuto")->name("erp-fees-auto");
    Route::post("reminders", "saveRemind")->name("erp-fees-remind");
});
// ERP — expenses, other income, income & expense report (admin or Accounts staff).
Route::middleware(\App\Http\Middleware\EnsureAccounts::class)->prefix('erp/finance')->controller(\App\Http\Controllers\ErpFinanceController::class)->group(function () {
    Route::get("/", "report")->name("erp-report");
    Route::get("entries", "entries")->name("erp-entries");
    Route::post("entries", "store")->name("erp-entry-store")->middleware('throttle:60,1');
    Route::post("entries/{id}/void", "void")->whereNumber('id')->name("erp-entry-void");
    Route::get("entries/{id}/bill", "bill")->whereNumber('id')->name("erp-entry-bill");
    Route::post("categories", "addCategory")->name("erp-category-store");
});
// Student portal activation: students send payment proof; the office approves (admin or Accounts).
Route::get("portal-activation", [\App\Http\Controllers\PortalActivationController::class, "show"])->name("portal-activation");
Route::post("portal-activation", [\App\Http\Controllers\PortalActivationController::class, "store"])->name("portal-activation-store")->middleware('throttle:6,1');
Route::get('erp/mis', [\App\Http\Controllers\ErpMisController::class, 'index'])->middleware(\App\Http\Middleware\EnsureAccounts::class)->name('erp-mis');

Route::middleware(\App\Http\Middleware\EnsureAccounts::class)->prefix('erp/activations')->controller(\App\Http\Controllers\ErpActivationController::class)->group(function () {
    Route::get("/", "index")->name("erp-activations");
    Route::post("manual", "manual")->name("erp-activation-manual");
    Route::post("{id}/approve", "approve")->whereNumber('id')->name("erp-activation-approve");
    Route::post("{id}/reject", "reject")->whereNumber('id')->name("erp-activation-reject");
    Route::get("{id}/proof", "screenshot")->whereNumber('id')->name("erp-activation-file");
});
// ERP — HR and payroll (admin, HR or Accounts staff).
Route::middleware(\App\Http\Middleware\EnsureHr::class)->prefix('erp/hr')->controller(\App\Http\Controllers\ErpHrController::class)->group(function () {
    Route::get("/", "employees")->name("erp-employees");
    Route::post("employees", "storeEmployee")->name("erp-employee-store");
    Route::get("employees/{id}", "employee")->whereNumber('id')->name("erp-employee");
    Route::post("employees/{id}", "updateEmployee")->whereNumber('id')->name("erp-employee-update");
    Route::get("attendance", "attendance")->name("erp-attendance");
    Route::post("attendance", "saveAttendance")->name("erp-attendance-save");
    Route::get("payroll", "payroll")->name("erp-payroll");
    Route::post("payroll/generate", "generate")->name("erp-payroll-generate");
    Route::post("payroll/finalize", "finalize")->name("erp-payroll-finalize");
    Route::post("payslips/{id}", "updateSlip")->whereNumber('id')->name("erp-payslip-update");
    Route::post("payslips/{id}/pay", "pay")->whereNumber('id')->name("erp-payslip-pay");
    Route::get("payslips/{id}", "payslip")->whereNumber('id')->name("erp-payslip");
});
// ERP — visitor register + asset register (admin, HR or accounts staff).
Route::middleware(\App\Http\Middleware\EnsureHr::class)->prefix('erp/office')->controller(\App\Http\Controllers\ErpOfficeController::class)->group(function () {
    Route::get("visitors", "visitors")->name("erp-visitors");
    Route::post("visitors", "visitorStore")->name("erp-visitor-store");
    Route::get("visitors/export", "visitorsCsv")->name("erp-visitors-export");
    Route::post("visitors/{id}/status", "visitorStatus")->whereNumber('id')->name("erp-visitor-status");
    Route::get("visitors/{id}/slip", "visitorSlip")->whereNumber('id')->name("erp-visitor-slip");
    Route::get("assets", "assets")->name("erp-assets");
    Route::post("assets", "assetStore")->name("erp-asset-store");
    Route::get("assets/labels", "assetLabels")->name("erp-asset-labels");
    Route::get("assets/{id}", "asset")->whereNumber('id')->name("erp-asset");
    Route::post("assets/{id}", "assetUpdate")->whereNumber('id')->name("erp-asset-update");
    Route::post("assets/{id}/event", "assetEvent")->whereNumber('id')->name("erp-asset-event");
    Route::get("assets/{id}/bill", "assetBill")->whereNumber('id')->name("erp-asset-bill");
});
// ERP — admission enquiries / CRM (admin or Admission Counsellor).
Route::middleware(\App\Http\Middleware\EnsureCrm::class)->prefix('erp/crm')->controller(\App\Http\Controllers\ErpCrmController::class)->group(function () {
    Route::get("/", "index")->name("erp-crm");
    Route::post("/", "store")->name("erp-crm-store");
    Route::post("import", "import")->name("erp-crm-import");
    Route::get("{id}", "show")->whereNumber('id')->name("erp-lead");
    Route::post("{id}", "update")->whereNumber('id')->name("erp-lead-update");
    Route::post("{id}/activity", "activity")->whereNumber('id')->name("erp-lead-activity");
});
// Local AI helper (admin and staff): drafts from the model on our own server; access checked in the controller.
Route::controller(\App\Http\Controllers\AiController::class)->prefix('ai')->group(function () {
    Route::get("/", "page")->name("ai-helper");
    Route::post("run", "run")->middleware('throttle:20,1')->name("ai-run");
    Route::get("job/{id}", "job")->whereNumber('id')->middleware('throttle:120,1')->name("ai-job");
    Route::post("questions", "saveQuestions")->name("ai-save-questions");
});
// Free WhatsApp: ready messages opened on the sender's own WhatsApp (wa.me); access checked in the controller.
Route::controller(\App\Http\Controllers\WhatsAppController::class)->prefix('wa')->group(function () {
    Route::post("send", "send")->middleware('throttle:120,1')->name("wa-send");
    Route::get("send-list", "bulk")->name("wa-bulk");
    Route::get("messages", "templates")->name("wa-templates");
    Route::post("messages", "templateSave")->name("wa-template-store");
    Route::post("messages/{id}", "templateSave")->whereNumber('id')->name("wa-template-update");
    Route::post("messages/{id}/delete", "templateDelete")->whereNumber('id')->name("wa-template-delete");
});
// Telecalling inside the CRM (call from own phone, record outcome here).
Route::middleware(\App\Http\Middleware\EnsureCrm::class)->prefix('erp/crm/calls')->controller(\App\Http\Controllers\ErpCallController::class)->group(function () {
    Route::get("/", "calls")->name("erp-calls");
    Route::post("lead/{id}", "log")->whereNumber('id')->name("erp-call-log");
    Route::post("lead/{id}/skip", "skip")->whereNumber('id')->name("erp-call-skip");
    Route::get("report", "report")->name("erp-call-report");
    Route::get("scripts", "scripts")->name("erp-call-scripts");
    Route::post("scripts", "scriptSave")->name("erp-call-script-store");
    Route::post("scripts/{id}", "scriptSave")->whereNumber('id')->name("erp-call-script-update");
    Route::post("scripts/{id}/delete", "scriptDelete")->whereNumber('id')->name("erp-call-script-delete");
    Route::post("auto-assign", "autoAssign")->name("erp-call-auto-assign");
});
// Students: own fees and receipts.
Route::get("my-fees", [\App\Http\Controllers\StudentFeeController::class, "index"])->name("my-fees")->middleware(\App\Http\Middleware\EnsurePortalActive::class);
Route::get("my-fees/receipt/{receiptId}", [\App\Http\Controllers\StudentFeeController::class, "receipt"])->whereNumber('receiptId')->name("my-fees-receipt")->middleware(\App\Http\Middleware\EnsurePortalActive::class);
// Study material, read-only: admin (all courses) and study centres (their students' courses).
Route::controller(\App\Http\Controllers\StudyMaterialController::class)->group(function () {
    Route::get("study-material", "index")->name("study-material");
    Route::get("study-material/{id}", "course")->whereNumber('id')->name("study-material-course");
    Route::get("study-material/{id}/lesson/{lessonId}", "course")->whereNumber(['id', 'lessonId'])->name("study-material-lesson");
    Route::get("study-material/{id}/lesson/{lessonId}/lecture/{kind}", "lecture")->whereNumber(['id', 'lessonId'])->whereIn('kind', ['audio', 'video', 'poster'])->name("study-material-lecture");
    Route::get("study-material/{id}/lesson/{lessonId}/notes.pdf", "notesPdf")->whereNumber(['id', 'lessonId'])->name("study-material-pdf")->middleware('throttle:30,1');
    // Regional-language copies: the admin reads one and decides whether students may.
    Route::post("study-material/{id}/lesson/{lessonId}/translation/{lang}", "translationPublish")->whereNumber(['id', 'lessonId'])->whereAlpha('lang')->name("study-material-translation-publish");
});
// LMS — students ("My Learning").
Route::middleware(\App\Http\Middleware\EnsurePortalActive::class)->controller(\App\Http\Controllers\LmsLearnController::class)->group(function () {
    Route::get("learn", "index")->name("learn");
    Route::get("learn/{id}", "course")->whereNumber('id')->name("learn-course");
    Route::get("learn/{id}/lesson/{lessonId}", "course")->whereNumber(['id', 'lessonId'])->name("learn-lesson");
    Route::post("learn/{id}/lesson/{lessonId}/complete", "complete")->whereNumber(['id', 'lessonId'])->name("learn-complete")->middleware('throttle:60,1');
    Route::get("learn/{id}/lesson/{lessonId}/pdf", "pdf")->whereNumber(['id', 'lessonId'])->name("learn-pdf");
    Route::get("learn/{id}/lesson/{lessonId}/lecture/{kind}", "lecture")->whereNumber(['id', 'lessonId'])->whereIn('kind', ['audio', 'video', 'poster'])->name("learn-lecture");
    Route::get("learn/{id}/lesson/{lessonId}/notes.pdf", "notesPdf")->whereNumber(['id', 'lessonId'])->name("learn-notes-pdf")->middleware('throttle:30,1');
    Route::post("learn/{id}/lesson/{lessonId}/quiz", "quiz")->whereNumber(['id', 'lessonId'])->name("learn-quiz")->middleware('throttle:30,1');
    Route::get("learn/{id}/certificate", "certificate")->whereNumber('id')->name("learn-certificate");
    Route::post("learn/{id}/lesson/{lessonId}/submit", "submit")->whereNumber(['id', 'lessonId'])->name("learn-submit")->middleware('throttle:10,1');
    Route::get("learn/{id}/lesson/{lessonId}/my-file", "myFile")->whereNumber(['id', 'lessonId'])->name("learn-my-file");
});
// LMS — authoring (admin, Academic Admin, Teacher).
Route::middleware(\App\Http\Middleware\EnsureClassStaff::class)->prefix('lms-manage')->controller(\App\Http\Controllers\LmsManageController::class)->group(function () {
    Route::get("/", "index")->name("lms-manage");
    Route::post("/", "store")->name("lms-store");
    Route::post("build-all", "storeAll")->name("lms-store-all");
    Route::get("{id}", "course")->whereNumber('id')->name("lms-course");
    Route::post("{id}", "update")->whereNumber('id')->name("lms-update");
    Route::post("{id}/modules", "addModule")->whereNumber('id')->name("lms-module-store");
    Route::post("{id}/modules/{moduleId}", "updateModule")->whereNumber(['id', 'moduleId'])->name("lms-module-update");
    Route::post("{id}/modules/{moduleId}/delete", "deleteModule")->whereNumber(['id', 'moduleId'])->name("lms-module-delete");
    Route::post("{id}/modules/{moduleId}/move", "moveModule")->whereNumber(['id', 'moduleId'])->name("lms-module-move");
    Route::post("{id}/modules/{moduleId}/lessons", "storeLesson")->whereNumber(['id', 'moduleId'])->name("lms-lesson-store");
    Route::post("{id}/lessons/{lessonId}", "updateLesson")->whereNumber(['id', 'lessonId'])->name("lms-lesson-update");
    Route::post("{id}/lessons/{lessonId}/delete", "deleteLesson")->whereNumber(['id', 'lessonId'])->name("lms-lesson-delete");
    Route::post("{id}/lessons/{lessonId}/move", "moveLesson")->whereNumber(['id', 'lessonId'])->name("lms-lesson-move");
    Route::get("{id}/lessons/{lessonId}/file", "file")->whereNumber(['id', 'lessonId'])->name("lms-lesson-file");
    Route::post("{id}/lessons/{lessonId}/questions", "addQuestion")->whereNumber(['id', 'lessonId'])->name("lms-question-store");
    Route::post("{id}/questions/{questionId}/delete", "deleteQuestion")->whereNumber(['id', 'questionId'])->name("lms-question-delete");
    Route::get("{id}/submissions", "submissions")->whereNumber('id')->name("lms-submissions");
    Route::post("{id}/submissions/{submissionId}", "grade")->whereNumber(['id', 'submissionId'])->name("lms-submission-grade");
    Route::get("{id}/submissions/{submissionId}/file", "submissionFile")->whereNumber(['id', 'submissionId'])->name("lms-submission-file");
});
// Online Exam: written-answer evaluation (admin, Exam Controller or Examiner).
Route::middleware(\App\Http\Middleware\EnsureExamEvaluator::class)->prefix('exam-evaluate')->controller(\App\Http\Controllers\ExamEvaluationController::class)->group(function () {
    Route::get("/", "index")->name("exam-eval");
    Route::get("{examId}", "exam")->whereNumber('examId')->name("exam-eval-exam");
    Route::get("{examId}/script/{attemptId}", "script")->whereNumber(['examId', 'attemptId'])->name("exam-eval-script");
    Route::post("{examId}/script/{attemptId}/mark", "mark")->whereNumber(['examId', 'attemptId'])->name("exam-eval-mark")->middleware('throttle:120,1');
    Route::post("{examId}/script/{attemptId}/review", "review")->whereNumber(['examId', 'attemptId'])->name("exam-eval-review");
    // Re-evaluation (second examiner, blind; a different manager approves).
    Route::get("reevaluation", [\App\Http\Controllers\ExamReevalController::class, "index"])->name("exam-reeval");
    Route::get("reevaluation/{id}", [\App\Http\Controllers\ExamReevalController::class, "show"])->whereNumber('id')->name("exam-reeval-show");
    Route::post("reevaluation/{id}/decide", [\App\Http\Controllers\ExamReevalController::class, "decide"])->whereNumber('id')->name("exam-reeval-decide");
    Route::post("reevaluation/{id}/mark", [\App\Http\Controllers\ExamReevalController::class, "mark"])->whereNumber('id')->name("exam-reeval-mark")->middleware('throttle:60,1');
    Route::post("reevaluation/{id}/review", [\App\Http\Controllers\ExamReevalController::class, "review"])->whereNumber('id')->name("exam-reeval-review");
});
// Online Exam: live invigilation (admin, Exam Controller or Invigilator). Evidence for review only.
Route::middleware(\App\Http\Middleware\EnsureInvigilator::class)->prefix('exam-invigilate')->controller(\App\Http\Controllers\InvigilationController::class)->group(function () {
    Route::get("/", "index")->name("invigilate");
    Route::get("{examId}", "exam")->whereNumber('examId')->name("invigilate-exam");
    Route::get("{examId}/live", "live")->whereNumber('examId')->name("invigilate-live")->middleware('throttle:30,1');
    Route::get("{examId}/attempt/{attemptId}", "attempt")->whereNumber(['examId', 'attemptId'])->name("invigilate-attempt");
    Route::get("{examId}/photo/{snapId}", "photo")->whereNumber(['examId', 'snapId'])->name("invigilate-photo");
    Route::post("{examId}/attempt/{attemptId}/warn", "warn")->whereNumber(['examId', 'attemptId'])->name("invigilate-warn")->middleware('throttle:20,1');
    Route::post("{examId}/attempt/{attemptId}/note", "note")->whereNumber(['examId', 'attemptId'])->name("invigilate-note");
    Route::post("{examId}/attempt/{attemptId}/review", "review")->whereNumber(['examId', 'attemptId'])->name("invigilate-review");
});
// Online Exam: question bank and exam builder (admin or Exam Controller).
Route::middleware(\App\Http\Middleware\EnsureExamManager::class)->prefix('exam-manage')->group(function () {
    Route::controller(\App\Http\Controllers\ExamQuestionController::class)->group(function () {
        Route::get("questions", "index")->name("exam-questions");
        Route::get("questions/new", "create")->name("exam-questions-create");
        Route::post("questions", "store")->name("exam-questions-store");
        Route::get("questions/{id}/edit", "edit")->whereNumber('id')->name("exam-questions-edit");
        Route::post("questions/{id}", "update")->whereNumber('id')->name("exam-questions-update");
        Route::post("questions/{id}/review", "review")->whereNumber('id')->name("exam-questions-review");
        Route::post("questions/{id}/revise", "revise")->whereNumber('id')->name("exam-questions-revise");
        Route::post("questions/{id}/retire", "retire")->whereNumber('id')->name("exam-questions-retire");
    });
    Route::controller(\App\Http\Controllers\ExamBuilderController::class)->group(function () {
        Route::get("exams", "index")->name("exam-exams");
        Route::get("exams/new", "create")->name("exam-exams-create");
        Route::post("exams", "store")->name("exam-exams-store");
        Route::get("exams/{id}", "show")->whereNumber('id')->name("exam-exams-show");
        Route::get("exams/{id}/edit", "edit")->whereNumber('id')->name("exam-exams-edit");
        Route::post("exams/{id}", "update")->whereNumber('id')->name("exam-exams-update");
        Route::post("exams/{id}/rules", "addRule")->whereNumber('id')->name("exam-exams-rule-add");
        Route::post("exams/{id}/rules/{ruleId}/remove", "removeRule")->whereNumber(['id', 'ruleId'])->name("exam-exams-rule-remove");
        Route::post("exams/{id}/allocations", "addAllocation")->whereNumber('id')->name("exam-exams-alloc-add");
        Route::post("exams/{id}/allocations/{allocationId}/cancel", "cancelAllocation")->whereNumber(['id', 'allocationId'])->name("exam-exams-alloc-cancel");
        Route::post("exams/{id}/publish", "publish")->whereNumber('id')->name("exam-exams-publish");
        Route::post("exams/{id}/cancel", "cancel")->whereNumber('id')->name("exam-exams-cancel");
        Route::post("exams/{id}/examiners", "assignExaminer")->whereNumber('id')->name("exam-exams-examiner-add");
        Route::post("exams/{id}/examiners/{rowId}/remove", "removeExaminer")->whereNumber(['id', 'rowId'])->name("exam-exams-examiner-remove");
        Route::post("exams/{id}/release", "release")->whereNumber('id')->name("exam-exams-release");
        Route::get("exams/{id}/results.csv", "exportCsv")->whereNumber('id')->name("exam-exams-export");
        Route::post("exams/{id}/mail/retry", "mailRetry")->whereNumber('id')->name("exam-exams-mail-retry");
        Route::post("exams/{id}/mail/send", "mailSend")->whereNumber('id')->name("exam-exams-mail-send")->middleware('throttle:6,1');
    });
});
// Second login step (emailed code) for the admin and institute panels.
Route::controller(\App\Http\Controllers\TwoFactorController::class)->group(function () {
    Route::get("login-verify", "show")->name("two-factor");
    Route::post("login-verify", "verify")->name("two-factor.verify")->middleware('throttle:login');
    Route::post("login-verify/resend", "resend")->name("two-factor.resend")->middleware('throttle:login');
});
Route::controller(AboutUsController::class)->group(function () {
    Route::get("who-we-are", "WhoWeAre")->name("who-we-are");
    // Footer Quick Links content pages — every footer link opens one of
    // these fixed-design pages (hero + client-side TOC + print) whose body
    // is the admin-editable Description (HTML) from AboutUsContent.
    Route::get("digital-library", "DigitalLibrary")->name("digital-library");
    Route::get("students-welfare", "StudentsWelfare")->name("students-welfare");
    Route::get("privacy-policy", "PrivacyPolicy")->name("privacy-policy");
    Route::get("disclaimer", "Disclaimer")->name("disclaimer");
    Route::get("certification-verification", "CertificationVerification")->name("certification-verification");
    Route::get("code-of-conduct", "CodeOfConduct")->name("code-of-conduct");
    Route::get("policies-guidelines", "PoliciesGuidelines")->name("policies-guidelines");
    Route::get("terms-conditions", "TermsConditions")->name("terms-conditions");
    Route::get("faqs-support", "FaqsSupport")->name("faqs-support");
    Route::get("refund-cancellation-policy", "RefundCancellationPolicy")->name("refund-cancellation-policy");
    // Footer Activities content pages — same fixed-design shell and
    // admin-editable Description as the Quick Links above, as a parallel
    // 'activity-' group (see AboutUsContent::activityPages()).
    Route::get("workshops-training", "WorkshopsTraining")->name("workshops-training");
    Route::get("seminars-webinars", "SeminarsWebinars")->name("seminars-webinars");
    Route::get("industry-collaborations", "IndustryCollaborations")->name("industry-collaborations");
    Route::get("research-innovation", "ResearchInnovation")->name("research-innovation");
    Route::get("community-outreach-programs", "CommunityOutreachPrograms")->name("community-outreach-programs");
    Route::get("social-welfare-activities", "SocialWelfareActivities")->name("social-welfare-activities");
    Route::get("skill-development-camps", "SkillDevelopmentCamps")->name("skill-development-camps");
    Route::get("cultural-sports-activities", "CulturalSportsActivities")->name("cultural-sports-activities");
    Route::get("awareness-programs", "AwarenessPrograms")->name("awareness-programs");
    Route::get("annual-events-celebrations", "AnnualEventsCelebrations")->name("annual-events-celebrations");
    // Navbar Academics dropdown content pages — same fixed-design shell and
    // admin-editable Description as the footer pages above, as a parallel
    // 'navbar-' group (see AboutUsContent::navbarPages()).
    // NOTE: navbar "Research & Innovation" uses /researchinnovation because
    // /research-innovation is already taken by the footer Activities page.
    Route::get("admission-process", "AdmissionProcess")->name("admission-process");
    Route::get("internationalization-strategy", "InternationalizationStrategy")->name("internationalization-strategy");
    Route::get("faculty-mentors", "FacultyMentors")->name("faculty-mentors");
    Route::get("global-connect", "GlobalConnect")->name("global-connect");
    Route::get("internships-practical-training", "InternshipsPracticalTraining")->name("internships-practical-training");
    Route::get("researchinnovation", "NavbarResearchInnovation")->name("researchinnovation");
    Route::get("student-resources", "StudentResources")->name("student-resources");
    Route::get("certifications-examinations", "CertificationsExaminations")->name("certifications-examinations");
    Route::get("alumni-network", "AlumniNetwork")->name("alumni-network");
    // Navbar Student Support dropdown content pages — same fixed-design shell
    // and admin-editable Description as the navbar Academics pages above, as a
    // parallel 'support-' group (see AboutUsContent::supportPages()). Prefixed
    // with /student-support so the slugs never collide with another group.
    Route::get("student-support/academic-guidance-career-advisor", "StudentSupportAcademicGuidance")->name("student-support-academic-guidance-career-advisor");
    Route::get("student-support/earn-while-you-learn", "StudentSupportEarnWhileYouLearn")->name("student-support-earn-while-you-learn");
    Route::get("student-support/internships-placements", "StudentSupportInternshipsPlacements")->name("student-support-internships-placements");
    Route::get("student-support/scholarships-financial-aid", "StudentSupportScholarshipsFinancialAid")->name("student-support-scholarships-financial-aid");
    Route::get("student-support/anti-ragging-policy", "StudentSupportAntiRaggingPolicy")->name("student-support-anti-ragging-policy");
    Route::get("student-support/health-wellbeing-services", "StudentSupportHealthWellbeingServices")->name("student-support-health-wellbeing-services");
    Route::get("student-support/grievances", "StudentSupportGrievances")->name("student-support-grievances");
    Route::get("student-support/faqs-help-center", "StudentSupportFaqsHelpCenter")->name("student-support-faqs-help-center");
    // Navbar Placement dropdown content pages — same fixed-design shell and
    // admin-editable Description as the navbar Student Support pages above, as
    // a parallel 'placement-' group (see AboutUsContent::placementPages()).
    // Description-only (no image upload). Prefixed with /placement so the
    // slugs never collide with another group.
    Route::get("placement/career-opportunities", "PlacementCareerOpportunities")->name("placement-career-opportunities");
    Route::get("placement/placement-process", "PlacementPlacementProcess")->name("placement-placement-process");
    Route::get("placement/capacity-development-skill-enhancement", "PlacementCapacityDevelopmentSkillEnhancement")->name("placement-capacity-development-skill-enhancement");
    Route::get("placement/hiring-partners-hospitals", "PlacementHiringPartnersHospitals")->name("placement-hiring-partners-hospitals");
    Route::get("placement/industries-institute-partnership-cell", "PlacementIndustriesInstitutePartnershipCell")->name("placement-industries-institute-partnership-cell");
    Route::get("placement/placement-statistics", "PlacementPlacementStatistics")->name("placement-placement-statistics");
    Route::get("placement/internship-programs", "PlacementInternshipPrograms")->name("placement-internship-programs");
    Route::get("placement/entrepreneurship-development-cell", "PlacementEntrepreneurshipDevelopmentCell")->name("placement-entrepreneurship-development-cell");
    Route::get("placement/success-stories", "PlacementSuccessStories")->name("placement-success-stories");
    Route::get("placement/industry-connect-networking", "PlacementIndustryConnectNetworking")->name("placement-industry-connect-networking");
    Route::get("placement/international-job-opportunities", "PlacementInternationalJobOpportunities")->name("placement-international-job-opportunities");
    // Navbar Media dropdown content pages — same fixed-design shell (with the
    // activity image gallery) and admin-editable Description as the footer
    // Activities pages, as a parallel 'media-' group (see
    // AboutUsContent::mediaPages()). Prefixed with /media so the slugs never
    // collide with another group.
    Route::get("media/latest-news-announcements", "MediaLatestNewsAnnouncements")->name("media-latest-news-announcements");
    Route::get("media/video-gallery", "MediaVideoGallery")->name("media-video-gallery");
    Route::get("media/photo-gallery", "MediaPhotoGallery")->name("media-photo-gallery");
    Route::get("media/press-media-coverage", "MediaPressMediaCoverage")->name("media-press-media-coverage");
    Route::get("media/live-events-webinars", "MediaLiveEventsWebinars")->name("media-live-events-webinars");
    Route::get("media/public-notices-circulars", "MediaPublicNoticesCirculars")->name("media-public-notices-circulars");
    Route::get("media/publications-research-papers", "MediaPublicationsResearchPapers")->name("media-publications-research-papers");
    Route::get("media/social-media-highlights", "MediaSocialMediaHighlights")->name("media-social-media-highlights");
    Route::get("media/infographics-reports", "MediaInfographicsReports")->name("media-infographics-reports");
    Route::get("media/student-alumni-spotlight", "MediaStudentAlumniSpotlight")->name("media-student-alumni-spotlight");
    // Navbar Institute Zone dropdown content pages — same fixed-design shell
    // and admin-editable Description as the navbar Student Support / Media
    // pages above, as a parallel 'institute-zone-' group (see
    // AboutUsContent::instituteZonePages()). Prefixed with /institute-zone so
    // the slugs never collide with another group.
    Route::get("institute-zone/online-affiliation", "InstituteZoneOnlineAffiliation")->name("institute-zone-online-affiliation");
    Route::post("institute-zone/online-affiliation", [\App\Http\Controllers\AffiliationController::class, "Store"])->name("save-affiliation-application")->middleware("throttle:10,1");
    // PDF acknowledgement of one submitted application (signed link, 7 days).
    Route::get("institute-zone/online-affiliation/acknowledgement/{application}", [\App\Http\Controllers\AffiliationController::class, "Acknowledgement"])->name("affiliation-acknowledgement")->middleware("signed");
    Route::get("institute-zone/accreditations-recognitions", "InstituteZoneAccreditationsRecognitions")->name("institute-zone-accreditations-recognitions");
    Route::get("institute-zone/affiliation-process", "InstituteZoneAffiliationProcess")->name("institute-zone-affiliation-process");
    Route::get("institute-zone/campus-facilities", "InstituteZoneCampusFacilities")->name("institute-zone-campus-facilities");
    Route::get("institute-zone/research-development", "InstituteZoneResearchDevelopment")->name("institute-zone-research-development");
    Route::get("institute-zone/governance-policies", "InstituteZoneGovernancePolicies")->name("institute-zone-governance-policies");
    Route::get("institute-zone/industry-collaborations", "InstituteZoneIndustryCollaborations")->name("institute-zone-industry-collaborations");
    Route::get("institute-zone/innovation-incubation-center", "InstituteZoneInnovationIncubationCenter")->name("institute-zone-innovation-incubation-center");
    Route::get("institute-zone/events-conferences", "InstituteZoneEventsConferences")->name("institute-zone-events-conferences");
    Route::get("our-vision-mission", "OurVissionMission");
    Route::get("director-message", "DirecterMessage");
    Route::get("why-choose-us", "WhyChooseUs");
    Route::get("accreditations-affiliations", "AccreditationsAffiliations");
    Route::get("students-success-story", "StudentSuccessStory");
    Route::get("our-facilites", "OurFacilites");
    Route::get("quality-policy", "QualityPolicy");
    Route::get("social-responsibility", "SocialResponsibility");
    Route::get("carrier-opportunites", "CarrierOpportunites");
});
Route::get("blogs", [HomeController::class, "BlogsListing"])->name("blogs-listing");
Route::get("blog/{id}", [HomeController::class, "BlogDetail"])->name("blog-detail");
Route::get("courses", [HomeController::class, "AllCourses"])->name("all-courses");
Route::get("course/{id}", [HomeController::class, "CourseDetail"])->name("course-detail");
Route::get("programme/{id}/{slug?}", [HomeController::class, "ProgrammeDetail"])->whereNumber("id")->name("programme-detail");
// Study notes: public outline only (the notes, PDF and AI lectures open after admission).
Route::get("study-notes", [\App\Http\Controllers\StudyNotesController::class, "index"])->name("study-notes");
Route::get("study-notes/{slug}", [\App\Http\Controllers\StudyNotesController::class, "show"])->where('slug', '[a-z0-9-]+')->name("study-notes.show");
Route::get("department-courses/{department}", [HomeController::class, "DepartmentCourses"])->name("department-courses");
Route::get("partners", [HomeController::class, "AllPartners"])->name("all-partners");
// Public centre locator (navbar: Institute Zone -> affiliated institutes).
Route::get("affiliated-institutes", [HomeController::class, "AffiliatedInstitutes"])->name("affiliated-institutes");
// Public result check (navbar: Student Support -> check your result). The POST
// is throttled because enrollment number + date of birth is the only gate.
Route::get("result", [\App\Http\Controllers\PublicResultController::class, "index"])->name("public-result");
Route::post("result", [\App\Http\Controllers\PublicResultController::class, "check"])->middleware("throttle:10,1")->name("public-result-check");
Route::get("videos", [HomeController::class, "videos"])->name("youtube-videos");
Route::get("contact-us", [HomeController::class, "ContactUs"])->name("contact-us");

// Downloads library. The file is served by the controller, not by its storage URL,
// so a withdrawn file stops being reachable and each download is counted.
Route::get("downloads", [\App\Http\Controllers\DownloadsController::class, "index"])->name("downloads");
Route::get("downloads/{id}/file", [\App\Http\Controllers\DownloadsController::class, "file"])
    ->whereNumber("id")->middleware("throttle:60,1")->name("download-file");

// How to pay: the Council's own channels and bank details, in one public place.
Route::get("pay-online", [\App\Http\Controllers\PaymentInfoController::class, "index"])->name("pay-online");

// Reporting a fake centre, a fake document or money the Council never asked for.
Route::get("report-fraud", [\App\Http\Controllers\FraudReportController::class, "form"])->name("report-fraud");
Route::post("report-fraud", [\App\Http\Controllers\FraudReportController::class, "store"])
    ->middleware("throttle:5,10")->name("report-fraud-store");
Route::post("contact-message", [HomeController::class, "StoreContactMessage"])->name("save-contact-message")->middleware("throttle:10,1");
Route::get("careers", [HomeController::class, "Careers"])->name("careers");
Route::post("career-application", [HomeController::class, "StoreCareerApplication"])->name("save-career-application")->middleware("throttle:10,1");
Route::get("employer-registration", [HomeController::class, "EmployerRegistration"])->name("employer-registration");
Route::post("employer-registration", [HomeController::class, "StoreEmployerRegistration"])->name("save-employer-registration")->middleware("throttle:10,1");
Route::get("employer-registration/status", [HomeController::class, "EmployerRegistrationStatus"])->name("employer-registration-status")->middleware("throttle:20,1");
// Membership pages (navbar → Membership)
Route::get("membership", [HomeController::class, "Membership"])->name("membership");

// Site assistant. Public and unauthenticated: it only ever reads the Council's
// own published records, never a student's. Throttled because it writes a row
// per question.
Route::post("assistant", [\App\Http\Controllers\AssistantController::class, "ask"])
    ->middleware("throttle:20,1")->name("assistant-ask");
Route::get("admin/assistant-questions", [\App\Http\Controllers\AssistantController::class, "log"])
    ->middleware("auth:admin")->name("admin-assistant-questions");
Route::get("become-a-member", [HomeController::class, "BecomeAMember"])->name("become-a-member");
Route::get("membership-benefits", [HomeController::class, "MembershipBenefits"])->name("membership-benefits");
Route::get("member-engagement", [HomeController::class, "MemberEngagement"])->name("member-engagement");
Route::post("membership-application", [HomeController::class, "StoreMembershipApplication"])->name("save-membership-application")->middleware("throttle:10,1");
Route::get("membership-application/status", [HomeController::class, "MembershipStatus"])->name("membership-application-status")->middleware("throttle:20,1");
// Membership fees, set by the office. Lives inside the admin Membership menu.
Route::middleware("auth:admin")->controller(\App\Http\Controllers\MembershipSettingsController::class)->group(function () {
    Route::get("admin/membership/settings", "show")->name("membership-settings");
    Route::post("admin/membership/settings", "save")->name("membership-settings-save");
});
// Membership and award certificates. The applicant reaches their own copy through
// the signed link the status check hands out: membership login does not exist yet,
// and a plain /membership/certificate/{id} would otherwise be guessable.
Route::get("membership/verify", [\App\Http\Controllers\MembershipCertificateController::class, "verify"])->middleware("throttle:30,1")->name("membership-verify");
Route::get("membership/certificate/{id}", [\App\Http\Controllers\MembershipCertificateController::class, "mine"])->whereNumber("id")->middleware("signed")->name("membership-certificate-mine");
Route::get("admin/membership/{id}/certificate", [\App\Http\Controllers\MembershipCertificateController::class, "admin"])->whereNumber("id")->middleware("auth:admin")->name("membership-certificate");
Route::post("member-engagement", [HomeController::class, "StoreMemberEngagement"])->name("save-member-engagement")->middleware("throttle:10,1");
// Membership sub-pages: recognition, nomination, honorary awards, community, consultant
Route::get("awards-recognition", [HomeController::class, "AwardsRecognition"])->name("awards-recognition");
Route::get("donate", [HomeController::class, "Donate"])->name("donate");
Route::get("exam-form", [HomeController::class,"ExamForm"])->name("exam-form");
// Submitted examination forms (the page above posts here) and the lookup its
// "Check Status" box uses. Both are public: the reference plus the last ten
// digits of the mobile number are needed to read a submission back.
Route::post("exam-form", [\App\Http\Controllers\ExamFormController::class, "Store"])->name("save-exam-form")->middleware("throttle:10,1");
Route::get("exam-form/status", [\App\Http\Controllers\ExamFormController::class, "Status"])->name("exam-form-status")->middleware("throttle:20,1");
Route::get("exam-form/print", [\App\Http\Controllers\ExamFormController::class, "Print"])->name("exam-form-print")->middleware("throttle:20,1");
Route::get("award-nomination", [HomeController::class, "AwardNomination"])->name("award-nomination");
Route::get("honorary-awards", [HomeController::class, "HonoraryAwards"])->name("honorary-awards");
Route::get("social-community-engagement", [HomeController::class, "SocialCommunityEngagement"])->name("social-community-engagement");
Route::get("join-as-consultant", [HomeController::class, "Consultant"])->name("consultant");
Route::get("become-a-volunteer", [HomeController::class, "BecomeAVolunteer"])->name("become-a-volunteer");
Route::post("membership-form/{type}", [HomeController::class, "StoreMembershipForm"])->name("save-membership-form")->middleware("throttle:10,1");
// Public passout document routes
Route::controller(AdminController::class)->group(function () {
    Route::get(
        "consolidated-marksheet/{enrollmentno}",
        "ConsolidatedMarksheet",
    )->name("consolidated-marksheet");
    Route::get(
        "passout-migration/{enrollmentno}",
        "PassoutMigrationCard",
    )->name("passout-migration");
    Route::get(
        "passout-transcript/{enrollmentno}",
        "PassoutTranscriptCard",
    )->name("passout-transcript");
    Route::get(
        "passout-certificate/{enrollmentno}",
        "PassoutCertificate",
    )->name("passout-certificate");
    Route::post("course-fetch", "CourseFetch")->name("course-fetch");
    Route::get("batch-months", "PublicBatchMonths")->name("public-batch-months");
});
// A fresh CSRF token for a public form that has been open a long time, so the
// submit does not fail with "Page Expired". Returns nothing but the token.
Route::get("csrf-token", fn () => response()->json(["token" => csrf_token()]))
    ->name("csrf-token")
    ->middleware("throttle:30,1");

Route::controller(StudentSupportController::class)->group(function () {
    Route::get("studentmarksheet", "StudentMarkSheet");
    Route::get("studentcertificate", "StudentCertificate");
    Route::get("student-portal", [\App\Http\Controllers\StudentPortalController::class, 'index'])->name("student-portal")->middleware(\App\Http\Middleware\EnsurePortalActive::class);
    Route::get("student-portal/overview", [\App\Http\Controllers\StudentPortalController::class, 'overview'])->name('student-portal-overview')->middleware(\App\Http\Middleware\EnsurePortalActive::class);
    Route::post("student-portal/profile/update", [\App\Http\Controllers\StudentPortalController::class, 'updateProfile'])->name('student-portal.profile.update')->middleware(\App\Http\Middleware\EnsurePortalActive::class);
    Route::get("student-portal/id-card", [\App\Http\Controllers\StudentPortalController::class, 'idCard'])->name('student-portal.id-card')->middleware(\App\Http\Middleware\EnsurePortalActive::class);
    Route::post("student-logout", "StudentLogout")->name("student-logout");
    Route::get("verify-enrollment", "VerifyEnrollment")->name("verify-enrollment");
    Route::post("verify-enrollment-check", "VerifyEnrollmentCheck")->name("verify-enrollment-check");
    Route::get("online-admission", "Onlineapply")->name("online-application");
    Route::get(
        "online-admission/academic-details",
    "OnlineapplyAcademicdetails",
        )->name("online-application-academic-details");
    Route::get(
        "online-admission/status-check",
    "Onlineapplicationstatuscheck",
        )->name("online-application-status-check");
    Route::post(
        "online-admission/admission-status-check",
    "AdmissionStatusCheck",
        )->name("status-check-admission");
    // Back into an application that stopped at step 1, straight after a
    // successful status check (which already matched number + date of birth).
    Route::get("online-admission/continue", "ResumeApplication")->name("online-application-resume");
    Route::post("online-application", "onlineApplication")->name(
        "online-application-data",
    );
    Route::post(
        "online-application/academic-details-upload",
    "onlineApplicationAcademicdetails",
        )->name("upload-academic-details");
    Route::get(
        "download-admission-pdf/{applicationNo}",
    "downloadAdmissionPDF",
        )->name("download-admission-pdf");
    // Online Payment
    Route::get('online-payment', 'OnlinePaymentPage')->name('online-payment-page');
    Route::post('online-payment/submit', 'SubmitOnlinePayment')->name('submit-online-payment');
});
// Enrollment Verification (public)
Route::controller(EnrollmentVerificationController::class)->group(function () {
    Route::get("enrollment-verification", "index")->name("enrollment-verification");
    Route::post("enrollment-verification", "store")->name("enrollment-verification-submit");
    Route::get("enrollment-verification/status", "statusPage")->name("enrollment-verification-status");
    Route::post("enrollment-verification/status-check", "statusCheck")->name("enrollment-verification-status-check");
    Route::get("enrollment-verification/student-name", "studentName")->name("enrollment-verification-student-name");
});
// Pledge (public)
Route::controller(PledgeController::class)->group(function () {
    Route::get("pledge", "index")->name("pledge");
    Route::post("pledge", "store")->name("pledge-submit");
    Route::get("pledge/download", "downloadPage")->name("pledge-download-page");
    Route::post("pledge/status-check", "statusCheck")->name("pledge-status-check");
    Route::get("pledge/certificate/{mobileNo}", "downloadCertificate")->name("pledge-certificate-download");
});
Route::middleware("auth:center")->group(function () {
    Route::controller(InstituteController::class)->group(function () {
    // ─── Dashboard (always accessible) ───
    Route::get("institute-dashboard", "index")->middleware(\App\Http\Middleware\CompactHtml::class)->name("center-dashboard");
    Route::get("institute/dashboard/amount-due", "GetAmountDue")->name("institute-dashboard-amount-due");
    // ─── Wallet (always accessible when expired) ───
    Route::get("institute/wallet", "WalletDashboard")->name("institute-wallet-dashboard");
    Route::post("institute/wallet/request", "SubmitCreditRequest")->name("institute-wallet-request");
    Route::get("institute/wallet/balance", "FetchWalletBalance")->name("institute-wallet-balance");
    // ─── Renewal (always accessible when expired) ───
    Route::get("institute/renewal/info", "GetRenewalInfo")->name("institute-renewal-info");
    Route::post("institute/renewal/request", "RequestRenewal")->name("institute-renewal-request");
    Route::get("institute/renewal/history", "GetRenewalHistory")->name("institute-renewal-history");
    // ─── All other routes — blocked when expired ───
    Route::middleware("check.institute.expiry")->group(function () {
    Route::get("institute/my-students", "FetchMyStudents")->name("institute-my-students");
    Route::get("institute/portal-status", [\App\Http\Controllers\InstitutePortalStatusController::class, "index"])->name("institute-portal-status");
    Route::get("institute/fetch-academic-details/{enrollmentNo}", "InstituteFetchAcademicDetails")->name("institute-fetch-academic-details");
    Route::get("institute/student-details/{id}", "GetStudentDetails")->name("institute-student-details");
    Route::get("institute/edit-student/{enrollment}", "EditInstituteStudent")->name("institute-edit-student");
    Route::post("institute/update-student", "UpdateInstituteStudent")->name("institute-update-student");
    Route::post("institute/update-student-academic-details", "UpdateStudentAcademicDetails")->name("institute-update-student-academic-details");
    Route::post(
        "institute-add-student-personal-details",
    "AddInstituteStudentPersonalDetails",
        )->name("add-institute-student-personal-details");
    Route::post("course-fetch-for-institute", "CourseFetchInstitute")->name(
        "course-fetch-institute",
    );
    Route::get(
        "edit-marksheet-institute/{enrollmentno}",
    "EditMarksheetInstitute",
        )->name("marksheet-edit-institute");
    Route::get(
        "marksheet-institute/{enrollmentno}",
    "Institutemarksheet",
        )->name("marksheet-show-institute");
    Route::get(
        "marksheet-institute/{enrollmentno}/2",
    "Institutemarksheetsecond",
        )->name("marksheet-show-second-Institute");
    Route::get(
        "marksheet-institute/{enrollmentno}/3",
    "Institutemarksheetthird",
        )->name("marksheet-show-third-Institute");
    Route::get(
        "marksheet-institute/{enrollmentno}/4",
    "Institutemarksheetfourth",
        )->name("marksheet-show-fourth-Institute");
    Route::post(
        "instituteentry-marksheet-data",
    "InstituteMarksheetEntry",
        )->name("marksheet-submit-institute");
    Route::post(
        "institute/marksheet/semester/save",
    "SaveSemesterMarks",
        )->name("institute-marksheet-semester-save");
    Route::post(
        "institute/marksheet/semester/submit",
    "SubmitSemesterForApproval",
        )->name("institute-marksheet-semester-submit");
    Route::get(
        "institute/marksheet/semester-status/{enrollmentno}",
    "GetSemesterStatuses",
        )->name("institute-marksheet-semester-status");
    Route::get(
        "marksheet-institute/{enrollmentno}/semester/{syllabus_year}",
    "ViewSemesterMarksheet",
        )->name("marksheet-show-institute-semester");
    Route::get(
        "old-marksheet-institute/{enrollmentno}/semester/{syllabus_year}",
    "ViewOldSemesterMarksheet",
        )->name("old-marksheet-show-institute-semester");
    Route::post(
        "institute-old-student-admission",
    "InstituteOldStudentAdmission",
        )->name("institute-old-student-admission");
    Route::get(
        "institute/batch-months",
    "FetchNewBatchMonthsForInstitute",
        )->name("institute-batch-months-fetch");
    Route::get(
        "institute/old-courses",
    "FetchOldCoursesForInstitute",
        )->name("institute-old-courses-fetch");
    Route::get(
        "institute/old-batch-months",
    "FetchOldBatchMonthsForInstitute",
        )->name("institute-old-batch-months-fetch");
    Route::get(
        "institute/resolve-old-fee",
    "ResolveOldFee",
        )->name("institute-resolve-old-fee");
    Route::get(
        "institute/old-student-applications",
    "FetchMyOldStudentApplications",
        )->name("institute-old-student-applications");
    Route::get(
        "institute/clg-certificates",
    "FetchInstituteClgCertificates",
        )->name("institute-clg-certificates");
    Route::get(
        "institute/old-student-filter-courses",
    "FetchMyOldFilterCourses",
        )->name("institute-old-student-filter-courses");
    Route::get(
        "institute/old-student-filter-sessions",
    "FetchMyOldFilterSessions",
        )->name("institute-old-student-filter-sessions");
    Route::get(
        "institute/old-student-details/{id}",
    "GetOldStudentDetails",
        )->name("institute-old-student-details");
    Route::post(
        "institute/update-old-student",
    "UpdateOldStudentApplication",
        )->name("institute-update-old-student");
    Route::post(
        "institute/student-22-26-admission",
    "Institute226StudentAdmission",
        )->name("institute-226-student-admission");
    Route::get(
        "institute/student-22-26-applications",
    "FetchMy226StudentApplications",
        )->name("institute-226-student-applications");
    Route::get(
        "institute/226-courses",
    "Fetch226CoursesForInstitute",
        )->name("institute-226-courses-fetch");
    Route::get(
        "institute/226-batch-months",
    "Fetch226BatchMonthsForInstitute",
        )->name("institute-226-batch-months-fetch");
    Route::get(
        "institute/resolve-226-fee",
    "Resolve226Fee",
        )->name("institute-resolve-226-fee");
    Route::get(
        "institute/student-22-26-details/{id}",
    "Get226StudentDetails",
        )->name("institute-226-student-details");
    Route::post(
        "institute/update-226-student",
    "Update226StudentApplication",
        )->name("institute-update-226-student");
    Route::get(
        "edit-institute-old-marksheet/{enrollmentno}",
    "EditInstituteOldMarksheet",
        )->name("institute-old-marksheet-edit");
    Route::post(
        "institute-entry-old-marksheet-data",
    "OldMarksheetEntryInstitute",
        )->name("institute-old-marksheet-submit");
    Route::post(
        "institute/old-marksheet/semester/save",
    "SaveOldSemesterMarks",
        )->name("institute-old-marksheet-semester-save");
    Route::post(
        "institute/old-marksheet/semester/submit",
    "SubmitOldSemesterForApproval",
        )->name("institute-old-marksheet-semester-submit");
    Route::get(
        "institute/old-marksheet/semester-status/{enrollmentno}",
    "GetOldSemesterStatuses",
        )->name("institute-old-marksheet-semester-status");
    Route::get(
        "226-marksheet-institute/{enrollmentno}/semester/{syllabus_year}",
    "View226SemesterMarksheet",
        )->name("226-marksheet-show-institute-semester");
    Route::get(
        "edit-institute-226-marksheet/{enrollmentno}",
    "EditInstitute226Marksheet",
        )->name("institute-226-marksheet-edit");
    Route::post(
        "institute/226-marksheet/semester/save",
    "Save226SemesterMarks",
        )->name("institute-226-marksheet-semester-save");
    Route::post(
        "institute/226-marksheet/semester/submit",
    "Submit226SemesterForApproval",
        )->name("institute-226-marksheet-semester-submit");
    Route::get(
        "institute/226-marksheet/semester-status/{enrollmentno}",
    "Get226SemesterStatuses",
        )->name("institute-226-marksheet-semester-status");
    Route::get(
        "institute/old-marks-entry/list",
    "FetchInstituteOldMarksEntryList",
        )->name("institute-old-marks-entry-list");
    Route::get(
        "institute/226-marks-entry/list",
    "FetchInstitute226MarksEntryList",
        )->name("institute-226-marks-entry-list");
    Route::get(
        "institute/old-result/list",
    "FetchInstituteOldResultList",
        )->name("institute-old-result-list");
    Route::get(
        "institute/226-result/list",
    "FetchInstitute226ResultList",
        )->name("institute-226-result-list");
    Route::get(
        "institute/new-marks-entry/list",
    "FetchInstituteNewMarksEntryList",
        )->name("institute-new-marks-entry-list");
    Route::get(
        "institute/new-result/list",
    "FetchInstituteNewResultList",
        )->name("institute-new-result-list");
    Route::get(
        "institute/new-marksheet-review/list",
    "FetchInstituteNewMarksheetReviewList",
        )->name("institute-new-marksheet-review-list");
    Route::get(
        "institute/old-marksheet-review/list",
    "FetchInstituteOldMarksheetReviewList",
        )->name("institute-old-marksheet-review-list");
    // Old Student Transcript (institute side)
    Route::post("institute/old-transcript/request", "InstituteRequestTranscript")->name("institute-old-transcript-request");
    Route::get("institute/old-transcripts", "InstituteTranscriptLists")->name("institute-old-transcripts");
    Route::get("institute/old-transcript/subjects/{transcriptId}", "FetchInstituteTranscriptSubjects")->name("institute-old-transcript-subjects");
    Route::post("institute/old-transcript/hours", "SaveInstituteTranscriptHours")->name("institute-old-transcript-hours");
    Route::post("institute/old-transcript/submit", "SubmitTranscriptForApproval")->name("institute-old-transcript-submit");
    Route::get("institute/old-transcript/view/{transcriptId}", "InstituteViewTranscript")->name("institute-old-transcript-view");
    Route::post("institute/226-transcript/request", "Institute226RequestTranscript")->name("institute-226-transcript-request");
    Route::get("institute/226-transcripts", "Institute226TranscriptLists")->name("institute-226-transcripts");
    Route::get("institute/226-transcript/subjects/{transcriptId}", "FetchInstitute226TranscriptSubjects")->name("institute-226-transcript-subjects");
    Route::post("institute/226-transcript/hours", "SaveInstitute226TranscriptHours")->name("institute-226-transcript-hours");
    Route::post("institute/226-transcript/submit", "Submit226TranscriptForApproval")->name("institute-226-transcript-submit");
    Route::get("institute/226-transcript/view/{transcriptId}", "Institute226ViewTranscript")->name("institute-226-transcript-view");
    // Attendance RECORD (subject-wise). Distinct from the attendance
    // certificate above, which already owns institute/226-attendance/*.
    Route::post("institute/226-attendance-record/request", "Institute226RequestAttendance")->name("institute-226-attendance-record-request");
    Route::get("institute/226-attendance-records", "Institute226AttendanceLists")->name("institute-226-attendance-records");
    Route::get("institute/226-attendance-record/subjects/{id}", "FetchInstitute226AttendanceSubjects")->name("institute-226-attendance-record-subjects");
    Route::post("institute/226-attendance-record/hours", "SaveInstitute226AttendanceHours")->name("institute-226-attendance-record-hours");
    Route::post("institute/226-attendance-record/submit", "Submit226AttendanceForApproval")->name("institute-226-attendance-record-submit");
    Route::get("institute/226-attendance-record/print/{id}", "Institute226AttendancePrint")->name("institute-226-attendance-record-print");
    // 22-26 LOR (Letter of Recommendation)
    Route::post("institute/226-lor/request", "Institute226RequestLor")->name("institute-226-lor-request");
    Route::get("institute/226-lors", "Institute226LorLists")->name("institute-226-lors");
    Route::get("institute/226-lor/view/{lorId}", "Institute226ViewLor")->name("institute-226-lor-view");
    // 22-26 certificate documents (provisional/character/bonafide/transfer/course-completion/attendance)
    foreach (["provisional", "character", "bonafide", "transfer", "course-completion", "attendance"] as $certKey) {
    $docKey = str_replace("-", "_", $certKey);
    Route::post("institute/226-{$certKey}/request", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\InstituteController::class)->Institute226RequestCert($r, "{$docKey}"))->name("institute-226-{$certKey}-request");
    Route::get("institute/226-{$certKey}s", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\InstituteController::class)->Institute226CertLists($r, "{$docKey}"))->name("institute-226-{$certKey}s");
    Route::get("institute/226-{$certKey}/view/{certId}", fn (\Illuminate\Http\Request $r, $certId) => app(\App\Http\Controllers\InstituteController::class)->Institute226ViewCert($r, "{$docKey}", $certId))->name("institute-226-{$certKey}-view");
    }
    Route::post("institute/226-moi/request", "Institute226RequestMoi")->name("institute-226-moi-request");
    Route::get("institute/226-mois", "Institute226MoiLists")->name("institute-226-mois");
    Route::get("institute/226-moi/view/{moiId}", "Institute226ViewMoi")->name("institute-226-moi-view");
    // 22-26 Migration Card + Consolidated Marksheet
    Route::post("institute/226-migration/request", "Institute226RequestMigration")->name("institute-226-migration-request");
    Route::get("institute/226-migrations", "Institute226MigrationLists")->name("institute-226-migrations");
    Route::get("institute/226-migration/view/{migrationId}", "Institute226ViewMigration")->name("institute-226-migration-view");
    Route::post("institute/226-consolidated/request", "Institute226RequestConsolidated")->name("institute-226-consolidated-request");
    Route::get("institute/226-consolidateds", "Institute226ConsolidatedLists")->name("institute-226-consolidateds");
    Route::get("institute/226-consolidated/view/{consolidatedId}", "Institute226ViewConsolidated")->name("institute-226-consolidated-view");
    // Document fee mode config (Normal/Express fees for all sections)
    Route::get("institute/document-mode-fees", "InstituteDocumentModeFees")->name("institute-document-mode-fees");
    // 22-26 Duplicate Documents
    Route::get("institute/226-duplicate/lookup", "Institute226DuplicateLookup")->name("institute-226-duplicate-lookup");
    Route::post("institute/226-duplicate/apply", "Institute226ApplyDuplicate")->name("institute-226-duplicate-apply");
    Route::get("institute/226-duplicates", "Institute226DuplicateLists")->name("institute-226-duplicates");
    Route::get("institute/226-duplicate/view/{dupId}", "Institute226ViewDuplicate")->name("institute-226-duplicate-view");
    Route::get("institute/old-duplicate/lookup", "InstituteDuplicateLookup")->name("institute-old-duplicate-lookup");
    Route::post("institute/old-duplicate/apply", "InstituteApplyDuplicate")->name("institute-old-duplicate-apply");
    Route::get("institute/old-duplicates", "InstituteDuplicateLists")->name("institute-old-duplicates");
    Route::get("institute/old-duplicate/view/{dupId}", "InstituteViewDuplicate")->name("institute-old-duplicate-view");
    // New-student document flows (mirror of the 22-26 flows)
    // New-student certificate documents (provisional/character/bonafide/transfer/course-completion/attendance)
    foreach (["provisional", "character", "bonafide", "transfer", "course-completion", "attendance"] as $certKey) {
    $docKey = str_replace("-", "_", $certKey);
    Route::post("institute/new-{$certKey}/request", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\InstituteController::class)->InstituteNewRequestCert($r, "{$docKey}"))->name("institute-new-{$certKey}-request");
    Route::get("institute/new-{$certKey}s", fn (\Illuminate\Http\Request $r) => app(\App\Http\Controllers\InstituteController::class)->InstituteNewCertLists($r, "{$docKey}"))->name("institute-new-{$certKey}s");
    Route::get("institute/new-{$certKey}/view/{certId}", fn (\Illuminate\Http\Request $r, $certId) => app(\App\Http\Controllers\InstituteController::class)->InstituteNewViewCert($r, "{$docKey}", $certId))->name("institute-new-{$certKey}-view");
    }
    Route::post("institute/new-transcript/request", "InstituteNewRequestTranscript")->name("institute-new-transcript-request");
    Route::get("institute/new-transcripts", "InstituteNewTranscriptLists")->name("institute-new-transcripts");
    Route::get("institute/new-transcript/subjects/{transcriptId}", "FetchInstituteNewTranscriptSubjects")->name("institute-new-transcript-subjects");
    Route::post("institute/new-transcript/hours", "SaveInstituteNewTranscriptHours")->name("institute-new-transcript-hours");
    Route::post("institute/new-transcript/submit", "SubmitNewTranscriptForApproval")->name("institute-new-transcript-submit");
    Route::get("institute/new-transcript/view/{transcriptId}", "InstituteNewViewTranscript")->name("institute-new-transcript-view");
    // Attendance RECORD (subject-wise) — see the 22-26 note above.
    Route::post("institute/new-attendance-record/request", "InstituteNewRequestAttendance")->name("institute-new-attendance-record-request");
    Route::get("institute/new-attendance-records", "InstituteNewAttendanceLists")->name("institute-new-attendance-records");
    Route::get("institute/new-attendance-record/subjects/{id}", "FetchInstituteNewAttendanceSubjects")->name("institute-new-attendance-record-subjects");
    Route::post("institute/new-attendance-record/hours", "SaveInstituteNewAttendanceHours")->name("institute-new-attendance-record-hours");
    Route::post("institute/new-attendance-record/submit", "SubmitNewAttendanceForApproval")->name("institute-new-attendance-record-submit");
    Route::get("institute/new-attendance-record/print/{id}", "InstituteNewAttendancePrint")->name("institute-new-attendance-record-print");
    Route::post("institute/new-lor/request", "InstituteNewRequestLor")->name("institute-new-lor-request");
    Route::get("institute/new-lors", "InstituteNewLorLists")->name("institute-new-lors");
    Route::get("institute/new-lor/view/{lorId}", "InstituteNewViewLor")->name("institute-new-lor-view");
    Route::post("institute/new-moi/request", "InstituteNewRequestMoi")->name("institute-new-moi-request");
    Route::get("institute/new-mois", "InstituteNewMoiLists")->name("institute-new-mois");
    Route::get("institute/new-moi/view/{moiId}", "InstituteNewViewMoi")->name("institute-new-moi-view");
    Route::post("institute/new-migration/request", "InstituteNewRequestMigration")->name("institute-new-migration-request");
    Route::get("institute/new-migrations", "InstituteNewMigrationLists")->name("institute-new-migrations");
    Route::get("institute/new-migration/view/{migrationId}", "InstituteNewViewMigration")->name("institute-new-migration-view");
    Route::post("institute/new-consolidated/request", "InstituteNewRequestConsolidated")->name("institute-new-consolidated-request");
    Route::get("institute/new-consolidateds", "InstituteNewConsolidatedLists")->name("institute-new-consolidateds");
    Route::get("institute/new-consolidated/view/{consolidatedId}", "InstituteNewViewConsolidated")->name("institute-new-consolidated-view");
    Route::get("institute/new-duplicate/lookup", "InstituteNewDuplicateLookup")->name("institute-new-duplicate-lookup");
    Route::post("institute/new-duplicate/apply", "InstituteNewApplyDuplicate")->name("institute-new-duplicate-apply");
    Route::get("institute/new-duplicates", "InstituteNewDuplicateLists")->name("institute-new-duplicates");
    Route::get("institute/new-duplicate/view/{dupId}", "InstituteNewViewDuplicate")->name("institute-new-duplicate-view");
    Route::get("institute/student/lookup/{identifier}", "LookupStudent")->middleware('throttle:60,1');
    // Syllabus (read-only for institute)
    Route::get("institute/syllabus", "InstituteSyllabus")->name("institute-syllabus");
    Route::get("institute/syllabus/pdf", "InstituteSyllabusPdf")->name("institute-syllabus-pdf");
    Route::get("institute/syllabus/pdf/{id}", "InstituteSubjectSyllabusPdf")->name("institute-subject-syllabus-pdf");
    // Datesheet (read-only for institute)
    Route::get("institute/datesheet", "InstituteDatesheet")->name("institute-datesheet");
    Route::get("institute/datesheet/filters", "InstituteDatesheetFilters")->name("institute-datesheet-filters");
    Route::get("institute/datesheet/pdf", "InstituteDatesheetPdf")->name("institute-datesheet-pdf");
    Route::get("institute/datesheet/courses", "InstituteDatesheetCourses")->name("institute-datesheet-courses");
    // Center Fee (read-only for institute)
    Route::get("institute/center-fees", "FetchInstituteCenterFees")->name("institute-center-fees-fetch");
    Route::get("institute/resolve-fee", "ResolveFee")->name("institute-resolve-fee");
    // Profile Management
    Route::post("institute/profile/update", "updateProfile")->name("institute-profile-update");
    Route::post("institute/password/change", "changePassword")->name("institute-password-change");
    Route::post("institute/logo/update", "updateLogo")->name("institute-logo-update");
    // Admit Cards
    Route::get("institute/admit-cards", "FetchInstituteAdmitCards")->name("institute-admit-cards");
    Route::get("institute/admit-card/pdf/{studentId}", "GenerateInstituteAdmitCardPdf")->name("institute-admit-card-pdf");
    Route::get("institute/id-card/{enrollmentNo}", "GenerateInstituteIdCard")->name("institute-id-card");
    // Admit Card Cascade Filters
    Route::get("institute/admit-cards/sessions", "FetchInstAdmitCardSessions")->name("institute-admit-cards-sessions");
    Route::get("institute/admit-cards/years-sems", "FetchInstAdmitCardYearsSems")->name("institute-admit-cards-years-sems");
    Route::get("institute/admit-cards/batches", "FetchInstAdmitCardBatches")->name("institute-admit-cards-batches");
    });
    });
});
Route::get("institute-logout", [InstituteController::class, "logout"])->name("center-logout");
// Search engines: list of public pages.
Route::get("sitemap.xml", [\App\Http\Controllers\SitemapController::class, "index"])->name("sitemap");
// /llms.txt - the sitemap's job written for a reading agent. Must be a real
// route: a catch-all that answers with the 404 page counts as not served.
Route::get("llms.txt", [\App\Http\Controllers\SitemapController::class, "llms"])->name("llms-txt");

// Private uploads (Aadhaar, marksheets, payment proofs): nginx hands these folders to Laravel,
// which opens them only for signed-in admins / centres / staff (profile photos stay public).
Route::get("storage/{path}", [\App\Http\Controllers\ProtectedStorageController::class, "show"])
    ->where('path', '(t/[^/]+/)?(' . implode('|', \App\Http\Controllers\ProtectedStorageController::FOLDERS) . ')/.+')
    ->middleware('throttle:600,1')->name('protected-storage');

// Unknown address: friendly page with a real 404 status (search engines must not index it).
Route::fallback(function () {
    if (request()->is('api/*')) {
        return response()->json(['message' => 'Not found.', 'code' => 'not_found'], 404);
    }
    return response()->view("error.notfound", [], 404);
});

// SaaS super-admin panel (platform database). Works only when TENANCY_ENABLED=true.
Route::prefix('platform')->controller(\App\Http\Controllers\Platform\PlatformController::class)->group(function () {
    Route::get('login', 'login')->name('platform-login');
    Route::post('login', 'authenticate')->name('platform-login-post')->middleware('throttle:6,1');
    Route::middleware(\App\Http\Middleware\EnsurePlatformUser::class)->group(function () {
        Route::post('logout', 'logout')->name('platform-logout');
        Route::get('/', 'dashboard')->name('platform');
        Route::get('institutes/new', 'createTenant')->name('platform-tenant-create');
        Route::post('institutes', 'storeTenant')->name('platform-tenant-store')->middleware('throttle:10,1');
        Route::get('institutes/{id}', 'tenant')->whereNumber('id')->name('platform-tenant');
        Route::post('institutes/{id}', 'updateTenant')->whereNumber('id')->name('platform-tenant-update');
        Route::post('institutes/{id}/status', 'setStatus')->whereNumber('id')->name('platform-tenant-status');
        Route::post('institutes/{id}/domains', 'addDomain')->whereNumber('id')->name('platform-domain-add');
        Route::post('institutes/{id}/domains/{domainId}/retry', 'retryDomain')->whereNumber(['id', 'domainId'])->name('platform-domain-retry');
        Route::post('institutes/{id}/domains/{domainId}/remove', 'removeDomain')->whereNumber(['id', 'domainId'])->name('platform-domain-remove');
        Route::post('institutes/{id}/subscriptions', 'storeSubscription')->whereNumber('id')->name('platform-subscription-store');
        Route::post('institutes/{id}/subscriptions/{subId}/paid', 'markPaid')->whereNumber(['id', 'subId'])->name('platform-subscription-paid');
        Route::get('institutes/{id}/subscriptions/{subId}/proof', 'proof')->whereNumber(['id', 'subId'])->name('platform-subscription-proof');
        Route::post('institutes/{id}/subscriptions/{subId}/reject', 'rejectProof')->whereNumber(['id', 'subId'])->name('platform-subscription-reject');
        Route::post('institutes/{id}/mail', 'saveMail')->whereNumber('id')->name('platform-tenant-mail');
        Route::post('institutes/{id}/mail/test', 'testMail')->whereNumber('id')->name('platform-tenant-mail-test')->middleware('throttle:5,1');
        Route::get('settings', 'settings')->name('platform-settings');
        Route::post('settings', 'saveSettings')->name('platform-settings-save');
        Route::get('plans', 'plans')->name('platform-plans');
        Route::post('plans', 'savePlan')->name('platform-plan-store');
        Route::post('plans/{id}', 'savePlan')->whereNumber('id')->name('platform-plan-update');
    });
});
