# LLM.md — Complete Project Reference for GlobeHealthOrg

> This file is written for LLMs. Read this once and you will fully understand the entire project — its purpose, structure, database, models, controllers, routes, flow, and all known issues. You do NOT need to read any other file.

---

## 1. WHAT IS THIS PROJECT?

This is a **Laravel 11 web application** for a health education organization called **GlobeHealthOrg**. It is an academic management system that handles:

- A public-facing website (homepage, about us, courses, blogs, notices)
- Online student admission (self-apply portal)
- Admin dashboard (full control over everything)
- Institute/Center portal (affiliated institutes manage their own students)
- Student support portal (check admission status, download marksheet/certificate)

The system manages the **entire student lifecycle**:
`Apply → Approve → Enroll → Enter Marks → Generate Marksheet → Generate Certificate`

---

## 2. TECH STACK

| Item | Value |
|---|---|
| Framework | Laravel 11 |
| PHP Version | ^8.2 |
| Database | MySQL 8.0 |
| Frontend Build | Vite 5 + laravel-vite-plugin |
| HTTP Client (JS) | Axios ^1.6 |
| Livewire | Installed (`livewire/livewire ^3.6`) but NOT used |
| Captcha | `gregwar/captcha ^1.2` (installed, usage unconfirmed) |
| Queue Driver | database |
| Cache Driver | database |
| Session Driver | database |
| Mail Driver | log (dev only, no real mail sent) |
| File Storage | Local disk → `storage/app/public/` |

---

## 3. DATABASE

- **Driver:** MySQL
- **Config:** `.env` has `DB_CONNECTION=mysql`
- **Main DB:** `globehealthorg` — all application tables live here
- **Second DB:** `old_mysql` connection for `OldStudents` model → `clg_admission_old` table (legacy data, credentials left blank in `.env` intentionally)
- **Both connections** defined in `config/database.php`, credentials read purely from `.env` — no hardcoded credentials in any config file


---

## 4. AUTHENTICATION SYSTEM

Laravel's built-in session-based auth is used with **two custom guards** defined in `config/auth.php`.

### Guards

| Guard Name | Model | Table | Login Route |
|---|---|---|---|
| `admin` | `App\Models\Admin` | `admins_credentials` | `POST /admin-verify` |
| `center` | `App\Models\AddInstitute` | `add_institute` | `POST /center-verify` |

### How login works

**Admin login:**
```
POST /admin-verify
  credentials: { adminemail, password }
  Auth::guard('admin')->attempt($credentials)
  → success: redirect to /admin-dashboard
  → fail: back with 'failed' flash
```

**Institute/Center login:**
```
POST /center-verify
  credentials: { institute_email, password }
  Auth::guard('center')->attempt($credentials)
  → success: redirect to /institute-dashboard
  → fail: back with 'failed' flash
```

### Login pages that exist but are NOT implemented

These routes and views exist but the controller `Check` methods only validate input and do nothing else:

- `POST /employee-verify` → `EmployeeCheck()` — empty after validation
- `POST /student-verify` → `StudentCheck()` — empty after validation
- `POST /member-verify` → `MemberCheck()` — empty after validation

### Route protection

- Admin routes: wrapped in `Route::middleware('auth:admin')`
- Institute routes: wrapped in `Route::middleware('auth:center')`
- Public routes: no middleware

### Admin logout

```
POST /admin-logout → AdminController@destroy
  Auth::guard('admin')->logout()
  session invalidate + regenerate token
  redirect to /admin-login
```


---

## 5. ALL MODELS & THEIR TABLES

Every model has `public $timestamps = false` — no `created_at`/`updated_at` on any table.

### Auth Models (extend `Authenticatable`)

| Model | Table | Key Fields |
|---|---|---|
| `Admin` | `admins_credentials` | `adminemail`, `password` (hashed) |
| `AddInstitute` | `add_institute` | `institute_name`, `institute_email`, `institute_date`, `institute_end_date`, `password` (hashed), `password_show` (PLAIN TEXT — security issue), `institute_code` |

### Student Models

| Model | Table | Key Fields |
|---|---|---|
| `StudentPersonalDetails` | `studentpersonaldetails` | `application_no`, `applicant_enrollment_no` (format: `G` + 9 digits), `applicant_first_name`, `applicant_last_name`, `applicant_father_name`, `applicant_mother_name`, `applicant_mobile_no`, `applicant_email_id`, `applicant_aadhaar_no`, `applicant_caste`, `applicant_gender`, `applicant_religion`, `applicant_physicallychallenged`, `applicant_blood_grp`, `applicant_course_department`, `applicant_course`, `applicant_course_month`, `applicant_course_session`, `applicant_nationality`, `applicant_district`, `applicant_village`, `applicant_post`, `applicant_state`, `applicant_city`, `applicant_zip`, `applicant_dob`, `applicant_profile` (file path), `applicant_aadhaar` (file path), `institute_name`, `status`, `rejected_reason`, `serial_no`, `certificate_no`, `barcode_no` |
| `InstituteStudentPersonalDetails` | `institutestudentpersonaldetails` | Same fields as above minus `serial_no`, `certificate_no`, `barcode_no` |
| `OnlineApplication` | `online_applications` | `online_applicant_enrollment_no`, `online_applicant_applicstion_no` (note typo in column name), `online_applicant_name`, `online_applicant_father_name`, `online_applicant_mother_name`, `online_applicant_mobile_no`, `online_applicant_email_id`, `online_applicant_aadhaar`, `online_applicant_caste`, `online_applicant_gender`, `online_applicant_religion`, `online_applicant_physical_status`, `online_applicant_bg`, `online_applicant_cd`, `online_applicant_nationality`, `online_applicant_district`, `online_applicant_village`, `online_applicant_city`, `online_applicant_zip`, `online_applicant_chcourse`, `online_applicant_csession`, `online_applicant_chmonths`, `online_applicant_dob`, `online_applicant_post`, `online_applicant_state`, `online_applicant_profile` (file path), `online_applicant_aadhaar_document` (file path), `status`, `rejected_reason`, `applicant_institute` |
| `AdmissionAcademicDetails` | `admission_academicdetails` | `application_no` (FK to `online_applications`), `last_qualification`, `class_tenth` (file), `class_twelveth` (file), `diploma` (file) |
| `studentacademicdetails` | `studentacademicdetails` | `student_enrollment_no_one`, `class_ten_school_institution`, `class_ten_board_council`, `class_ten_full_marks`, `class_ten_marks_obtained`, `class_ten_supported_document`, `class_tw_school_institution`, `class_tw_board_council`, `class_tw_full_marks`, `class_tw_marks_obtained`, `class_tw_supported_document` — ✅ fixed from hyphenated names |
| `StudentAcademicPgDetails` | `student_academic_pg_details` | Professional/PG institution/board/marks/document, `student_enrollment_no_two` |
| `StudentOnlinePayment` | `student_online_payments` | `online_tr_id`, `online_tr_supported_document`, `student_enrollment_no_three` — ✅ fixed from hyphenated names |
| `StudentOfflinePayment` | `student_offline_payments` | `supported_document`, `student_enrollment_no_four` — ✅ fixed table name typo + hyphenated column |

