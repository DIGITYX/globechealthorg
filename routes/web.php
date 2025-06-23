<?php

use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstituteController;
use App\Http\Controllers\StudentSupportController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Route;


Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('login');
    Route::get('landingcontent', 'LandingComponent')->name('fetch-landing-content');
    Route::get('landingnotice', 'LandingNotice')->name('fetch-landing-notice');
});


Route::middleware('auth:admin')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('admin-dashboard', 'index')->name('admindashboard');
        Route::post('admin-logout', 'destroy')->name('logout');
        Route::post('update-landing-content', 'UpdateLandingContent')->name('update-landing-content');
        Route::post('create-campus-content', 'CreateCampusContent')->name('create-campus-content');
        Route::get('fetch-campus-content', 'FetchCampusContent')->name('fetch-campus-content');
        Route::delete('delete-campus-content/{id}', 'DeleteCampusContent')->name('delete-campus-content');
        Route::post('update-campus-content/{id}', 'UpdateCampusContent')->name('update-campus-content');
        Route::post('create-notice-content', 'CreatenoticeContent')->name('create-notice-content');
        Route::delete('delete-notice-content/{id}', 'DeleteNoticeContent')->name('delete-notice-content');
        Route::post('update-notice-content/{id}', 'UpdateNoticeContent')->name('update-notice-content');
        Route::get('fetch-notice-content', 'FetchNoticeContent')->name('fetch-notice-content');
        Route::post('create-course-content', 'CreatecourseContent')->name('create-course-content');
        Route::get('fetch-course-content', 'FetchCourseContent')->name('fetch-course-content');
        Route::delete('delete-course-content/{id}', 'DeleteCourseContent')->name('delete-course-content');
        Route::post('update-course-content/{id}', 'UpdateCourseContent')->name('update-course-content');
        Route::post('create-video-content', 'CreatevideoContent')->name('create-video-content');
        Route::get('fetch-video-content', 'FetchVideoContent')->name('fetch-video-content');
        Route::delete('delete-video-content/{id}', 'DeleteVideoContent')->name('delete-video-content');
        Route::post('update-video-content/{id}', 'UpdateVideosContent')->name('update-youtube-content');
        Route::post('create-partner-content', 'CreatepartnerContent')->name('create-partner-content');
        Route::get('fetch-partner-content', 'FetchPartnerContent')->name('fetch-partner-content');
        Route::delete('delete-partner-content/{id}', 'DeletePlacementContent')->name('delete-placement-content');
        Route::post('update-partner-content/{id}', 'UpdatePartnerContent')->name('update-partner-content');
        Route::post('create-member-content', 'CreatememberContent')->name('create-member-content');
        Route::get('fetch-member-content', 'FetchMemberContent')->name('fetch-member-content');
        Route::delete('delete-member-content/{id}', 'DeleteMemberContent')->name('delete-member-content');
        Route::post('update-member-content/{id}', 'UpdateMemberContent')->name('update-member-content');
        Route::post('create-blog-content', 'CreateblogContent')->name('create-blog-content');
        Route::get('fetch-blog-content', 'FetchBlogContent')->name('fetch-blog-content');
        Route::delete('delete-blogs-content/{id}', 'DeleteBlogContent')->name('delete-blogs-content');
        Route::post('update-blog-content/{id}', 'UpdateBlogContent')->name('update-blog-content');
        Route::post('add-student-personal-details', 'AddStudentPersonalDetails')->name('add-student-personal-details');
        Route::post('add-student-academic-basic-details', 'AddStudentAcademicBasicDetails')->name('add-student-academic-basic-details');
        Route::post('add-student-academic-pg-details', 'AddStudentAcademicPgDetails')->name('add-student-academic-pg-details');
        Route::post('add-applicant-online-payment-details', 'AddapplicantonlinePaymentDetails')->name('add-applicant-online-payment-details');
        Route::post('add-applicant-offline-payment-details', 'AddapplicantofflinePaymentDetails')->name('add-applicant-offline-payment-details');
        Route::post('approved-online-admission', 'ApproveonlineAdmission')->name('approved-online-admission');
        Route::post('reject-online-admission', 'RejectonlineAdmission')->name('reject-online-admission');
        Route::post('delete-online-admission', 'DeleteonlineAdmission')->name('delete-online-admission');
        Route::post('add-course', 'AddCourse')->name('add-course-admin');
        Route::post('add-department', 'AddDepartment')->name('add-course-department');
        Route::post('update-department', 'updateDepartment')->name('update-department');
        Route::post('delete-department', 'DeleteDepartment')->name('delete-department');
        Route::post('course-fetch', 'CourseFetch')->name('course-fetch');
        Route::post('duration-fetch', 'DurationFetch')->name('duration-fetch');
        Route::post('add-syllabus', 'AddSyllabus')->name('add-syllabus');
        Route::post('add-institute', 'Addinstitute')->name('add-institute');
        Route::post('fetch-course-details', 'fetchByDepartmentwiseCourse')->name('fetchcourse-by-department');
        Route::delete('delete-academic-course', 'DeleteAcadmicCourse')->name('delete-academic-course');
        Route::patch('update-academic-course', 'UpdateAcademicCourse')->name('update-academic-course');
        Route::get('studentidcard/{enrollmentno}', 'StudentIdCard')->name('student-id-card');
        Route::get('edit-marksheet/{enrollmentno}', 'EditMarksheet')->name('marksheet-edit');
        Route::post('entry-marksheet-data', 'MarksheetEntry')->name('marksheet-submit');
        Route::get('marksheet/{enrollmentno}', 'marksheet')->name('marksheet-show');
        Route::get('marksheet/{enrollmentno}/2', 'marksheetsecond')->name('marksheet-show-second');
        Route::get('marksheet/{enrollmentno}/3', 'marksheetthird')->name('marksheet-show-third');
        Route::get('marksheet/{enrollmentno}/4', 'marksheetfourth')->name('marksheet-show-fourth');
        Route::post('add-signature', 'AddSignature')->name('add-signature');
        Route::get('admin-password-change', 'AdminPasschange')->name('admin-password-change');
        Route::patch('admin-password-save', 'AdminPasswordSave')->name('admin-password-save');
        Route::post('old-student-admission', 'OldStudentAdmission')->name('old-student-admission');
        Route::get('certificate/{enrollmentno}', 'certificate')->name('certificate-view');
        Route::get('edit-old-marksheet/{enrollmentno}', 'EditOldMarksheet')->name('old-marksheet-edit');
        Route::get('old-marksheet/{enrollmentno}', 'Oldmarksheet')->name('old-marksheet-show');
        Route::get('old-marksheet/{enrollmentno}/2', 'Oldmarksheetsecond')->name('old-marksheet-show-second');
        Route::get('old-marksheet/{enrollmentno}/3', 'Oldmarksheetthird')->name('old-marksheet-show-third');
        Route::get('old-marksheet/{enrollmentno}/4', 'Oldmarksheetfourth')->name('old-marksheet-show-fourth');
        Route::get('old-certificate/{enrollmentno}', 'OldCertificate')->name('old-certificate');
        Route::post('approved-center-admission', 'ApprovecenterAdmission')->name('approved-center-admission');
        Route::post('reject-institute-admission', 'RejectInstituteAdmission')->name('reject-institute-admission');
        Route::post('delete-institute-admission', 'DeleteinstituteAdmission')->name('delete-institute-admission');
        Route::get('date-entry-marksheet-institute/{enrollmentno}', 'DateentryEditMarksheetInstitute')->name('date-entry-marksheet-edit-institute');
        Route::get('marksheet-institute-view/{enrollmentno}', 'Institutemarksheetview')->name('marksheet-show-institute-view');
        Route::get('marksheet-institute-view/{enrollmentno}/2', 'Institutemarksheetsecondview')->name('marksheet-show-second-Institute-view');
        Route::get('marksheet-institute-view/{enrollmentno}/3', 'Institutemarksheetthirdview')->name('marksheet-show-third-Institute-view');
        Route::get('marksheet-institute-view/{enrollmentno}/4', 'Institutemarksheetfourthview')->name('marksheet-show-fourth-Institute-view');
        Route::post('approve-centre-old-student', 'ApproveOldStudent')->name('approve-centre-old-student');
        Route::post('entry-old-marksheet-data', 'OldMarksheetEntry')->name('old-marksheet-submit');
    });
});

