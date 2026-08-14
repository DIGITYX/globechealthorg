# Old Student Integration — Legacy Data Migration & Flow Documentation

> Status: **IMPLEMENTED (local DB)** — migrations + import commands built and run; badge/filter UI in place.
>
> Verified local result: **34** legacy students imported as approved · **58** approved semesters
> (1st/2nd year) · **310** subject rows · **368** raw archive rows. (Only 1st & 2nd year had data in
> the source SQL files — 3rd–6th are empty.)
>
> Note: 7 semesters belong to marksheet-only enrollments (e.g. R205117098) that have marksheet data
> but no student record — they appear in admin marksheet lists with blank names. Harmless data archive.
>
> Applies to the **34 legacy students** from `clg_admission_old` and the **12 legacy marksheet tables**
> (`clg_old_marksheet_data_*` / `clg_old_marksheet_detail_*`, 1st–6th year).
> The **762-student section** (`clg_certificate` + `clg_online_verification`) is **out of scope and will NOT be touched**.

---

## 1. Purpose

The `clg_admission_old` table (43 rows, **34 with enrollment numbers**, all belonging to
SMEG Edulabs / center code `RAHSC/KL/101`) was imported from another project. These students:

- must be **stored in this project and follow this project's flow** (approval, marks entry,
  marksheet review, result, downloads), and
- carry **old data that cannot be removed** (their admission record + year-wise marksheets).

This document explains how they are integrated, how new admissions coexist with them, and —
most importantly — the **test-data → clean → re-import → production** workflow.

---

## 2. Scope

### In scope (this feature)
| Data | Source | Size |
|---|---|---|
| Legacy students | `clg_admission_old` (root SQL: `clg_admission_old.sql`) | 34 with enrollment no. |
| Legacy marksheets (year-wise) | `clg_old_marksheet_data_first…sixth.sql` + `clg_old_marksheet_detail_first…sixth.sql` | 12 files |
| UI display (admin + institute) | Legacy badge + All/New/Legacy filter | — |

### Out of scope (NOT touched)
- `clg_certificate` / `clg_online_verification` (**762-student** views) — admin "old students view - old",
  institute "old students view" tab.
- Admin "old students view - new" (existing raw `clg_admission_old` browser — stays as is).
- All other existing admission / marksheet / passout flows.

---

## 3. Architecture — where the data lives after integration

The project's old-student machinery works on **two flow tables** plus marksheet tables.
After integration, legacy students and new admissions share the **same tables** — one system, no parallel code.

### 3.1 Students
| Table | Who writes | Status |
|---|---|---|
| `oldstudents_fromnew` | Admin adds an old student directly (`OldStudentAdmission`) | `approved` immediately |
| `oldstudents_fromnew_institute` | Institute submits (`InstituteOldStudentAdmission`) → admin approves/rejects | `pending` → `approved` / `rejected` |
| `oldstudents_fromnew_institute` | **NEW: the 34 legacy students (imported)** | `approved` (pre-approved) |

**Back-link (never lose old data):** migration adds column
`oldstudents_fromnew_institute.legacy_clg_admission_id` (nullable, indexed)
→ points to the source `clg_admission_old.id`. Imported rows are therefore always identifiable.

### 3.2 Marksheets
| Table | Role |
|---|---|
| `old_marksheet_semesters` | One row per student + year, `syllabus_year = "1st Year"…"6th Year"`, `marksheet_status` (pending/saved/submitted/approved/rejected) |
| `old_marksheet_submits` | One row per subject (theory/practical marks, max marks, result, grade) |
| `legacy_marksheet_data` | **NEW archive table** — raw JSON copy of **every** imported legacy marksheet row (insurance), keyed per row via `row_key` |

> The 12 legacy SQL files are the **canonical source**. They are imported **once** into the project tables
> (marked `approved`). All **new admissions save their marks into the same project tables** via the existing
> flow — nothing new is ever written into the 12 legacy tables.

---

## 4. Field mapping