### Old Student Models

| Model | Table | Notes |
|---|---|---|
| `OldStudentfromNew` | `oldstudents_fromnew` | Old students added by **admin**. Has `enrollment_no` (format: `R1` + 8 digits), `serial_no` (format: `R50` + 3 digits), `status`, `reject_reason`, full personal + academic + payment fields |
| `OldStudentfromInstituteNew` | `oldstudents_fromnew_institute` | Old students added by **institute**. Identical structure to `OldStudentfromNew` |
| `OldStudents` | `clg_admission_old` | **Uses a separate DB connection: `old_mysql`** — this is legacy data from a previous system. Has 60+ fields. This connection is likely not configured and may fail |

### Academic Structure Models

| Model | Table | Key Fields |
|---|---|---|
| `CreateDepartment` | `create_department` | `academic_department_name`, `academic_department_content` |
| `CreateCourse` | `create_courses` | `choose_course` (department name), `academic_course_name`, `academic_course_short_name`, `choose_eligibility`, `choose_duration`, `choose_sem_or_year`, `choose_sem_or_year_count`, `academic_admission_fees`, `academic_registration_fees`, `academic_semoryearly_fees`, `academic_total_fees` |
| `Syllabus` | `syllabus` | `department`, `course`, `year`, `semester`, `subject_name`, `theory_max_marks`, `theory_max_hours`, `practical_max_marks`, `practical_max_hours`, `topic` |

### Marksheet Models

| Model | Table | Key Fields | Date Casting |
|---|---|---|---|
| `MarksheetSubmit` | `marksheet_submits` | `enrollment_no`, `syllabus_year`, `subject_name`, `theory_max_marks`, `practical_max_marks`, `theory_marks`, `practical_marks`, `total_marks`, `result`, `grade`, `grade_point`, `exam_held_date`, `date_of_issue`, `main_dateofissue`, `main_examheld`, `serial_no`, `bar_code` | `exam_held_date` → `d-m-Y`, `date_of_issue` → `d-m-Y`, `main_dateofissue` → `d-m-Y`, `main_examheld` → `M, Y` |
| `OldMarksheetSubmit` | `old_marksheet_submits` | Same fields as `MarksheetSubmit` | `exam_held_date` → `F-Y` (different format), others same |

### Website Content Models

| Model | Table | Key Fields |
|---|---|---|
| `LandingContents` | `landing_contents` | `landing_headline`, `landing_videotagline`, `landing_videofile` — always uses `find(6)`, only row ID 6 is used |
| `CampusContents` | `campus_contents` | `img_tag`, `campus_img` (file path) |
| `NoticeContent` | `notice_contents` | `notice_content`, `notice_file` (PDF path) |
| `CourseContent` | `course_contents` | `about_course`, `course_img_tags`, `course_img` (file path) |
| `YoutubeContent` | `youtube_contents` | `video_img_tag`, `video_url`, `video_img` (file path) |
| `PlacementpartnerContent` | `placementpartner_contents` | `partner_name`, `partner_img` (file path) |
| `MemberContent` | `member_contents` | `member_name`, `member_img` (file path) |
| `BlogsContent` | `blogs_contents` | `blog_title`, `blog_content`, `blog_image` (file path) |

### Utility Models

| Model | Table | Key Fields |
|---|---|---|
| `AddSign` | `add_sign` | `examination_controller` (PNG path), `prepared_by` (PNG path), `checked_by` (PNG path) — always uses `AddSign::first()`, only 1 row ever |

### Eloquent Relationships defined

Only ONE relationship exists in the entire codebase:
```php
// OnlineApplication model
public function academicDetails() {
    return $this->hasOne(AdmissionAcademicDetails::class, 'application_no', 'online_applicant_applicstion_no');
}
```
Used in `AdminController@index` as `OnlineApplication::with('academicDetails')->get()`

All other models have **zero relationships defined**.


---

## 6. MIGRATIONS

### All Migrations (complete list after fixes)

| File | Table | Notes |
|---|---|---|
| `0001_01_01_000001_create_cache_table` | `cache` | Laravel default |
| `0001_01_01_000002_create_jobs_table` | `jobs` | Laravel queue jobs |
| `2024_09_22_create_admins_table` | `admins_credentials` | Fixed: `adminpassword` → `password` |
| `2025_02_24_create_landing_contents_table` | `landing_contents` | Homepage content |
| `2025_02_24_create_campus_contents_table` | `campus_contents` | Campus gallery |
| `2025_02_24_create_notice_contents_table` | `notice_contents` | Notices + PDFs |
| `2025_02_24_create_course_contents_table` | `course_contents` | Course showcase |
| `2025_02_25_create_youtube_contents_table` | `youtube_contents` | YouTube videos |
| `2025_02_25_create_placementpartner_contents_table` | `placementpartner_contents` | Partner logos |
| `2025_02_25_create_member_contents_table` | `member_contents` | Team members |
| `2025_02_25_create_blogs_contents_table` | `blogs_contents` | Blog posts |
| `2025_03_10_create_studentpersonaldetails_table` | `studentpersonaldetails` | Fixed: proper types, all missing columns added, unique constraints |
| `2025_03_11_create_studentacademicdetails_table` | `studentacademicdetails` | Fixed: hyphenated columns → underscores |
| `2025_03_11_create_student_academic_pg_details_table` | `student_academic_pg_details` | Fixed: cleaned up |
| `2025_03_11_create_student_online_payments_table` | `student_online_payments` | Fixed: hyphenated columns → underscores |
| `2025_03_11_create_studentonfflinepayment_table` | `student_offline_payments` | Fixed: table name typo + hyphenated column |
| `2025_03_13_create_online_applications_table` | `online_applications` | Fixed: proper types, unique constraints, status/rejected_reason added |
| `2025_03_14_000001_create_add_institute_table` | `add_institute` | NEW |
| `2025_03_14_000002_create_department_table` | `create_department` | NEW |
| `2025_03_14_000003_create_courses_table` | `create_courses` | NEW |
| `2025_03_14_000004_create_syllabus_table` | `syllabus` | NEW |
| `2025_03_14_000005_create_add_sign_table` | `add_sign` | NEW |
| `2025_03_14_000006_create_admission_academicdetails_table` | `admission_academicdetails` | NEW — has FK to `online_applications` |
| `2025_03_14_000007_create_marksheet_submits_table` | `marksheet_submits` | NEW — unique on (enrollment_no, syllabus_year, subject_name) |
| `2025_03_14_000008_create_old_marksheet_submits_table` | `old_marksheet_submits` | NEW — same unique constraint |
| `2025_03_14_000009_create_institutestudentpersonaldetails_table` | `institutestudentpersonaldetails` | NEW |
| `2025_03_14_000010_create_oldstudents_fromnew_table` | `oldstudents_fromnew` | NEW |
| `2025_03_14_000011_create_oldstudents_fromnew_institute_table` | `oldstudents_fromnew_institute` | NEW |

