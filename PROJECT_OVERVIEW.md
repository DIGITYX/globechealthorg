# GlobeHealthOrg — Project Overview

## What is this project?

A **Laravel 11** web application for a health education organization (GlobeHealthOrg). It manages:
- Public-facing website (landing page, about us, courses, blogs, notices)
- Online student admissions
- Admin dashboard for managing students, institutes, marksheets, certificates
- Institute (center) portal for managing their own students
- Student support portal (application status, marksheet/certificate download)

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 11 (PHP ^8.2) |
| Database | SQLite (configured in `.env`) |
| Frontend Build | Vite 5 + Laravel Vite Plugin |
| JS HTTP | Axios ^1.6 |
| Auth | Laravel built-in session guards (custom: `admin`, `center`) |
| Livewire | **YES** — `livewire/livewire ^3.6` is installed |
| Captcha | `gregwar/captcha ^1.2` |
| REPL | `laravel/tinker ^2.9` |
| Queue | Database driver |
| Cache | Database driver |
| Session | Database driver |
| File Storage | Local disk (`storage/app/public`) |
| Mail | Log driver (dev only) |

> **Note on Livewire:** It is installed as a dependency but no Livewire components were found in `app/Http/Livewire/` or `app/Livewire/`. It appears to be installed but **not actively used** — all interactivity is done via plain Blade + AJAX (fetch/axios).

---

## Database

- **Driver:** SQLite (`.env` → `DB_CONNECTION=sqlite`)
- **File:** `database/database.sqlite` (auto-created on project setup)
- Session, cache, and queue all use the **database** driver

---

## Authentication Guards

Two custom guards defined in `config/auth.php`:

| Guard | Model | Table | Used For |
|---|---|---|---|
| `admin` | `Admin` | `admins_credentials` | Admin login |
| `center` | `AddInstitute` | `add_institute` | Institute/Center login |

Login for Employee, Student, Member routes exist but their `Check` methods are **not implemented** (empty validation only).

---

## Migrations & Tables

| Migration File | Table Created | Purpose |
|---|---|---|
| `0001_01_01_000001` | `cache` | Laravel cache table |
| `0001_01_01_000002` | `jobs` | Queue jobs table |
| `2024_09_22` | `admins_credentials` | Admin login credentials |
| `2025_02_24` | `landing_contents` | Homepage headline/video |
| `2025_02_24` | `campus_contents` | Campus image gallery |
| `2025_02_24` | `notice_contents` | Notices with PDF files |
| `2025_02_24` | `course_contents` | Course showcase on homepage |
| `2025_02_25` | `youtube_contents` | YouTube video links |
| `2025_02_25` | `placementpartner_contents` | Placement partner logos |
| `2025_02_25` | `member_contents` | Member/team images |
| `2025_02_25` | `blogs_contents` | Blog posts |
| `2025_03_10` | `studentpersonaldetails` | Admin-added student personal info |
| `2025_03_11` | `studentacademicdetails` | Student 10th/12th academic records |
| `2025_03_11` | `student_academic_pg_details` | Student professional/PG academic records |
| `2025_03_11` | `student_online_payments` | Online payment transaction records |
| `2025_03_11` | `studentonfflinepayment` | Offline payment records |
| `2025_03_13` | `online_applications` | Self-submitted online admission applications |

> Additional tables exist via models but **no migration files** were found for them (likely created manually or missing):
> `add_institute`, `create_courses`, `create_departments`, `syllabus`, `marksheet_submits`, `old_marksheet_submits`, `old_students_from_new`, `old_students_from_institute_new`, `institute_student_personal_details`, `add_signs`, `old_students`, `admission_academic_details`

---

## Models

| Model | Table | Purpose |
|---|---|---|
| `Admin` | `admins_credentials` | Admin auth (extends `Authenticatable`) |
| `AddInstitute` | `add_institute` | Institute/center auth + data (extends `Authenticatable`) |
| `StudentPersonalDetails` | `studentpersonaldetails` | Admin-enrolled student personal info |
| `studentacademicdetails` | `studentacademicdetails` | 10th/12th academic details |
| `StudentAcademicPgDetails` | `student_academic_pg_details` | PG/professional academic details |
| `StudentOnlinePayment` | `student_online_payments` | Online payment records |
| `StudentOfflinePayment` | `studentonfflinepayment` | Offline payment records |
| `OnlineApplication` | `online_applications` | Self-applied online admissions (has `hasOne` → `AdmissionAcademicDetails`) |
| `AdmissionAcademicDetails` | `admission_academic_details` | Academic docs for online applicants |
| `InstituteStudentPersonalDetails` | *(institute students)* | Students added by institute |
| `CreateCourse` | `create_courses` | Course definitions |
| `CreateDepartment` | `create_departments` | Department definitions |
| `Syllabus` | `syllabus` | Subject-wise syllabus per course/year/semester |
| `MarksheetSubmit` | `marksheet_submits` | Marksheet entries for new students |
| `OldMarksheetSubmit` | `old_marksheet_submits` | Marksheet entries for old students |
| `OldStudents` | `old_students` | Legacy old student records |
| `OldStudentfromNew` | *(admin-added old students)* | Old students added by admin |
| `OldStudentfromInstituteNew` | *(institute-added old students)* | Old students added by institute |
| `AddSign` | `add_signs` | Signature images for marksheets/certificates |
| `LandingContents` | `landing_contents` | Homepage content |
| `CampusContents` | `campus_contents` | Campus gallery |
| `NoticeContent` | `notice_contents` | Notices |
| `CourseContent` | `course_contents` | Course showcase |
| `YoutubeContent` | `youtube_contents` | YouTube videos |
| `PlacementpartnerContent` | `placementpartner_contents` | Placement partners |
| `MemberContent` | `member_contents` | Team members |
| `BlogsContent` | `blogs_contents` | Blog posts |