### 4.1 `clg_admission_old` → `oldstudents_fromnew_institute`
| Legacy (`clg_admission_old`) | Project (`oldstudents_fromnew_institute`) |
|---|---|
| `name` (fallback `student_name`) | `old_name` |
| `father_name` | `old_fathername` |
| `mother_name` | `old_mothername` |
| `email_id` | `old_email` |
| `mobile_no` | `old_mobile_number` |
| `aadhaar_number` | `old_aadhaar_no` |
| `caste` | `old_caste` |
| `gender` | `old_gender` |
| `religion` | `old_religion` |
| `blood` | `old_blood_grp` |
| `challenged` | `old_physicallychallenged` |
| `departmentName` (fallback `department`) | `old_course_department` |
| `courseName` (fallback `course`) | `old_course` |
| `session` (fallback `session_session`) | `old_session` |
| `months` | `old_months` |
| `nationality` | `old_nationality` |
| `center_name` | `old_centre` (="SMEG EDULABS") |
| `dob` | `old_dob` |
| `profile_image` (fallback `profile`) | `old_profile_img` |
| `adhaar_pdf` | `old_aadhaar_img` |
| `present_address` / `states` / `pin` | `old_city` / `old_state` / `old_zip` (best-effort) |
| `serial_no` | `serial_no` |
| `admission_no` | `bar_code` |
| `enrollment_number` | `enrollment_no` (kept as-is, unique) |
| — (generated) | `application_no` (random bigint), `password` (generated) |
| `status` | `approved` (pre-approved) |
| `id` | `legacy_clg_admission_id` (back-link) |

### 4.2 Legacy marksheets → project tables (per year, 1st…6th)
| Legacy detail row | Project `old_marksheet_submits` |
|---|---|
| `enrollment_number` | `enrollment_no` |
| table suffix (`first`…`sixth`) | `syllabus_year` = "1st Year"…"6th Year" |
| `subject` | `subject_name` |
| `theory_maximum_marks` / `practical_maximum_marks` | `theory_max_marks` / `practical_max_marks` |
| `theory_marks` / `practical_marks` / `total_marks` | same |
| `result` / `grade` / `grade_point` | same |
| `exam_date` | `exam_held_date` |

| Legacy header row (`data_*`) | Project `old_marksheet_semesters` |
|---|---|
| `enrollment_number` | `enrollment_no` |
| table suffix | `syllabus_year` / `semester_label` |
| — | `marksheet_status` = `approved` |
| `marksheet_date` | `exam_held_date`, `date_of_issue` |
| `serial_no` / `barcode_serial_no` | `serial_no` / `bar_code` (via submit rows where applicable) |

| Any legacy row | `legacy_marksheet_data` (archive) |
|---|---|
| all raw columns | `raw_json` (json_encode) + `source_table` + `enrollment_no` + `syllabus_year` |

> Legacy header fields with no project column (`final_percentage`, `grand_grade_point`,
> `grand_full_marks`, etc.) are **preserved in `legacy_marksheet_data` and in the SQL files** — nothing is lost.

---

## 5. Files that will change / be created

| File | Type | Purpose |
|---|---|---|
| `database/migrations/xxxx_add_legacy_clg_admission_id_to_oldstudents_fromnew_institute_table.php` | migration | Back-link column |
| `database/migrations/xxxx_create_legacy_marksheet_data_table.php` | migration | Raw archive table |
| `app/Console/Commands/ImportClgOldAdmissions.php` | command | `clg:import-old-admissions` |
| `app/Console/Commands/ImportClgOldMarksheets.php` | command | `clg:import-old-marksheets` |
| `app/Http/Controllers/InstituteController.php` | edit | Expose `legacy_clg_admission_id` in approved-list API (badge/filter) |
| `app/Http/Controllers/AdminController.php` | edit | Same for admin "admission approved" |
| `resources/views/institute/dashboard.blade.php` + JS | edit | "Legacy" badge + All/New/Legacy filter in Approved tab |
| `resources/views/admindashboard/dashboard.blade.php` + JS | edit | "Legacy" badge + filter in admission-approved list |
| `database/migrations/2026_08_06_000004_add_row_key_to_legacy_marksheet_data_table.php` | migration | Archive keyed per raw row (was one row per student+year) |
| `OLD_STUDENT_INTEGRATION.md` | doc | This document |

---

## 6. User-facing flow after integration (summary)

### Institute panel
- **old site old student view → Approved**: shows the 34 legacy students (badge **Legacy**)
  **together with** new approved admissions. Filter: All / New / Legacy.