### Previously missing migrations — NOW ALL CREATED ✅

All 11 missing migrations have been written and are now in `database/migrations/`:

| Migration File | Table |
|---|---|
| `2025_03_14_000001_create_add_institute_table` | `add_institute` |
| `2025_03_14_000002_create_department_table` | `create_department` |
| `2025_03_14_000003_create_courses_table` | `create_courses` |
| `2025_03_14_000004_create_syllabus_table` | `syllabus` |
| `2025_03_14_000005_create_add_sign_table` | `add_sign` |
| `2025_03_14_000006_create_admission_academicdetails_table` | `admission_academicdetails` |
| `2025_03_14_000007_create_marksheet_submits_table` | `marksheet_submits` |
| `2025_03_14_000008_create_old_marksheet_submits_table` | `old_marksheet_submits` |
| `2025_03_14_000009_create_institutestudentpersonaldetails_table` | `institutestudentpersonaldetails` |
| `2025_03_14_000010_create_oldstudents_fromnew_table` | `oldstudents_fromnew` |
| `2025_03_14_000011_create_oldstudents_fromnew_institute_table` | `oldstudents_fromnew_institute` |

> `clg_admission_old` (used by `OldStudents` via `old_mysql` connection) has no migration — it is a legacy external database, not managed by this project.


---

## 7. ROUTES & CONTROLLERS

### Public Routes (no auth)

| Method | URL | Controller@Method | What it does |
|---|---|---|---|
| GET | `/` | `HomeController@index` | Homepage — loads campus, courses, videos, partners, members, blogs |
| GET | `/landingcontent` | `HomeController@LandingComponent` | Returns JSON of `landing_contents` row ID 6 |
| GET | `/landingnotice` | `HomeController@LandingNotice` | Returns JSON of all notices |
| GET | `/who-we-are` | `AboutUsController@WhoWeAre` | About us page |
| GET | `/our-vision-mission` | `AboutUsController@OurVissionMission` | Vision/mission page |
| GET | `/director-message` | `AboutUsController@DirecterMessage` | Director message page |
| GET | `/why-choose-us` | `AboutUsController@WhyChooseUs` | Why choose us page |
| GET | `/accreditations-affiliations` | `AboutUsController@AccreditationsAffiliations` | Accreditations page |
| GET | `/students-success-story` | `AboutUsController@StudentSuccessStory` | Student stories page |
| GET | `/our-facilites` | `AboutUsController@OurFacilites` | Facilities page |
| GET | `/quality-policy` | `AboutUsController@QualityPolicy` | Quality policy page |
| GET | `/social-responsibility` | `AboutUsController@SocialResponsibility` | CSR page |
| GET | `/carrier-opportunites` | `AboutUsController@CarrierOpportunites` | Careers page |
| GET | `/online-admission` | `StudentSupportController@Onlineapply` | Online admission form |
| GET | `/online-admission/academic-details` | `StudentSupportController@OnlineapplyAcademicdetails` | Academic details upload |
| GET | `/online-admission/status-check` | `StudentSupportController@Onlineapplicationstatuscheck` | Status check page |
| POST | `/online-application` | `StudentSupportController@onlineApplication` | Submit personal details |
| POST | `/online-application/academic-details-upload` | `StudentSupportController@onlineApplicationAcademicdetails` | Submit academic docs |
| POST | `/online-admission/admission-status-check` | `StudentSupportController@AdmissionStatusCheck` | Check status by app no + DOB |
| GET | `/studentmarksheet` | `StudentSupportController@StudentMarkSheet` | Student marksheet view |
| GET | `/studentcertificate` | `StudentSupportController@StudentCertificate` | Student certificate view |

### Auth Routes (login/logout)

| Method | URL | Controller@Method |
|---|---|---|
| GET | `/admin-login` | `AuthenticationController@Adminlogin` |
| GET | `/employee-login` | `AuthenticationController@Employeelogin` |
| GET | `/center-login` | `AuthenticationController@Centerlogin` |
| GET | `/student-login` | `AuthenticationController@Studentlogin` |
| GET | `/member-login` | `AuthenticationController@Memberlogin` |
| POST | `/admin-verify` | `AuthenticationController@AdminCheck` |
| POST | `/employee-verify` | `AuthenticationController@EmployeeCheck` (NOT IMPLEMENTED) |
| POST | `/center-verify` | `AuthenticationController@CenterCheck` |
| POST | `/student-verify` | `AuthenticationController@StudentCheck` (NOT IMPLEMENTED) |
| POST | `/member-verify` | `AuthenticationController@MemberCheck` (NOT IMPLEMENTED) |
| POST | `/admin-logout` | `AdminController@destroy` |

### Admin Routes (middleware: `auth:admin`)

