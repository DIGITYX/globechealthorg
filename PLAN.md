# GlobalHealth — Lead Architect Implementation Plan

> **Date:** June 12, 2026  
> **Author:** Zed AI (Lead Architect Review)  
> **Status:** Living document — tick items as completed

---

## 1. Project Overview

Globe Allied Healthcare Skill Council — a multi-role education management platform with:

| Role | Portal | Purpose |
|---|---|---|
| Admin | `/admin-dashboard` | Full control — students, institutes, content, passout |
| Institute/Centre | `/institute-dashboard` | Add students, entry marks, apply passout |
| Student | Student portal | Check status, download documents |
| Public | `/` (landing page) | Browse courses, apply online |

---

## 2. Current Architecture Snapshot

### Database Tables (39 migrations, all run)

| Domain | Tables |
|---|---|
| Auth | `admins`, `sessions` |
| Landing content | `landing_contents`, `campus_contents`, `notice_contents`, `course_contents`, `youtube_contents`, `placementpartner_contents`, `member_contents`, `blogs_contents`, `testimonial_contents` |
| Students (admin-direct) | `student_personal_details`, `student_academic_details`, `student_academic_pg_details`, `student_online_payments`, `student_offline_payments` |
| Students (online apply) | `online_applications`, `admission_academic_details` |
| Institute students | `institute_student_personal_details`, `oldstudents_fromnew_institute` |
| Old students | `old_students`, `oldstudents_fromnew` |
| Academics | `create_departments`, `create_courses`, `syllabuses`, `timetables`, `academic_sessions`, `academic_years`, `academic_semesters` |
| Marks | `marksheet_submits`, `old_marksheet_submits` |
| Institute | `add_institutes`, `add_signs` |
| Passout | `passout_students` |
| Testimonials | `testimonial_contents` |
| Jobs/Cache | `jobs`, `cache` |

### Passout Student Flow (current)

```
Admin Panel → Passout Students section
  ├── Apply for Passout (admin selects student → POST apply-passout-student)
  ├── Pending Applications (approve / reject)
  ├── Approved Students
  │     ├── Consolidated Marksheet  → /consolidated-marksheet/{enrollment}
  │     ├── Migration Card          → /passout-migration/{enrollment}
  │     ├── Transcript              → /passout-transcript/{enrollment}
  │     └── Certificate             → /passout-certificate/{enrollment}
  └── Rejected Applications

Institute Panel → institute-apply-passout (POST)
  └── Creates PassoutStudent record with status=pending
      └── Admin reviews and approves/rejects
```

### Student Admission Flow (current)

```
Public → /online-admission
  ├── Step 1: Personal details form   → POST online-application-data
  ├── Step 2: Academic details form   → POST upload-academic-details
  └── Step 3: Status check            → /online-admission/status-check

Admin → Admissions section
  ├── View online applications
  ├── Approve / Reject
  └── PDF download → /download-admission-pdf/{applicationNo}
```

---

## 3. Issues & Gaps Found (Full Audit)

### 3.1 Critical Bugs

| # | File | Issue | Priority |
|---|---|---|---|
| C1 | `passout-certificate.blade.php` | `$duration->choose_duration` — `$duration` is set to `$studentData->course` (a string), not the `CreateCourse` model. Will error/show blank. | 🔴 High |
| C2 | `passout-certificate.blade.php` | Sign images use `asset('storage/app/public/...')` — wrong path, should be `asset('storage/...')` | 🔴 High |
| C3 | `marksheet.blade.php` | Student photo uses `url('storage/app/public')` — wrong URL, same bug | 🔴 High |
| C4 | `consolidated-marksheet.blade.php` | `$course` is set to `$studentsprofile->course` (a string field), not a model object. All `$course->xyz` accesses will fail | 🔴 High |
| C5 | `PassoutCertificate()` controller | `$duration = $studentData->course ?? null` — passes string not model. `$duration->choose_duration` will be null | 🔴 High |
| C6 | All passout documents | If `MarksheetSubmit` table has no data for enrollment, `$groupedByYear` is empty — documents render with empty mark tables | 🟡 Medium |
| C7 | `AdminController@ConsolidatedMarksheet` | `$course = $studentsprofile->course ?? null` — wrong. Should fetch `CreateCourse::where('academic_course_name', $studentsprofile->applicant_course)->first()` | 🔴 High |

### 3.2 Missing Features

| # | Feature | Status |
|---|---|---|
| M1 | **Admission Form PDF** | Route & template exist. PDF library (`barryvdh/laravel-dompdf`) may not be installed. Controller `downloadAdmissionPDF()` needs verification. |
| M2 | **Passout student section (frontend)** | No public-facing passout document download for the student themselves |
| M3 | **Institute passout apply flow** | Institute can POST `institute-apply-passout` but there is no UI for it in the institute dashboard |
| M4 | **Consolidated Marksheet content** | Exists but may show blank marks if `marksheet_submits` has no data for that enrollment |
| M5 | **`passout_students` table — document numbers** | `certificate_no`, `migration_no`, `transcript_no` columns — need to verify they exist. Currently used in views as `$passout->certificate_no` etc. |
| M6 | **Frontend: Landing page image/video** | Video: `LandingContents::find(6)` bug — **fixed**. Storage URLs — **fixed**. |
| M7 | **Stats section (landing page)** | Hardcoded `306` numbers — not connected to DB |
| M8 | **Student portal** | `/student-login` exists but no portal dashboard or document download UI for students |