Route::controller(AuthenticationController::class)->group(function () {
    Route::get('admin-login', 'Adminlogin')->name('Adminlogin');
    Route::get('employee-login', 'Employeelogin')->name('Employeelogin');
    Route::get('center-login', 'Centerlogin')->name('Centerlogin');
    Route::get('student-login', 'Studentlogin')->name('Studentlogin');
    Route::get('member-login', 'Memberlogin')->name('Memberlogin');

    Route::post('admin-verify', 'AdminCheck')->name('admin-login-form');
    Route::post('employee-verify', 'EmployeeCheck')->name('employee-login-form');
    Route::post('center-verify', 'CenterCheck')->name('center-login-form');
    Route::post('student-verify', 'StudentCheck')->name('student-login-form');
    Route::post('member-verify', 'MemberCheck')->name('member-login-form');
});

Route::controller(AboutUsController::class)->group(function () {
    Route::get('who-we-are', 'WhoWeAre')->name('who-we-are');
    Route::get('our-vision-mission', 'OurVissionMission');
    Route::get('director-message', 'DirecterMessage');
    Route::get('why-choose-us', 'WhyChooseUs');
    Route::get('accreditations-affiliations', 'AccreditationsAffiliations');
    Route::get('students-success-story', 'StudentSuccessStory');
    Route::get('our-facilites', 'OurFacilites');
    Route::get('quality-policy', 'QualityPolicy');
    Route::get('social-responsibility', 'SocialResponsibility');
    Route::get('carrier-opportunites', 'CarrierOpportunites');
});