| Method | URL | Controller@Method | Purpose |
|---|---|---|---|
| GET | `/admin-dashboard` | `AdminController@index` | Main dashboard |
| POST | `/update-landing-content` | `UpdateLandingContent` | Update homepage headline/video |
| POST | `/create-campus-content` | `CreateCampusContent` | Add campus image |
| GET | `/fetch-campus-content` | `FetchCampusContent` | JSON list of campus images |
| DELETE | `/delete-campus-content/{id}` | `DeleteCampusContent` | Delete campus image |
| POST | `/update-campus-content/{id}` | `UpdateCampusContent` | Update campus image |
| POST | `/create-notice-content` | `CreatenoticeContent` | Add notice + PDF |
| GET | `/fetch-notice-content` | `FetchNoticeContent` | JSON list of notices |
| DELETE | `/delete-notice-content/{id}` | `DeleteNoticeContent` | Delete notice |
| POST | `/update-notice-content/{id}` | `UpdateNoticeContent` | Update notice |
| POST | `/create-course-content` | `CreatecourseContent` | Add course showcase item |
| GET | `/fetch-course-content` | `FetchCourseContent` | JSON list of course items |
| DELETE | `/delete-course-content/{id}` | `DeleteCourseContent` | Delete course item |
| POST | `/update-course-content/{id}` | `UpdateCourseContent` | Update course item |
| POST | `/create-video-content` | `CreatevideoContent` | Add YouTube video |
| GET | `/fetch-video-content` | `FetchVideoContent` | JSON list of videos |
| DELETE | `/delete-video-content/{id}` | `DeleteVideoContent` | Delete video |
| POST | `/update-video-content/{id}` | `UpdateVideosContent` | Update video |
| POST | `/create-partner-content` | `CreatepartnerContent` | Add placement partner |
| GET | `/fetch-partner-content` | `FetchPartnerContent` | JSON list of partners |
| DELETE | `/delete-partner-content/{id}` | `DeletePlacementContent` | Delete partner |
| POST | `/update-partner-content/{id}` | `UpdatePartnerContent` | Update partner |
| POST | `/create-member-content` | `CreatememberContent` | Add member |
| GET | `/fetch-member-content` | `FetchMemberContent` | JSON list of members |
| DELETE | `/delete-member-content/{id}` | `DeleteMemberContent` | Delete member |
| POST | `/update-member-content/{id}` | `UpdateMemberContent` | Update member |
| POST | `/create-blog-content` | `CreateblogContent` | Add blog post |
| GET | `/fetch-blog-content` | `FetchBlogContent` | JSON list of blogs |
| DELETE | `/delete-blogs-content/{id}` | `DeleteBlogContent` | Delete blog |
| POST | `/update-blog-content/{id}` | `UpdateBlogContent` | Update blog |
| POST | `/add-student-personal-details` | `AddStudentPersonalDetails` | Enroll new student (step 1) |
| POST | `/add-student-academic-basic-details` | `AddStudentAcademicBasicDetails` | Enroll new student (step 2) |
| POST | `/add-student-academic-pg-details` | `AddStudentAcademicPgDetails` | Enroll new student (step 3) |
| POST | `/add-applicant-online-payment-details` | `AddapplicantonlinePaymentDetails` | Enroll new student (step 4a) |
| POST | `/add-applicant-offline-payment-details` | `AddapplicantofflinePaymentDetails` | Enroll new student (step 4b) |
| POST | `/approved-online-admission` | `ApproveonlineAdmission` | Approve student application |
| POST | `/reject-online-admission` | `RejectonlineAdmission` | Reject with reason |
| POST | `/delete-online-admission` | `DeleteonlineAdmission` | Delete application |
| POST | `/add-course` | `AddCourse` | Create new course |
| POST | `/add-department` | `AddDepartment` | Create department |
| POST | `/update-department` | `updateDepartment` | Update department |
| POST | `/delete-department` | `DeleteDepartment` | Delete department |
| POST | `/course-fetch` | `CourseFetch` | JSON courses by department |
| POST | `/duration-fetch` | `DurationFetch` | JSON course by name |
| POST | `/add-syllabus` | `AddSyllabus` | Add syllabus subjects |
| POST | `/add-institute` | `Addinstitute` | Register new institute |
| POST | `/fetch-course-details` | `fetchByDepartmentwiseCourse` | JSON courses by dept |
| DELETE | `/delete-academic-course` | `DeleteAcadmicCourse` | Delete course |
| PATCH | `/update-academic-course` | `UpdateAcademicCourse` | Update course |
| GET | `/studentidcard/{enrollmentno}` | `StudentIdCard` | View student ID card |
| GET | `/edit-marksheet/{enrollmentno}` | `EditMarksheet` | Marksheet entry form |
| POST | `/entry-marksheet-data` | `MarksheetEntry` | Save marks |
| GET | `/marksheet/{enrollmentno}` | `marksheet` | View 1st year marksheet |
| GET | `/marksheet/{enrollmentno}/2` | `marksheetsecond` | View 2nd year marksheet |
| GET | `/marksheet/{enrollmentno}/3` | `marksheetthird` | View 3rd year marksheet |
| GET | `/marksheet/{enrollmentno}/4` | `marksheetfourth` | View 4th year marksheet |
| POST | `/add-signature` | `AddSignature` | Upload 3 signature PNGs |
| GET | `/admin-password-change` | `AdminPasschange` | Password change page |
| PATCH | `/admin-password-save` | `AdminPasswordSave` | Save new password (updates row ID 2) |
| POST | `/old-student-admission` | `OldStudentAdmission` | Add old student (admin) |
| GET | `/certificate/{enrollmentno}` | `certificate` | View certificate |
| GET | `/edit-old-marksheet/{enrollmentno}` | `EditOldMarksheet` | Old student marksheet form |
| POST | `/entry-old-marksheet-data` | `OldMarksheetEntry` | Save old student marks |
| GET | `/old-marksheet/{enrollmentno}` | `Oldmarksheet` | View old student 1st marksheet |
| GET | `/old-marksheet/{enrollmentno}/2` | `Oldmarksheetsecond` | View old student 2nd marksheet |
| GET | `/old-marksheet/{enrollmentno}/3` | `Oldmarksheetthird` | View old student 3rd marksheet |
| GET | `/old-certificate/{enrollmentno}` | `OldCertificate` | View old student certificate |
| POST | `/approved-center-admission` | `ApprovecenterAdmission` | Approve institute student |
| POST | `/reject-institute-admission` | `RejectInstituteAdmission` | Reject institute student |
| POST | `/delete-institute-admission` | `DeleteinstituteAdmission` | Delete institute student |
| GET | `/date-entry-marksheet-institute/{enrollmentno}` | `DateentryEditMarksheetInstitute` | Institute student marksheet form |
| GET | `/marksheet-institute-view/{enrollmentno}` | `Institutemarksheetview` | View institute student 1st marksheet |
| GET | `/marksheet-institute-view/{enrollmentno}/2` | `Institutemarksheetsecondview` | 2nd year |
| GET | `/marksheet-institute-view/{enrollmentno}/3` | `Institutemarksheetthirdview` | 3rd year |
| GET | `/marksheet-institute-view/{enrollmentno}/4` | `Institutemarksheetfourthview` | 4th year |
| POST | `/approve-centre-old-student` | `ApproveOldStudent` | Approve old student from institute |

