# Marksheet System — Complete Flow Documentation

## Table of Contents

1. [Core Entities & Tables](#1-core-entities--tables)
2. [Course Start Date Calculation (Session + Batch)](#2-course-start-date-calculation-session--batch)
3. [Semester Timeline Validation](#3-semester-timeline-validation)
4. [Institute Flow: Marks Entry](#4-institute-flow-marks-entry)
5. [Institute Flow: Download / View Result](#5-institute-flow-download--view-result)
6. [Admin Flow: Approve / Reject](#6-admin-flow-approve--reject)
7. [Edge Cases](#7-edge-cases)
8. [Step-by-Step Walkthrough](#8-step-by-step-walkthrough)
9. [Database Schema](#9-database-schema)

---

## 1. Core Entities & Tables

### `academic_sessions`
Defines academic year windows. Every session has its own start/end dates independent of calendar year.

| Column | Example | Meaning |
|--------|---------|---------|
| `session_name` | `"2026-27"` | Display label |
| `start_date` | `2026-07-01` | When this session begins |
| `end_date` | `2027-07-03` | When this session ends |

### `create_courses`
Defines course structure.

| Column | Example | Meaning |
|--------|---------|---------|
| `academic_course_name` | `"B.Sc"` | Course name |
| `choose_duration` | `"2 Years"` or `"1 Month"` | Total duration |
| `choose_sem_or_year` | `"Semester"` or `"Year"` | Division type |
| `choose_sem_or_year_count` | `"4"` | Number of divisions |

### `syllabus`
Defines subjects grouped by semester/year for each course.

| Column | Example | Meaning |
|--------|---------|---------|
| `course` | `"B.Sc"` | FK to course name |
| `semester` | `"Semester 1"` | Grouping key |
| `year` | `"Year 1"` | Alternative grouping |
| `subject_name` | `"Anatomy"` | Subject |
| `theory_max_marks` | `100` | Max theory marks |
| `practical_max_marks` | `50` | Max practical marks |

### `marksheet_submits`
Stores one row per subject per student per semester.

| Column | Example | Meaning |
|--------|---------|---------|
| `enrollment_no` | `"G123456"` | Student identifier |
| `syllabus_year` | `"Semester 1"` | Which semester this subject belongs to |
| `subject_name` | `"Anatomy"` | Subject |
| `theory_marks` | `75` | Marks obtained |
| `exam_held_date` | `"06/2026"` | Set on admin approval |
| `date_of_issue` | `"2026-06-25"` | Set on admin approval |

### `marksheet_semesters` (NEW — per-semester status)
Tracks status of EACH semester independently for institute students.

| Column | Example | Meaning |
|--------|---------|---------|
| `enrollment_no` | `"G123456"` | Student |
| `syllabus_year` | `"Semester 1"` | Which semester |
| `marksheet_status` | `"saved"` | pending/saved/submitted/approved/rejected |
| `submitted_at` | `2026-07-15 10:30:00` | When institute submitted |
| `exam_held_id` | `5` | Which exam_held record was used on approval |
| `exam_held_date` | `"06/2026"` | Copied from exam_held on approval |
| `date_of_issue` | `2026-06-25` | Copied from exam_held on approval |

### `exam_helds`
Defines official exam held records (created by admin).

| Column | Example | Meaning |
|--------|---------|---------|
| `department` | `"Health Science"` | |
| `course` | `"B.Sc"` | |
| `session` | `"2026-27"` | |
| `year` | `"Year 1"` | Optional match |
| `semester` | `"Semester 1"` | Optional match |
| `batch` | `"January"` | |
| `exam_held` | `"06/2026"` | mm/yyyy format |
| `date_of_publication` | `2026-06-20` | |
| `date_of_issue` | `2026-06-25` | |

---

## 2. Course Start Date Calculation (Session + Batch)

This is the **most critical logic** in the marksheet system. The function `calculateCourseStartDate()` in `InstituteController` determines when a student's course actually began.

### The Rule

```
Take the SESSION's start_date → compare with BATCH month.

If batch month >= session start month:
    → Start = batch month of the SAME year as session start

If batch month < session start month:
    → Start = batch month of the NEXT year
```

### Examples

#### Example 1: Session starts July, batch July
```
Session 2026-27 → start_date = 2026-07-01 (July)
Batch: "July" (month 7)
7 >= 7 → same year
→ Course start = July 1, 2026
```

#### Example 2: Session starts July, batch January
```
Session 2026-27 → start_date = 2026-07-01 (July)
Batch: "January" (month 1)
1 < 7 → next year
→ Course start = January 1, 2027
```

#### Example 3: Session starts April, batch January
```
Session 2026-27 → start_date = 2026-04-01 (April)
Batch: "January" (month 1)
1 < 4 → next year
→ Course start = January 1, 2027
```

#### Example 4: Session starts April, batch June
```
Session 2026-27 → start_date = 2026-04-01 (April)
Batch: "June" (month 6)
6 >= 4 → same year
→ Course start = June 1, 2026
```

#### Example 5: Session starts April, batch December
```
Session 2026-27 → start_date = 2026-04-01 (April)
Batch: "December" (month 12)
12 >= 4 → same year
→ Course start = December 1, 2026
```

### Visual Timeline

```
Session:  |___________________ 2026-07-01 ——— 2027-07-03 ___________________|
                            
Batch Jan:                  ←──── Jan 2027 ────→ (next year, month 1 < 7)
Batch Jul:  ←── Jul 2026 ──→ (same year, month 7 >= 7)
Batch Mar:                  ←── Mar 2027 ──→ (next year, month 3 < 7)
Batch Sep:  ←──── Sep 2026 ────→ (same year, month 9 >= 7)
```

---

## 3. Semester Timeline Validation

### Purpose
Prevent institutes from submitting marksheets for semesters that haven't been completed yet based on the course timeline.

### How It Works

```
1. Get course start date (from session + batch — see Section 2)
2. Parse course duration into total months
   "1 Month"  → 1 month
   "6 Months" → 6 months
   "1 Year"   → 12 months
   "2 Years"  → 24 months
3. Divide by semester count → months per semester
4. Calculate end date for each semester:
   Sem N end = startDate + (N * monthsPerSem)
5. Compare now() against semester end date:
   now() >= end date → ALLOW submission
   now() <  end date → BLOCK submission
```

### Walkthrough Examples

#### Case A: 2-Year course, 4 semesters, July batch, session starts July
```
Course start: July 2026
Duration: 24 months
Per sem: 24/4 = 6 months

Sem 1: Jul 2026 – Dec 2026 → end Jan 2027 → can submit from Jan 2027
Sem 2: Jul 2026 – Jun 2027 → end Jul 2027 → can submit from Jul 2027
Sem 3: Jul 2026 – Dec 2027 → end Jan 2028 → can submit from Jan 2028
Sem 4: Jul 2026 – Jun 2028 → end Jul 2028 → can submit from Jul 2028
```

#### Case B: 2-Year course, 4 semesters, January batch, session starts July
```
Course start: January 2027 (batch Jan < session Jul → next year)
Duration: 24 months
Per sem: 24/4 = 6 months

Sem 1: Jan 2027 – Jun 2027 → end Jul 2027 → can submit from Jul 2027
Sem 2: Jan 2027 – Dec 2027 → end Jan 2028 → can submit from Jan 2028
Sem 3: Jan 2027 – Jun 2028 → end Jul 2028 → can submit from Jul 2028
Sem 4: Jan 2027 – Dec 2028 → end Jan 2029 → can submit from Jan 2029
```

#### Case C: 1-Month course, 1 semester, March batch, session starts July
```
Course start: March 2027 (batch Mar < session Jul → next year)
Duration: 1 month
Per sem: 1/1 = 1 month

Sem 1: Mar 2027 – Mar 2027 → end Apr 2027 → can submit from Apr 2027
```

#### Case D: 6-Month course, 1 semester, June batch, session starts April
```
Session 2026-27 → start April 2026
Batch June (month 6) >= April (month 4) → same year
Course start: June 2026
Duration: 6 months
Per sem: 6/1 = 6 months

Sem 1: Jun 2026 – Nov 2026 → end Dec 2026 → can submit from Dec 2026
```

### What `now()` Means

`now()` is the **PHP server's current datetime** (`Carbon\Carbon::now()`), using the timezone configured in `config/app.php`. This is typically set to `Asia/Kolkata` (IST).

### Fallback Behavior

If ANY part of the timeline calculation fails (e.g., missing session record, unparseable month, no syllabus data), the system **allows submission by default** (`can_submit = true`). The validation only blocks when it can confidently determine that the semester end date hasn't been reached.

---

## 4. Institute Flow: Marks Entry

### Step 1: Navigate to Marks Entry
- Institute clicks **"Marks Entry"** tab in the sidebar
- Table shows all approved students with per-semester status badges:
  - **Pending** (gray) — No marks entered for this semester yet
  - **Saved** (blue) — Marks saved locally, NOT sent to admin
  - **Submitted** (orange) — Awaiting admin review
  - **Approved** (green) — Admin approved with exam held dates
  - **Rejected** (red) — Admin rejected, reason available on hover

### Step 2: Open Marksheet Edit Page
- Click the action (file invoice) icon → opens `/edit-marksheet-institute/{enrollmentNo}`
- Page shows ALL semesters for the course simultaneously, each as a card

### Step 3: Enter Marks Per Semester
- Each semester card has a table of subjects + marks fields
- **Theory marks** and **Practical marks** are editable
- **Total**, **Grade**, **Grade Point**, **Result** are auto-calculated via JavaScript:
  - ≥90% → A+, 10 GP
  - ≥80% → A, 9 GP
  - ≥70% → B+, 8 GP
  - ≥60% → B, 7 GP
  - ≥50% → C, 6 GP
  - <50% → F, 0 GP (Fail)

### Step 4: Save Semester (No Approval Sent)
- Click **"Save [Semester Name]"** button
- AJAX POST to `/institute/marksheet/semester/save`
- Payload: `{ enrollment_no, syllabus_year, subjects: [...], marks: [...] }`
- Backend:
  1. Saves/updates `marksheet_submits` rows for this enrollment + syllabus_year
  2. Creates or updates `marksheet_semesters` row → `status = 'saved'`
- Status badge changes: **Pending → Saved**
- **Admin receives NO notification** — marks are stored locally only

### Step 5: Submit for Approval (Per Semester)
- Click **"Send for Approval"** button (only available when status is `saved`)
- Confirmation dialog appears
- AJAX POST to `/institute/marksheet/semester/submit`
- Backend validates:
  1. ✅ `marksheet_semester` exists with status `saved`
  2. ✅ At least one subject has marks entered
  3. ✅ Course timeline check passes (see Section 3)
- If all pass: `status = 'submitted'`, `submitted_at = now()`
- **Institute can no longer edit** this semester's marks until admin responds
- Admin sees this in **Marksheet Pending** section

### Step 6: Handle Admin Response

#### If Approved:
- Status changes to **Approved** (green)
- Exam held date & issue date appear
- **"View Marksheet"** button appears — opens the approved marksheet
- No further edits possible

#### If Rejected:
- Status changes to **Rejected** (red)
- Rejection reason shown as tooltip
- Both **Save** and **Send for Approval** buttons re-appear
- Institute can edit marks and resubmit
- Re-submission follows the same flow (Step 4 → 5)

---

## 5. Institute Flow: Download / View Result

### What Institute Sees
The **Download** tab shows one row per approved student. The "Semester Marksheets" column displays **one button per semester** that has marks entered:

| Semesters with marks | Buttons shown |
|---------------------|---------------|
| Semester 1 only | `[View Result — Semester 1]` |
| Semester 1 + 2 | `[View Result — Semester 1]` `[View Result — Semester 2]` |
| All 4 semesters | `[View Result — Semester 1]` `[View Result — Semester 2]` `[View Result — Semester 3]` `[View Result — Semester 4]` |

### Button Behavior
- **Hover tooltip:** "STATEMENT OF MARKS — Semester N"
- **Color coding:**
  - Green border: Approved
  - Orange border: Submitted (preview available)
  - Blue border: Saved (preview available)
  - Gray (disabled): No marks or locked

### Marksheet View Page
Shows "STATEMENT OF MARKS" with:
- Student info header
- Subject-wise marks table
- **Exam Held:** Shows date if approved, "Pending Approval" otherwise
- **Date of Issue:** Shows date if approved, "Pending Approval" otherwise
- Print button

---

## 6. Admin Flow: Approve / Reject

### Step 1: View Pending Marksheets
- Admin navigates to **Academics → Institute → Marksheet Pending**
- Table shows **per-semester rows** (not per-student)
- One student can appear multiple times (one row per submitted semester)

### Step 2: Review
- Click **👁️** (View) → opens semester-specific marksheet in new tab
- Shows all marks, current status, submission timestamp

### Step 3: Approve
- Click **✅** → opens **Approve Semester Modal**
- Modal shows filtered **Exam Held records** matching:
  ```
  WHERE department = student's department
    AND course = student's course
    AND session = student's session
    AND batch = student's batch month
    AND (year = syllabus_year OR semester = syllabus_year)
  ```
- Admin selects the correct Exam Held record
- On confirm:
  1. `marksheet_semester.status = 'approved'`, `approved_at = now()`
  2. `marksheet_semester.exam_held_date` copied from `exam_held`
  3. `marksheet_semester.date_of_issue` copied from `exam_held`
  4. ALL `marksheet_submits` rows for this enrollment + semester updated:
     - `exam_held_date = exam_held.exam_held`
     - `date_of_issue = exam_held.date_of_issue`
     - `main_examheld = exam_held.exam_held`
     - `main_dateofissue = exam_held.date_of_issue`

### Step 4: Reject
- Click **❌** → opens **Reject Semester Modal**
- Admin enters rejection reason (min 5 characters)
- On confirm: `marksheet_semester.status = 'rejected'`, `rejected_reason = saved`

---

## 7. Edge Cases

### 7.1 Session & Batch Combinations

| # | Scenario | Course Start | Duration Calc | Behavior |
|---|----------|-------------|---------------|----------|
| 1 | Session starts Jul, batch Jul | Jul 2026 | Normal | Correct |
| 2 | Session starts Jul, batch Jan | Jan 2027 | Pushed to next year | Correct |
| 3 | Session starts Jul, batch Dec | Dec 2026 | Same year (12>=7) | Correct |
| 4 | Session starts Jan, batch Jul | Jul 2026 | Same year (7>=1) | Correct |
| 5 | Session starts Jan, batch Jan | Jan 2026 | Same year (1>=1) | Correct |
| 6 | Session starts Apr, batch Mar | Mar 2027 | Next year (3<4) | Correct |
| 7 | No session record found | Fallback | Submission allowed | Fallback |
| 8 | Session has no start_date | Fallback | Submission allowed | Fallback |
| 9 | Batch month is empty string | Fallback to Jan | Jan 2026 | Fallback |
| 10 | Batch month is invalid text | Fallback to Jan | Jan 2026 | Fallback |

### 7.2 Course Duration Edge Cases

| # | Scenario | Duration Parse | Behavior |
|---|----------|---------------|----------|
| 1 | "2 Years" | 24 months | Correct |
| 2 | "1 Year" | 12 months | Correct |
| 3 | "6 Months" | 6 months | Correct |
| 4 | "1 Month" | 1 month | Correct |
| 5 | "3 Months" | 3 months | Correct |
| 6 | Empty/null/not matching regex | Fallback to 12 months | Fallback |
| 7 | "2.5 Years" (decimal) | Regex doesn't match decimal, falls back to 12 | Fallback |

### 7.3 Semester Index Edge Cases

| # | Scenario | Index Resolution | Behavior |
|---|----------|-----------------|----------|
| 1 | syllabus_year "Semester 1" matches syllabus.semester "Semester 1" | Index 0 | Correct |
| 2 | syllabus_year "Semester 1" BUT syllabus stores semester as "1" | No exact match → tries number extraction → gets `1` → index 0 | Correct |
| 3 | syllabus_year "Semester 1" with no matching syllabus records at all | Number extraction: `preg_match('/(\d+)/', "Semester 1")` → `1` → if ≤ semester count → index 0 | Correct |
| 4 | syllabus_year "Year 1" | No exact match → number extraction: `preg_match('/(\d+)/', "Year 1")` → `1` → index 0 if 1 ≤ count | Correct |
| 5 | syllabus_year has no digits e.g. "General" | Returns null → submission allowed (no timeline restriction) | Fallback |
| 6 | syllabus_year "Semester 5" but course only has 4 semesters | Number extraction → `5` → `5 > 4` → returns null → submission allowed | Fallback |

### 7.4 Marks Entry Edge Cases

| # | Scenario | Handling |
|---|----------|----------|
| 1 | Save marks with ALL fields empty | Row skipped (no marksheet_submits created for that subject) |
| 2 | Save marks with only theory filled | Only theory saved, grade calculated from theory alone |
| 3 | Save marks for already-approved semester | Blocked with error: "Cannot edit — semester is already approved" |
| 4 | Save marks for already-submitted semester | Blocked with error: "Cannot edit — semester is awaiting admin review" |
| 5 | Submit semester with no marks saved | Error: "No marks found for this semester. Please save marks first." |
| 6 | Submit semester that's already submitted | Error: "Already submitted for admin review." |
| 7 | Submit semester after course end date | Timeline validation passes (end date has passed) → allowed |
| 8 | Submit semester before course start date | Timeline validation blocks → "Expected completion: ..." |
| 9 | AJAX network error during save | Error displayed, user retries. No partial saves (transaction per semester) |
| 10 | AJAX network error during submit | Error displayed, user retries. Status remains 'saved' (not 'submitted') |

### 7.5 Admin Approval Edge Cases

| # | Scenario | Handling |
|---|----------|----------|
| 1 | No Exam Held records match the student's criteria | Modal shows: "No Exam Held records found. Create one in Academics > Exam Held first." Approve button disabled. |
| 2 | Multiple Exam Held records match (e.g., 06/2026 and 12/2026) | Admin selects the correct one from dropdown |
| 3 | Exam Held record deleted after being used for approval | `marksheet_semester.exam_held_id` → null (FK nullOnDelete). But `exam_held_date`, `date_of_issue`, etc. are COPIED to marksheet_semester + marksheet_submits on approval, so data is preserved. |
| 4 | Admin rejects with very short reason | Validated: min 5 characters |
| 5 | Semester submitted but admin never acts | Status stays 'submitted' indefinitely. No timeout — manual resolution required. |
| 6 | All semesters of one student submitted | Admin sees 4 separate rows in pending table. Approves/rejects each independently. |

### 7.6 UI Display Edge Cases

| # | Scenario | Display |
|---|----------|---------|
| 1 | Student has no marksheet_semester records | Shows "No semesters yet" badge |
| 2 | Student has all 4 semesters with different statuses | Shows 4 badges: [Sem1: Submitted] [Sem2: Approved] [Sem3: Saved] [Sem4: Pending] |
| 3 | No approved students exist in institute | Marks entry table shows "No approved students found" |
| 4 | No download records | Download table shows "No approved students found" |
| 5 | Course has no syllabus defined | Marks edit page shows "No semesters found for this course" |
| 6 | Exam held hasn't been set up yet | Semesters can still be saved and submitted. Approval will be blocked until admin creates exam held records. |

### 7.7 Pending Marksheet Notification

| # | Scenario | Notification |
|---|----------|-------------|
| 1 | Course ended, all semesters approved | NO warning |
| 2 | Course ended, some semesters saved/pending | RED warning banner listing student names + pending semesters |
| 3 | Course not yet ended | NO warning (normal state) |
| 4 | Course duration couldn't be calculated | NO warning (skipped silently) |
| 5 | Course ended, all semesters submitted (awaiting admin) | NO warning (institute has done their part) |

---

## 8. Step-by-Step Walkthrough

### Complete Scenario: 2-Year course, 4 semesters, July batch, session 2026-27

```
SESSION: 2026-27 → starts 2026-07-01
COURSE: "B.Sc" → 2 Years, 4 Semesters
STUDENT: John Doe, enrolled Jul 2026 (July batch)
BATCH: "July" (month 7) >= session month (7) → start Jul 2026
```

#### Timeline
```
Jul 2026 ─── Jan 2027 ─── Jul 2027 ─── Jan 2028 ─── Jul 2028
   │             │             │             │             │
   Sem 1        Sem 2         Sem 3         Sem 4       Course
   starts       starts        starts        starts       ends
```

#### What happens step-by-step

**Jan 2027 (Sem 1 completed):**
1. Institute opens Marks Entry → sees John Doe with all semesters `Pending`
2. Clicks edit icon → enters marks for **Semester 1** → clicks **Save**
3. Status: Sem 1 → `Saved`. Others → still `Pending`
4. Clicks **"Send for Approval"** for Sem 1
5. Timeline check: end date Jan 2027 <= current date Jan 2027 → ✅ Allowed
6. Status: Sem 1 → `Submitted`

**Feb 2027 (Admin reviews):**
7. Admin sees pending marksheet for John Doe → Semester 1
8. Clicks Approve → selects Exam Held record "01/2027"
9. Dates flow to marksheet. Status: Sem 1 → `Approved`

**Jul 2027 (Sem 2 completed):**
10. Institute enters marks for Sem 2 → Save → Submit
11. Timeline check: end date Jul 2027 <= Jul 2027 → ✅ Allowed
12. Admin approves Sem 2 with "07/2027" exam held record

**Jan 2028–Jul 2028 (Sem 3 & 4):**
13. Same flow for Sem 3 and Sem 4

**After Jul 2028 (Course ended):**
14. If any semester still `Saved` or `Pending`: RED warning banner appears
15. Institute must complete and submit pending semesters

### Complete Scenario: 1-Month course, 1 semester, March batch, session 2026-27

```
SESSION: 2026-27 → starts 2026-07-01 (July)
COURSE: "AI" → 1 Month, 1 Semester
STUDENT: enrolled Mar 2026? or Mar 2027?
BATCH: "March" (month 3) < session month (7) → NEXT YEAR → start Mar 2027
```

**What this means:**
- Course starts March 2027
- Semester 1: Mar 2027 – Mar 2027 (1 month)
- Can submit from: April 2027
- If today is Jul 2026 → blocked with "Expected completion: Apr 2027"

**How to fix if March 2026 was intended:**
- Change session to one that starts before March (e.g., session "2025-26" starting Jan 2026)
- OR change batch to a month >= session start month

---

## 9. Database Schema

### `marksheet_semesters` table (new)

```sql
CREATE TABLE marksheet_semesters (
    id              BIGINT AUTO_INCREMENT PRIMARY KEY,
    enrollment_no   VARCHAR(255) NOT NULL,
    syllabus_year   VARCHAR(255) NOT NULL,
    semester_label  VARCHAR(255) NULL,
    marksheet_status ENUM('pending','saved','submitted','approved','rejected')
                    DEFAULT 'pending',
    submitted_at    TIMESTAMP NULL,
    approved_at     TIMESTAMP NULL,
    rejected_at     TIMESTAMP NULL,
    rejected_reason TEXT NULL,
    exam_held_id    BIGINT NULL,
    exam_held_date  VARCHAR(255) NULL,
    date_of_publication DATE NULL,
    date_of_issue   DATE NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,
    UNIQUE KEY ms_enroll_syllabus_unique (enrollment_no, syllabus_year),
    FOREIGN KEY (exam_held_id) REFERENCES exam_helds(id) ON DELETE SET NULL
);
```

### Status Flow Diagram

```
                    Save              Submit              Approve
  PENDING ──────────────────► SAVED ────────────────► SUBMITTED ───────────► APPROVED
                              │                         │
                              │                         │ (with exam_held
                              │                         │  selection)
                              │                         │
                              │    Edit + Save          │
                              ├─────────────────────────┤
                              │                         │
                              │                         ▼
                              │                    REJECTED
                              │                         │
                              └─────────────────────────┘
                                  (re-edit & resubmit)
```

### Key Files Reference

| File | Purpose |
|------|---------|
| `app/Models/MarksheetSemester.php` | Model for marksheet_semesters table |
| `app/Models/InstituteStudentPersonalDetails.php` | Student model with `semesterStatuses()` relation |
| `app/Http/Controllers/InstituteController.php` | `SaveSemesterMarks()`, `SubmitSemesterForApproval()`, `calculateCourseStartDate()`, `canSubmitSemester()`, `getCourseTimeline()` |
| `app/Http/Controllers/AdminController.php` | `ApproveSemester()`, `RejectSemester()`, `FetchPendingMarksheets()`, `FetchExamHeldForSemester()` |
| `resources/views/institute/marksheet-edit-page.blade.php` | Per-semester marks entry UI |
| `resources/views/institute/marksheet-semester-view.blade.php` | Semester marksheet view |
| `resources/views/institute/dashboard.blade.php` | Marks entry table, download section, pending warnings |
| `resources/views/admindashboard/dashboard.blade.php` | Pending/approved semester tables |
| `resources/views/admindashboard/admin-js.blade.php` | Approve/reject semester JS with exam held modal |
| `routes/web.php` | All semester-based routes |

---

*Document generated for client reference. Last updated: July 2026.*