---

## Controllers

| Controller | Responsibility |
|---|---|
| `HomeController` | Landing page, fetch landing content & notices (JSON) |
| `AuthenticationController` | Login pages + auth checks for all 5 user types |
| `AdminController` | Full admin dashboard — CRUD for all content, student management, marksheets, certificates, institutes, courses, departments, syllabus, signatures |
| `InstituteController` | Institute dashboard — add students, enter marks, manage old students |
| `StudentSupportController` | Online admission form, academic details upload, application status check |
| `AboutUsController` | Static about-us pages (who we are, vision, director message, etc.) |
| `EmployeeController` | Exists but appears empty/unused |
| `OldstudentsController` | Exists (purpose: old student management, likely partial) |

---

## Application Flow

### Public Website
```
/ (index.blade.php)
  ├── Fetches landing content via AJAX → GET /landingcontent
  ├── Fetches notices via AJAX → GET /landingnotice
  └── Links to About Us, Courses, Blogs, etc.

/who-we-are, /our-vision-mission, /director-message, etc.
  └── Static Blade views (AboutUsController)
```

### Online Student Admission (Self-Apply)
```
GET  /online-admission              → Student fills personal details form
POST /online-application            → Saves to online_applications table
                                      → Stores application_no in session
                                      → Redirects to academic details page

GET  /online-admission/academic-details
POST /online-application/academic-details-upload
                                    → Saves to admission_academic_details table
                                      → Status defaults to "pending"

GET  /online-admission/status-check
POST /online-admission/admission-status-check
                                    → Student checks status by application_no + DOB
                                      → Returns: pending / approved / rejected
```

### Admin Flow
```
GET  /admin-login  → POST /admin-verify
  └── Auth::guard('admin')->attempt(...)
      └── Redirect to /admin-dashboard

/admin-dashboard (AdminController@index)
  ├── View all online applications (pending/approved/rejected)
  ├── View all admin-added students
  ├── View all institute students
  ├── Manage website content (landing, campus, notices, courses, videos, partners, members, blogs)
  ├── Add/manage institutes (centers)
  ├── Add/manage departments & courses
  ├── Add/manage syllabus
  ├── Enroll new students (personal + academic + payment details)
  ├── Enroll old students
  ├── Approve/Reject/Delete online & institute admissions
  ├── Enter marks → Generate marksheets (1st/2nd/3rd/4th year)
  ├── Generate certificates
  ├── Generate ID cards
  └── Upload signatures (examination controller, prepared by, checked by)
```

### Institute (Center) Flow
```
GET  /center-login → POST /center-verify
  └── Auth::guard('center')->attempt(...)
      └── Redirect to /institute-dashboard

/institute-dashboard (InstituteController@index)
  ├── Add new students
  ├── Add old students
  ├── Enter marks → Generate marksheets (1st/2nd/3rd/4th year)
  └── View their own students
```

---

## Views Structure

```
resources/views/
├── index.blade.php              ← Public homepage
├── aboutus/                     ← 10 static about-us pages
├── admindashboard/              ← Admin panel views (dashboard, marksheets, certificates, ID card)
├── components/                  ← Reusable Blade components (navbar, footer, modals, forms)
├── error/notfound.blade.php     ← 404 page
├── institute/                   ← Institute panel views
├── login/                       ← 5 login pages (admin, employee, center, student, member)
└── studentsupport/              ← Online admission, status check, student portal
```

---

## File Storage

Files are stored using Laravel's `public` disk → `storage/app/public/`:

| Folder | Contents |
|---|---|
| `studentdetails/` | Profile images, Aadhaar PDFs, academic documents |
| `studentpaymentdetails/` | Payment receipts |
| `landingvideo/` | Homepage video |
| `landingcampus/` | Campus gallery images |
| `landingnotice/` | Notice PDFs |
| `landingcourse/` | Course images |
| `landingyoutubevideos/` | YouTube thumbnail images |
| `landingpartner/` | Partner logos |
| `landingmember/` | Member photos |
| `landingblogs/` | Blog images |
| `admindetails/` | Signature PNG files |

---

## Frontend Assets

- Custom CSS in `frontassets/css/` (multiple stylesheet files)
- Custom fonts in `frontassets/fonts/` (Font Awesome, Ionicons, Themify, etc.)
- Vendor JS libraries in `frontassets/vendors/` (Swiper, Lightgallery, Typed.js, Parallax, etc.)
- Laravel Vite compiles `resources/css/app.css` and `resources/js/app.js`
- All admin/institute interactivity uses **vanilla JS fetch/AJAX** calls to JSON endpoints

---

## Key Notes & Observations

1. **Livewire is installed but not used** — all dynamic UI is plain AJAX + Blade
2. **Employee, Student, Member logins** — routes and views exist but the controller methods are empty (not implemented)
3. **Several models have no corresponding migration** — tables likely created manually in SQLite
4. **Enrollment numbers** are generated with `rand()` — not guaranteed unique, potential collision risk
5. **`password_show` column** in `add_institute` stores plain-text passwords — security concern
6. **No Eloquent relationships** defined on most models except `OnlineApplication → AdmissionAcademicDetails`
7. **`timestamps = false`** on all models — no `created_at`/`updated_at` tracking
8. **Captcha package** (`gregwar/captcha`) is installed but usage not confirmed in controllers