### Institute Routes (middleware: `auth:center`)

| Method | URL | Controller@Method | Purpose |
|---|---|---|---|
| GET | `/institute-dashboard` | `InstituteController@index` | Institute dashboard |
| POST | `/institute-add-student-personal-details` | `AddInstituteStudentPersonalDetails` | Add student |
| POST | `/course-fetch-for-institute` | `CourseFetchInstitute` | JSON courses by dept |
| GET | `/edit-marksheet-institute/{enrollmentno}` | `EditMarksheetInstitute` | Marksheet entry form |
| POST | `/instituteentry-marksheet-data` | `InstituteMarksheetEntry` | Save marks |
| GET | `/marksheet-institute/{enrollmentno}` | `Institutemarksheet` | 1st year marksheet |
| GET | `/marksheet-institute/{enrollmentno}/2` | `Institutemarksheetsecond` | 2nd year |
| GET | `/marksheet-institute/{enrollmentno}/3` | `Institutemarksheetthird` | 3rd year |
| GET | `/marksheet-institute/{enrollmentno}/4` | `Institutemarksheetfourth` | 4th year |
| POST | `/institute-old-student-admission` | `InstituteOldStudentAdmission` | Add old student (institute) |
| GET | `/edit-institute-old-marksheet/{enrollmentno}` | `EditInstituteOldMarksheet` | Old student marksheet form |
| POST | `/institute-entry-old-marksheet-data` | `OldMarksheetEntryInstitute` | Save old student marks |

### Fallback Route

```php
Route::fallback(fn() => view('error.notfound'));
```


---

## 8. COMPLETE APPLICATION FLOW

### 8.1 Public Homepage Flow

```
User visits /
  → HomeController@index
  → Loads from DB:
      CampusContents (chunked by 6)
      CourseContent (ordered by id desc)
      YoutubeContent (ordered by id desc)
      PlacementpartnerContent (chunked by 8)
      MemberContent (all)
      BlogsContent (latest 3, blog_content truncated to 25 words)
  → Returns view: index.blade.php

On page load (AJAX):
  GET /landingcontent → returns LandingContents::find(6) as JSON
    (headline, video tagline, video file path)
  GET /landingnotice  → returns all NoticeContent as JSON
```

### 8.2 Online Student Self-Admission Flow

```
Step 1: Student visits /online-admission
  → StudentSupportController@Onlineapply
  → Loads all CreateDepartment + AddInstitute names
  → View: studentsupport/student-portal.blade.php

Step 2: Student submits personal details form
  POST /online-application → StudentSupportController@onlineApplication
  → Validates 27 fields
  → Generates:
      online_applicant_enrollment_no = 'G' + rand(100000000, 999999999)
      online_applicant_applicstion_no = rand(1000000000, 9999999999)
  → Stores profile image → storage/studentdetails/
  → Stores aadhaar PDF → storage/studentdetails/
  → Saves to online_applications table (status = null/pending by default)
  → Stores application_no in session key 'applicationo'
  → Redirects to /online-admission/academic-details

Step 3: Student uploads academic documents
  GET /online-admission/academic-details
  → View: studentsupport/online-admission-academic-details.blade.php
  → application_no passed as hidden field from session

  POST /online-application/academic-details-upload
  → Validates: last_qualification (required), class-tenth-document (max 30KB),
    class-twelveth-document (nullable, max 30KB), diploma-document (nullable, max 30KB)
  → Saves to admission_academicdetails table
  → Clears session 'applicationo'
  → Returns back() with success flash + application number shown to student

Step 4: Student checks status
  GET /online-admission/status-check
  → View: studentsupport/status-check.blade.php

  POST /online-admission/admission-status-check
  → Validates: application_no (10 digits), dob (date)
  → Queries online_applications by applicstion_no + dob
  → Returns flash: 'approved' | 'pending' | 'rejected' (with rejected_reason)
```

### 8.3 Admin Enrollment Flow (Admin adds student directly)

```
Admin is on /admin-dashboard
  → Multi-step form (all AJAX, returns JSON)

Step 1: POST /add-student-personal-details
  → Validates 27 fields
  → Generates enrollment_no = 'G' + rand(9 digits)
  → Generates application_no, serial_no, certificate_no, barcode_no via rand()
  → Stores profile + aadhaar files
  → Saves to studentpersonaldetails
  → Returns JSON with enrollment_no for next steps

Step 2: POST /add-student-academic-basic-details
  → Validates 10th and 12th school/board/marks/documents
  → Requires student_enrollment_no_one (from step 1 response)
  → Saves to studentacademicdetails

Step 3: POST /add-student-academic-pg-details
  → Validates professional/PG details
  → Requires student_enrollment_no_two
  → Saves to student_academic_pg_details

Step 4a: POST /add-applicant-online-payment-details
  → Validates transaction ID + document
  → Requires student_enrollment_no_three
  → Saves to student_online_payments

Step 4b: POST /add-applicant-offline-payment-details
  → Validates offline payment document
  → Requires student_enrollment_no_four
  → Saves to student_offline_payments
```

### 8.4 Admin Approves/Rejects Online Applications

```
POST /approved-online-admission  { id: application_no }
  → Looks up OnlineApplication by online_applicant_applicstion_no
  → If not found, looks up StudentPersonalDetails by application_no
  → Sets status = 'approved'

POST /reject-online-admission  { id: application_no, val: reason }
  → Same lookup logic
  → Sets status = 'reject', rejected_reason = val

POST /delete-online-admission  { id: application_no }
  → Same lookup logic
  → Deletes the record
```

### 8.5 Marksheet Entry & Generation Flow