### 3.3 Design Issues

| # | Issue |
|---|---|
| D1 | `passout_students` table column names unknown for `certificate_no`, `migration_no`, `transcript_no` — views reference them but they may not exist in migration |
| D2 | Student type mixing — admin students use `student_personal_details`, institute students use `institute_student_personal_details`, online applicants use `online_applications`. All three are queried separately in passout functions — this is correct but fragile. |
| D3 | Marksheet data stored in `marksheet_submits` — year/semester field is `syllabus_year`. The consolidated marksheet groups by this. Need to verify this column exists and is populated. |

---

## 4. Implementation Plan

### Phase 1 — Fix Critical Bugs (Do First) ✅ / ❌

- [ ] **P1.1** Fix `$course` variable in all passout document controllers — fetch `CreateCourse` model properly
- [ ] **P1.2** Fix sign image URL (`storage/app/public/` → `storage/`) in all passout documents + marksheet
- [ ] **P1.3** Fix student photo URL in `marksheet.blade.php` and `consolidated-marksheet.blade.php`
- [ ] **P1.4** Verify `passout_students` migration has `certificate_no`, `migration_no`, `transcript_no` columns — add if missing
- [ ] **P1.5** Fix `ConsolidatedMarksheet` controller — proper `CreateCourse` fetch

---

### Phase 2 — Admission Form PDF ✅ / ❌

- [ ] **P2.1** Verify `barryvdh/laravel-dompdf` is in `composer.json` — install if not
- [ ] **P2.2** Check `downloadAdmissionPDF()` in `StudentSupportController` — fix if broken
- [ ] **P2.3** Fix `admission-form-pdf.blade.php` — ensure all fields render correctly
- [ ] **P2.4** Add "Download PDF" button on the admission form status page for the student
- [ ] **P2.5** Ensure the button in admin panel also triggers PDF correctly

---

### Phase 3 — Consolidated Marksheet (Full Build) ✅ / ❌

The document already exists as a view + controller. The key task is making it reliable:

- [ ] **P3.1** Fix controller: fetch course details properly from `create_courses` table
- [ ] **P3.2** Fix controller: handle both `student_personal_details` and `institute_student_personal_details` and `online_applications` gracefully with a helper method
- [ ] **P3.3** Fix view: handle empty `$groupedByYear` gracefully (show "No marks found" instead of crash)
- [ ] **P3.4** Fix view: subject code column — currently uses `academic_course_short_name` but `$course` may be null
- [ ] **P3.5** Add Grand Total row calculation — verify CGPA/percentage calculation logic
- [ ] **P3.6** Add print/download button on the passout approved view

---

### Phase 4 — Passout Documents (Migration, Transcript, Certificate) ✅ / ❌

- [ ] **P4.1** Add `certificate_no`, `migration_no`, `transcript_no`, `passout_date` to `passout_students` — migrate if missing
- [ ] **P4.2** Auto-generate document numbers on approval (`cert_no = 'GAHSC-CERT-' + year + '-' + id`)
- [ ] **P4.3** Fix Migration Card — confirm all fields render from correct variables
- [ ] **P4.4** Fix Transcript — verify `$groupedByYear` loop and GPA calculation
- [ ] **P4.5** Fix Certificate — fix `$duration->choose_duration` (wrong variable type)
- [ ] **P4.6** Consolidate the student-lookup logic into a single private helper: `findStudentByEnrollment($enrollmentno)`

---

### Phase 5 — Institute Passout Apply UI ✅ / ❌

- [ ] **P5.1** Add "Apply Passout" button in Institute dashboard for approved students
- [ ] **P5.2** Show student's current passout status (not applied / pending / approved / rejected)
- [ ] **P5.3** Once approved, show "Download Documents" links in institute dashboard

---

### Phase 6 — Student Portal (Document Access) ✅ / ❌

- [ ] **P6.1** Build student login → portal page
- [ ] **P6.2** After login, student sees their status (admitted / passout / rejected)
- [ ] **P6.3** If passout approved → show document download links (Marksheet, Migration, Transcript, Certificate)
- [ ] **P6.4** Add enrollment verification page (public — no login needed)

---

### Phase 7 — Landing Page Remaining Fixes ✅ / ❌

- [ ] **P7.1** Stats counters (306 numbers) — connect to DB (`StudentPersonalDetails::count()`, `CreateCourse::count()`, etc.)
- [ ] **P7.2** Blog section "View more" — needs a blog listing page

---

## 5. File-by-File Fix Reference

### `app/Http/Controllers/AdminController.php`