- **old marks entry**: the 34 appear (approved) → marks can be entered for new years via the existing UI.
- **old result**: shows the 34 with their imported year-wise marksheets (1st–6th, approved).
- **old students admission**: unchanged — new admissions go `pending` → admin approves → appear here as **New**.

### Admin panel
- **admission approved**: shows the 34 (badge **Legacy**) alongside workflow-approved students.
- **old marksheet pending / approved**: imported legacy semesters appear as `approved`; new submissions flow as today.
- **old students view - new**: unchanged raw `clg_admission_old` browser (34 students).
- **old students view - old / 762 section**: untouched.

### New admission under this menu (unchanged behavior)
> Institute form → `oldstudents_fromnew_institute` (`pending`) → admin Approve (wallet debit +
> enrollment no) → `approved` → marks entry → admin marksheet approval → old result.
> The 34 simply enter this pipeline **pre-approved**.

---

## 7. Command reference

### `php artisan clg:import-old-admissions`
Imports the 34 `clg_admission_old` students into `oldstudents_fromnew_institute` as approved.

| Flag | Effect |
|---|---|
| *(none)* | Import (skips rows already imported — idempotent) |
| `--dry-run` | Show what would be imported/cleaned without writing |
| `--clean` | **Delete previously imported students** (`legacy_clg_admission_id IS NOT NULL`), then re-import fresh from SQL |

### `php artisan clg:import-old-marksheets`
Parses the 12 SQL files and writes into `old_marksheet_semesters`, `old_marksheet_submits`,
and the `legacy_marksheet_data` archive.

| Flag | Effect |
|---|---|
| *(none)* | Import (skips existing semester/subject rows — idempotent) |
| `--dry-run` | Show counts without writing |
| `--clean` | **Delete legacy marksheet data** (semesters + submits for legacy enrollment set + all `legacy_marksheet_data` rows), then re-import fresh |

Both commands are safe to re-run any number of times — they never duplicate.

Local run results (2026-08-06): `clg:import-old-admissions` → 34 imported (idempotent on re-run);
`clg:import-old-marksheets` → 58 semesters, 310 subjects, 368 archived rows.

---

## 8. ⭐ Test → Clean → Re-import → Production (the workflow you asked for)

The **root SQL files are the canonical source of truth**. The local DB is disposable for testing;
production gets only the real data. Exact procedure:

### Step 1 — Build & migrate (local)
```bash
php artisan migrate
composer dump-autoload          # new classes
```

### Step 2 — Import real data (local)
```bash
php artisan clg:import-old-admissions --dry-run   # preview
php artisan clg:import-old-admissions             # import the 34 students
php artisan clg:import-old-marksheets --dry-run   # preview
php artisan clg:import-old-marksheets             # import year-wise marksheets
```

### Step 3 — Add DUMMY / TEST data (local only)
- Create dummy students through the **institute UI** (`old students admission` → approve via admin)
  or the **admin UI** (`old students admission`) — this also tests the real flow.
- Enter dummy marks through **old marks entry** / **old result** as needed.
- The 34 legacy rows + their marksheets are also visible while testing.

> Anything you add manually is **dummy data** — it must NOT reach production.

### Step 4 — CLEAN (before the production dump)
```bash
# 1) Remove the imported legacy students + re-import them fresh (removes any edits made during testing)
php artisan clg:import-old-admissions --clean

# 2) Remove legacy marksheet rows + archive, then re-import fresh
php artisan clg:import-old-marksheets --clean

# 3) Remove DUMMY students and their marksheets (everything NOT marked legacy)
php artisan tinker
```
```php
// In tinker — delete dummy (non-legacy) old students and their marksheet rows
$dummyEnrollments = DB::table('oldstudents_fromnew_institute')
    ->whereNull('legacy_clg_admission_id')
    ->pluck('enrollment_no');

DB::table('old_marksheet_submits')->whereIn('enrollment_no', $dummyEnrollments)->delete();
DB::table('old_marksheet_semesters')->whereIn('enrollment_no', $dummyEnrollments)->delete();
DB::table('oldstudents_fromnew_institute')->whereNull('legacy_clg_admission_id')->delete();
DB::table('oldstudents_fromnew')->delete(); // admin-side dummy old students (table is empty in production flow)
```
> ⚠️ Run this only on the **local test DB**. Verify counts before dumping:
> ```bash
> php artisan tinker --execute="echo 'legacy students: ' . DB::table('oldstudents_fromnew_institute')->whereNotNull('legacy_clg_admission_id')->count(), PHP_EOL; echo 'legacy semesters: ' . DB::table('old_marksheet_semesters')->count(), PHP_EOL;"
> ```
> Expected after clean + re-import: **34 legacy students, N approved semesters, 0 dummy rows**.