```
Admin visits /edit-marksheet/{enrollmentno}
  → AdminController@EditMarksheet
  → Looks up student in studentpersonaldetails first,
    then online_applications if not found
  → Loads Syllabus grouped by semester for that course
  → Loads existing MarksheetSubmit records
  → View: admindashboard/marksheet-edit-page.blade.php

Admin submits marks:
  POST /entry-marksheet-data → AdminController@MarksheetEntry
  → Loops through syllabus_years array from form
  → For each semester → for each subject:
      Uses MarksheetSubmit::updateOrCreate(
        [enrollment_no, syllabus_year, subject_name],
        [all mark fields...]
      )
  → Preserves existing serial_no and bar_code if record exists

View marksheet:
  GET /marksheet/{enrollmentno}     → 1st year → admindashboard/marksheet.blade.php
  GET /marksheet/{enrollmentno}/2   → 2nd year → marksheet-second-year.blade.php
  GET /marksheet/{enrollmentno}/3   → 3rd year → marksheet-third-year.blade.php
  GET /marksheet/{enrollmentno}/4   → 4th year → marksheet-fourth-year.blade.php

  Each view receives: groupedByYear, student, studentsprofile, course, sign
  sign = AddSign::first() (the 3 signature images)

View certificate:
  GET /certificate/{enrollmentno} → admindashboard/certificate.blade.php
  Receives: studentDetails (MarksheetSubmit), studentPersonalDetails, sign, dates
```

### 8.6 Institute Flow

```
Institute logs in at /center-login
  → Auth::guard('center')->attempt({ institute_email, password })
  → Redirects to /institute-dashboard

/institute-dashboard → InstituteController@index
  → Loads: AddInstitute::first() (their own data)
  → Loads: CreateDepartment::all()
  → Loads: InstituteStudentPersonalDetails::all()
  → Loads: OldStudents::all() (from old_mysql — may fail)
  → Loads: OldStudentfromInstituteNew::all()
  → View: institute/dashboard.blade.php

Institute adds student:
  POST /institute-add-student-personal-details
  → Same validation as admin student add
  → Saves to institutestudentpersonaldetails
  → Does NOT generate serial_no/certificate_no/barcode_no (admin does that)

Institute enters marks:
  Same flow as admin marksheet entry but:
  → Uses /edit-marksheet-institute/{enrollmentno}
  → Saves to same marksheet_submits table
  → View: institute/marksheet-edit-page.blade.php

Institute adds old student:
  POST /institute-old-student-admission
  → Saves to oldstudents_fromnew_institute
  → enrollment_no = 'R1' + rand(8 digits)
  → serial_no = 'R50' + rand(3 digits)
```

### 8.7 Admin Manages Institutes

```
POST /add-institute
  → Validates: institute_name, institute_email, institute_date, institute_end_date, institute_code
  → Auto-generates strong 8-char password (upper+lower+number+special)
  → Stores: password = Hash::make(plain), password_show = plain (SECURITY ISSUE)
  → Saves to add_institute table
```


---

## 9. VIEWS STRUCTURE

```
resources/views/
│
├── index.blade.php                          ← Public homepage
│
├── aboutus/
│   ├── aboutus.blade.php                    ← Who we are (uses landing_headline)
│   ├── ourvissionmission.blade.php
│   ├── directormessage.blade.php
│   ├── whychooseus.blade.php
│   ├── accreditations-affiliations.blade.php
│   ├── studentstory.blade.php
│   ├── ourFacilites.blade.php
│   ├── qualitypolicy.blade.php
│   ├── social-responsibility.blade.php
│   └── carrier-opportunites.blade.php
│
├── login/
│   ├── admin-login.blade.php
│   ├── center-login.blade.php
│   ├── employee-login.blade.php             ← exists, login not implemented
│   ├── student-login.blade.php              ← exists, login not implemented
│   └── member-login.blade.php               ← exists, login not implemented
│
├── admindashboard/
│   ├── dashboard.blade.php                  ← Main admin panel
│   ├── admin-js.blade.php                   ← All admin JS (AJAX calls)
│   ├── admin-navsubmenu.blade.php
│   ├── admin-popups.blade.php
│   ├── password-change.blade.php
│   ├── idCard.blade.php                     ← Student ID card
│   ├── certificate.blade.php                ← New student certificate
│   ├── old-certificate.blade.php            ← Old student certificate
│   ├── marksheet-edit-page.blade.php        ← Marks entry form
│   ├── marksheet.blade.php                  ← 1st year marksheet
│   ├── marksheet-second-year.blade.php
│   ├── marksheet-third-year.blade.php
│   ├── marksheet-fourth-year.blade.php
│   ├── marksheet-institute.blade.php        ← Institute student 1st year
│   ├── marksheet-second-year-institute.blade.php
│   ├── marksheet-third-year-institute.blade.php
│   ├── marksheet-fourth-year-institute.blade.php
│   ├── old-marksheet-edit-page.blade.php
│   ├── old-marksheet-first.blade.php
│   ├── old-marksheet-second.blade.php
│   └── old-marksheet-third.blade.php
│
├── institute/
│   ├── dashboard.blade.php
│   ├── institute-js.blade.php
│   ├── institute-popups.blade.php
│   ├── marksheet-edit-page.blade.php
│   ├── marksheet.blade.php
│   ├── marksheet-second-year.blade.php
│   ├── marksheet-third-year.blade.php
│   ├── marksheet-fourth-year.blade.php
│   ├── old-marksheet-edit-page.blade.php
│   ├── old-student-admission.blade.php
│   ├── old-students-marks-entry.blade.php
│   └── web.php                              ← NOTE: a PHP file inside views/ (likely a mistake)
│
├── components/
│   ├── default-layout.blade.php             ← Public layout wrapper
│   ├── login-layout.blade.php               ← Login page layout
│   ├── login-panel.blade.php
│   ├── navbar.blade.php
│   ├── navmenu.blade.php
│   ├── footer.blade.php
│   ├── adminmodals.blade.php
│   ├── add-sign.blade.php
│   ├── add-syllabus.blade.php
│   ├── courses-add.blade.php
│   ├── department-add.blade.php
│   ├── institute-add.blade.php
│   ├── institute-admission.blade.php
│   ├── institute-date-entry.blade.php
│   ├── online-admission.blade.php
│   ├── online-application.blade.php
│   ├── online-all-download.blade.php
│   ├── online-marks-entry.blade.php
│   ├── admin-all-download.blade.php
│   ├── institute-all-download.blade.php
│   ├── marksentry-certificategenerate.blade.php
│   ├── view-course.blade.php
│   ├── view-id-card.blade.php
│   ├── view-syllabus.blade.php
│   ├── old-student-addmission.blade.php
│   ├── old-student-admission-view.blade.php
│   ├── old-student-view.blade.php
│   ├── new-old-students-view.blade.php
│   ├── new-old-students-marks-entry.blade.php
│   ├── new-old-students-all-download.blade.php
│   ├── nav-institute-old-student-date-entry.blade.php
│   └── nav-institute-old-student-all-download.blade.php
│
├── studentsupport/
│   ├── student-portal.blade.php             ← Online admission form (step 1)
│   ├── online-admission-academic-details.blade.php  ← Step 2
│   ├── status-check.blade.php               ← Check application status
│   ├── student-certificate.blade.php
│   └── marksheet.blade.php                  ← (referenced but may be unused)
│
└── error/
    └── notfound.blade.php                   ← 404 fallback
```