```
ConsolidatedMarksheet()     → Fix $course lookup
PassoutMigrationCard()      → Fix $course lookup
PassoutTranscriptCard()     → Fix $course lookup
PassoutCertificate()        → Fix $duration (was $course string)
All 4 functions             → Extract findStudentByEnrollment() helper
```

### `resources/views/admindashboard/consolidated-marksheet.blade.php`

```
Line ~30  : Student photo URL   → asset('storage/...') not asset('storage/app/public/...')
Line ~50  : $course->academic_course_short_name → guard against null
Line ~80  : $groupedByYear loop → add @forelse empty state
```

### `resources/views/admindashboard/passout-certificate.blade.php`

```
$duration->choose_duration   → fix variable
Sign image URLs              → fix to asset('storage/...')
```

### `resources/views/admindashboard/marksheet.blade.php`

```
Student photo URL            → fix to asset('storage/...')
```

### `resources/views/studentsupport/admission-form-pdf.blade.php`

```
Verify all $application fields match OnlineApplication model columns
```

---

## 6. Helper Method Design

To avoid repeating the 3-table student lookup across 4+ controller methods:

```php
// In AdminController (private)
private function findStudentByEnrollment(string $enrollmentNo): mixed
{
    return StudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
        ?? InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollmentNo)->first()
        ?? OnlineApplication::where('online_applicant_enrollment_no', $enrollmentNo)->first();
}

private function findCourseByName(string $courseName): mixed
{
    return CreateCourse::where('academic_course_name', $courseName)->first();
}
```

---

## 7. Document Number Generation Design

On `approvePassoutStudent()`:

```php
$passout->certificate_no = 'GAHSC-CERT-' . date('Y') . '-' . str_pad($passout->id, 5, '0', STR_PAD_LEFT);
$passout->migration_no   = 'GAHSC-MIG-'  . date('Y') . '-' . str_pad($passout->id, 5, '0', STR_PAD_LEFT);
$passout->transcript_no  = 'GAHSC-TRN-'  . date('Y') . '-' . str_pad($passout->id, 5, '0', STR_PAD_LEFT);
$passout->passout_date   = now()->toDateString();
$passout->save();
```

---

## 8. Passout Flow Diagram

```
Student completes all year/semester marks
           ↓
    Institute/Admin applies for passout
    (POST /institute-apply-passout OR admin panel)
           ↓
    PassoutStudent record created → status: pending
           ↓
    Admin reviews in "Pending Applications"
           ↓
    APPROVE → status: approved
              passout_date = today
              certificate_no, migration_no, transcript_no auto-generated
              ↓
    Documents available:
    ├── Consolidated Marksheet  (all years combined)
    ├── Migration Card
    ├── Transcript
    └── Certificate
           ↓
    REJECT  → status: rejected, reason stored
```

---

## 9. Admission PDF Flow Diagram

```
Student fills online admission form (/online-admission)
          ↓
Step 1: Personal details → saved to online_applications
Step 2: Academic details → saved to admission_academic_details
          ↓
Submission complete → application_no generated
          ↓
Admin sees in dashboard → Approve / Reject
          ↓
Student checks status → /online-admission/status-check
          ↓
If approved → Download PDF button → /download-admission-pdf/{applicationNo}
                                          ↓
                               DomPDF generates admission-form-pdf.blade.php
```

---

## 10. Execution Order (Recommended)

```
1. Phase 1 (Critical bugs)           ← Start here, unblocks all documents
2. Phase 2 (Admission PDF)           ← Quick win, already mostly built
3. Phase 4 (Passout document fixes)  ← Depends on Phase 1
4. Phase 3 (Consolidated Marksheet)  ← Depends on Phase 1
5. Phase 5 (Institute passout UI)    ← Depends on Phase 4
6. Phase 6 (Student portal)          ← Depends on Phase 4
7. Phase 7 (Landing page stats)      ← Independent, low risk
```

---

*This document should be updated as each phase is completed.*
What's in `PLAN.md`

### What I found after reading the full project

**7 Critical bugs identified:**
- `$course` variable in 4 passout controller methods is set to a plain string, not the `CreateCourse` model — every `$course->xyz` call in the views will fail or return null
- Sign image URLs use the wrong path `storage/app/public/` instead of `storage/` across all passout documents and marksheets  
- Student photo URLs have the same wrong path in `marksheet.blade.php`
- `$duration->choose_duration` in the certificate view will crash because `$duration` is assigned a string, not a model

**8 missing features** including: student portal with document download, institute passout UI, landing page stats connected to DB, admission PDF verification

**Architecture decisions documented:**
- `findStudentByEnrollment()` helper method to stop repeating the 3-table lookup (StudentPersonalDetails / InstituteStudentPersonalDetails / OnlineApplication) across 4+ functions
- Auto-generate document numbers on passout approval with format `GAHSC-CERT-2026-00001`
- Two full flow diagrams (passout documents + admission PDF)

### Recommended execution order

```
Phase 1 → Phase 2 → Phase 4 → Phase 3 → Phase 5 → Phase 6 → Phase 7
(Critical)  (PDF)   (Docs)   (Marksheet) (Institute) (Student) (Landing)