### Step 5 — Re-import real data (Step 2 again, if you want an even fresher copy)
```bash
php artisan clg:import-old-admissions
php artisan clg:import-old-marksheets
```

### Step 6 — Dump & upload to production
```bash
# Local dump (adjust credentials/host as needed)
mysqldump -u root -p globalc > production_upload.sql

# On production server: import
mysql -u USER -p DBNAME < production_upload.sql
```
On production afterwards (first deploy only):
```bash
php artisan migrate --force
composer dump-autoload -o
```
> Since the dump already contains the imported data, the import commands do **not** need to be
> re-run on production — they exist for local maintenance and future re-imports.

---

---

## 9b. Student 22-26 marksheets (the `clg_new_marksheet_*` files)

The **22-26 batch** gets the same marksheet machinery as the old-student module, but
kept in separate tables (like the 22-26 admission tables):

| Table | Role |
|---|---|
| `old_marksheet_semesters_22_26` | One row per 22-26 student + year, `marksheet_status` (pending/saved/submitted/approved/rejected) |
| `old_marksheet_submits_22_26` | One row per subject (theory/practical marks, max marks, result, grade) |
| `legacy_marksheet_data_22_26` | Raw JSON archive of every imported row (insurance, keyed per row) |

Source files (project root): `clg_new_marksheet.sql` (student header — name/father/course
per enrolment) + `clg_new_marksheet_data_first…sixth.sql` + `clg_new_marksheet_detail_first…sixth.sql`.
The master `clg_new_marksheet_data.sql` / `clg_new_marksheet_detail.sql` files are empty
(structure only) and are not imported. Only 1st–4th year contain data.

### `php artisan clg:import-new-marksheets`

Parses the 12 year-wise SQL files (+ the header file) into `old_marksheet_semesters_22_26`,
`old_marksheet_submits_22_26` and the `legacy_marksheet_data_22_26` archive — all imported
semesters are marked **approved**. Student names come from `oldstudents_fromnew_institute_22_26`
by enrollment no (falling back to the `clg_new_marksheet` header rows).

| Flag | Effect |
|---|---|
| *(none)* | Import (idempotent — re-running never duplicates) |
| `--dry-run` | Show counts without writing |
| `--clean` | Delete the imported 22-26 legacy marksheet rows + archive, then re-import fresh |

Verified local result (2026-08-12): **1367 approved semesters, 8440 subject rows,
9815 archived rows** (1st–4th year; 5th/6th files are empty). 45 marksheet-only
enrollments have no student record (harmless, same as the old import).

Institute flow: `Old Student 22-26` group → **marks entry** (students with pending
semesters) / **results** (approved semester marksheets). Admin flow: `Student 22-26`
→ **marksheet pending / marksheet approved** with approve/reject + auto-approve marks
entry, mirroring the old-student module end to end.

---

## 9. Rollback / safety

| Situation | Action |
|---|---|
| Import ran twice | No duplicates (idempotent by enrollment_no / unique keys) |
| Wrong data imported | `php artisan clg:import-old-admissions --clean` (+ `--clean` on marksheets), then re-import |
| Need to abort mid-test | Run the Step-4 cleanup; DB returns to pre-feature state except migrations |
| Production has issues | Keep the SQL files in root (archive) + `legacy_marksheet_data` rows — data is recoverable |

---

## 10. Decisions locked (owner-approved)

1. **Display:** 34 legacy students merged into the approved list with a **"Legacy" badge + All/New/Legacy filter**
   on both admin and institute sides. (Not fully separate.)
2. **Marksheet storage:** the 12 tables are imported **once** into project tables
   (`old_marksheet_semesters` + `old_marksheet_submits`); new admissions keep saving into the same tables.
3. **Archive insurance:** yes — `legacy_marksheet_data` table stores raw JSON of every imported row.
4. **762-student section (`clg_certificate`) is untouched.**