---

## 10. FILE STORAGE PATHS

All files stored via `Storage::disk('public')` → physically at `storage/app/public/`
Accessible via URL: `/storage/{path}` (requires `php artisan storage:link`)

| Storage Folder | What's stored there |
|---|---|
| `studentdetails/` | Student profile images (jpg/png), Aadhaar PDFs, 10th/12th/diploma docs |
| `studentpaymentdetails/` | Payment receipt images/PDFs |
| `landingvideo/` | Homepage background video (mp4/avi/mkv, max 1000KB) |
| `landingcampus/` | Campus gallery images (png/jpg/jpeg, max 300KB) |
| `landingnotice/` | Notice PDFs |
| `landingcourse/` | Course showcase images (max 300KB) |
| `landingyoutubevideos/` | YouTube video thumbnail images (max 300KB) |
| `landingpartner/` | Placement partner logo images (max 250KB) |
| `landingmember/` | Team member photos (max 250KB) |
| `landingblogs/` | Blog post images (max 250KB) |
| `admindetails/` | Signature PNG files (max 200KB each, 3 signatures) |

---

## 11. FRONTEND ASSETS

- `frontassets/css/` — Multiple custom CSS files (styles-0 through styles-16, styles-main, styles-new)
- `frontassets/fonts/` — Font Awesome, Ionicons, Themify, Gilroy, ProximaNova, Futura, SignPainter, etc.
- `frontassets/vendors/` — Swiper, Lightgallery, Typed.js, Parallax, Isotope, Magnific Popup, Lity, MediaElement, LazyLoad, Spectragram, Range slider, Google Maps, Animation
- `frontassets/vendors/script.js` — Main custom JS
- `resources/js/app.js` + `resources/css/app.css` — Compiled by Vite
- `resources/js/bootstrap.js` — Axios setup
- All admin/institute interactivity: **vanilla JS fetch() / AJAX** calls to JSON endpoints — no Livewire, no Alpine.js


---

## 12. ALL KNOWN BUGS, ISSUES & FLAGS

### 🔴 Critical Security Issues

| # | Issue | Location | Detail |
|---|---|---|---|
| 1 | **Plain-text password stored** | `AdminController@Addinstitute` → `add_institute.password_show` | Every institute's auto-generated password is saved in plain text in the `password_show` column. Anyone with DB access can read all institute passwords. |
| 2 | **No CSRF on some AJAX calls** | Admin JS / Institute JS | If fetch() calls don't include the CSRF token header, they will fail with 419. Need to verify all AJAX calls include `X-CSRF-TOKEN`. |
| 3 | **`old_mysql` connection blank** | `OldStudents` model | Uses `protected $connection = "old_mysql"` pointing to `clg_admission_old` table. Connection is defined in `config/database.php` but `OLD_DB_DATABASE` is empty in `.env` intentionally — fill it when legacy DB is available. |

### 🟠 Data Integrity Issues

| # | Issue | Location | Detail |
|---|---|---|---|
| 4 | **Non-unique enrollment numbers** | `AdminController@AddStudentPersonalDetails`, `StudentSupportController@onlineApplication`, `InstituteController@AddInstituteStudentPersonalDetails` | Enrollment numbers generated with `'G' . rand(100000000, 999999999)` — no uniqueness check, no DB unique constraint. Collision is possible. |
| 5 | **Non-unique application numbers** | Multiple controllers | `rand(1000000000, 9999999999)` used for `application_no` with no uniqueness check. |
| 6 | **Non-unique barcode/serial numbers** | Multiple controllers | `rand()` used for `bar_code`, `serial_no`, `certificate_no` — no uniqueness guarantee. |
| 7 | **Typo in column name** | `online_applications` table | Column is `online_applicant_applicstion_no` (missing 'a' in 'application'). Used consistently throughout codebase so it works, but is a permanent naming mistake. |
| 8 | **Typo in table name** | `StudentOfflinePayment` model | Was `studentonfflinepayment` (double 'f'). ✅ **FIXED** — table renamed to `student_offline_payments` in migration and model. |
| 9 | **Hyphenated fillable field names** | `StudentOnlinePayment`, `StudentOfflinePayment`, `studentacademicdetails` | Fields like `'online-tr-id'`, `'supported-document'`, `'class-ten-board-council'` used hyphens. ✅ **FIXED** — all renamed to underscores in migrations, models, and controller. |
| 10 | **`LandingContents::find(6)` hardcoded** | `HomeController@LandingComponent`, `AdminController@UpdateLandingContent` | Only row with ID 6 is ever used/updated. If this row doesn't exist or ID changes, the homepage breaks silently. |
| 11 | **`AddSign::first()` hardcoded** | All marksheet/certificate views | Only the first signature record is ever used. `AddSign::updateOrCreate(['id' => 1], ...)` always targets ID 1. |
| 12 | **`Admin::find(2)` hardcoded** | `AdminController@AdminPasswordSave` | Password change always updates admin with ID 2. If admin ID is different, it silently fails. |

### 🟡 Missing Implementations