Route::controller(StudentSupportController::class)->group(function () {
    Route::get('studentmarksheet', 'StudentMarkSheet');
    Route::get('studentcertificate', 'StudentCertificate');
    Route::get('online-admission', 'Onlineapply')->name('online-application');
    Route::get('online-admission/academic-details', 'OnlineapplyAcademicdetails')->name('online-application-academic-details');
    Route::get('online-admission/status-check', 'Onlineapplicationstatuscheck')->name('online-application-status-check');
    Route::post('online-admission/admission-status-check', 'AdmissionStatusCheck')->name('status-check-admission');
    Route::post('online-application', 'onlineApplication')->name('online-application-data');
    Route::post('online-application/academic-details-upload', 'onlineApplicationAcademicdetails')->name('upload-academic-details');
});

Route::middleware('auth:center')->group(function () {
    Route::controller(InstituteController::class)->group(function () {
        Route::get('institute-dashboard', 'index')->name('center-dashboard');
        Route::post('institute-add-student-personal-details', 'AddInstituteStudentPersonalDetails')->name('add-institute-student-personal-details');
        Route::post('course-fetch-for-institute', 'CourseFetchInstitute')->name('course-fetch-institute');
        Route::get('edit-marksheet-institute/{enrollmentno}', 'EditMarksheetInstitute')->name('marksheet-edit-institute');
        Route::get('marksheet-institute/{enrollmentno}', 'Institutemarksheet')->name('marksheet-show-institute');
        Route::get('marksheet-institute/{enrollmentno}/2', 'Institutemarksheetsecond')->name('marksheet-show-second-Institute');
        Route::get('marksheet-institute/{enrollmentno}/3', 'Institutemarksheetthird')->name('marksheet-show-third-Institute');
        Route::get('marksheet-institute/{enrollmentno}/4', 'Institutemarksheetfourth')->name('marksheet-show-fourth-Institute');
        Route::post('instituteentry-marksheet-data', 'InstituteMarksheetEntry')->name('marksheet-submit-institute');
        Route::post('institute-old-student-admission', 'InstituteOldStudentAdmission')->name('institute-old-student-admission');
        Route::get('edit-institute-old-marksheet/{enrollmentno}', 'EditInstituteOldMarksheet')->name('institute-old-marksheet-edit');
        Route::post('institute-entry-old-marksheet-data', 'OldMarksheetEntryInstitute')->name('institute-old-marksheet-submit');
    });
});

Route::fallback(function () {
    return view('error.notfound');
});