| # | Issue | Location | Detail |
|---|---|---|---|
| 13 | **Employee login not implemented** | `AuthenticationController@EmployeeCheck` | Method only validates input, no auth attempt, no redirect. Employee cannot log in. |
| 14 | **Student login not implemented** | `AuthenticationController@StudentCheck` | Same — only validates, does nothing. |
| 15 | **Member login not implemented** | `AuthenticationController@MemberCheck` | Same — only validates, does nothing. |
| 16 | **`EmployeeController` unused** | `app/Http/Controllers/EmployeeController.php` | File exists but no routes point to it. |
| 17 | **`OldstudentsController` unused** | `app/Http/Controllers/OldstudentsController.php` | File exists but no routes point to it. |
| 18 | **`web.php` inside views folder** | `resources/views/institute/web.php` | A PHP/route file accidentally placed inside the views directory. Does nothing but is confusing. |
| 19 | **Old marksheet 4th year missing** | `AdminController` | `Oldmarksheetfourth` method does not exist. Route for old marksheet 4th year is not defined. |
| 20 | **`studentmarksheet` and `studentcertificate` views** | `studentsupport/marksheet.blade.php` | Routes exist (`/studentmarksheet`, `/studentcertificate`) but the views appear to be placeholder/incomplete. |

### 🟡 Code Quality Issues

| # | Issue | Location | Detail |
|---|---|---|---|
| 21 | **No Eloquent relationships** | All models except `OnlineApplication` | Every join/lookup is done manually with separate queries instead of using `hasOne`, `hasMany`, `belongsTo`. |
| 22 | **`timestamps = false` everywhere** | All models | No record of when data was created or updated anywhere in the system. |
| 23 | **Duplicate code** | `AdminController` vs `InstituteController` | `AddStudentPersonalDetails` and `AddInstituteStudentPersonalDetails` are nearly identical (copy-paste). Same for `MarksheetEntry` / `InstituteMarksheetEntry` / `OldMarksheetEntry` / `OldMarksheetEntryInstitute` — all 4 are the same logic. |
| 24 | **`generateStrongPassword()` duplicated** | `AdminController` and `InstituteController` | Exact same private method in both controllers. Should be a trait or helper. |
| 25 | **Blog content truncation bug** | `HomeController@index` | `str_word_count($singleblog)` is called on a model object, not a string. Should be `str_word_count($singleblog->blog_content)`. This will cause a PHP warning. |
| 26 | **Livewire installed but unused** | `composer.json` | `livewire/livewire ^3.6` is a dependency but zero Livewire components exist. Dead dependency. |
| 27 | **`gregwar/captcha` installed but unconfirmed** | `composer.json` | Captcha package installed but no usage found in any controller. May be unused. |
| 28 | **No pagination** | `AdminController@index` | Loads ALL students, ALL applications, ALL institute students at once with `::all()`. Will be slow with large data. |
| 29 | **File deletion path bug** | `AdminController@UpdateCampusContent` and similar update methods | Old file deletion uses `public_path('storage/app/public/' . $path)` which is incorrect. Should use `Storage::disk('public')->delete($path)`. |
| 30 | **`AppServiceProvider` is empty** | `app/Providers/AppServiceProvider.php` | Both `register()` and `boot()` are empty. No custom bindings or service registrations. |

### 🔵 Architecture Notes for LLMs

- **Student types in the system:** There are 4 distinct student populations stored in 4 different tables:
  1. `studentpersonaldetails` — new students added directly by admin
  2. `institutestudentpersonaldetails` — new students added by an institute
  3. `oldstudents_fromnew` — old/legacy students added by admin
  4. `oldstudents_fromnew_institute` — old/legacy students added by institute
  5. `online_applications` — students who self-applied online
  6. `old_students` (via `old_mysql`) — legacy data from previous system

- **Marksheet lookup pattern** used throughout: always checks `studentpersonaldetails` first, then falls back to `online_applications`. Institute students use `institutestudentpersonaldetails` separately.

- **Status values** used across student tables: `null` (pending), `'approved'`, `'reject'` (note: not 'rejected' — inconsistent naming between tables)

- **Enrollment number formats:**
  - New students (admin/institute/online): `G` + 9 random digits (e.g. `G123456789`)
  - Old students: `R1` + 8 random digits (e.g. `R112345678`)

- **The `Oldmarksheetfourth` route** (`/old-marksheet/{enrollmentno}/4`) is defined but the controller method is missing — will throw a 500 error if accessed.

---

## 13. QUICK REFERENCE — WHERE IS WHAT?

| Task | File to look at |
|---|---|
| Add a new route | `routes/web.php` |
| Change admin dashboard logic | `app/Http/Controllers/AdminController.php` |
| Change institute dashboard logic | `app/Http/Controllers/InstituteController.php` |
| Change online admission logic | `app/Http/Controllers/StudentSupportController.php` |
| Change homepage data | `app/Http/Controllers/HomeController.php` |
| Change auth guards | `config/auth.php` |
| Change DB connection | `.env` + `config/database.php` |
| Add a new migration | `database/migrations/` |
| Change marksheet view | `resources/views/admindashboard/marksheet*.blade.php` |
| Change certificate view | `resources/views/admindashboard/certificate.blade.php` |
| Change public homepage view | `resources/views/index.blade.php` |
| Change navbar/footer | `resources/views/components/navbar.blade.php`, `footer.blade.php` |
| Change admin AJAX JS | `resources/views/admindashboard/admin-js.blade.php` |
| Change institute AJAX JS | `resources/views/institute/institute-js.blade.php` |
| Add new Composer package | `composer.json` → run `composer install` |
| Add new JS package | `package.json` → run `npm install` |

---

## 14. SETUP INSTRUCTIONS (for running locally)

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy env
cp .env.example .env

# 3. Generate app key
php artisan key:generate

# 4. Create MySQL database
mysql -u root -e "CREATE DATABASE globehealthorg;"

# 5. Run migrations
php artisan migrate

# 6. Link storage
php artisan storage:link

# 7. Install JS dependencies
npm install

# 8. Build frontend
npm run dev   # or npm run build for production

# 9. Serve
php artisan serve
# or use XAMPP → place in htdocs, access via http://localhost/globechealthorg-main/public
```

> The project is placed in `c:\xampp\htdocs\globechealthorg-main` — it runs under XAMPP.
> The `APP_KEY` in `.env` is empty — must run `php artisan key:generate` before anything works.
> `OLD_DB_DATABASE` in `.env` is intentionally blank — fill it when the legacy database is available.
> Run `php artisan migrate:fresh` to rebuild all tables from scratch on MySQL.

