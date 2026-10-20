# Official document design — data sourcing guide

How the GAHSC documents are built, where every printed value comes from, and the
exact steps to put the next document on the same design. Read this before
touching any `institute/*-view.blade.php` or `admindashboard/documents/*`.

Applies to:

| Document | Code | 22-26 view | New-student view |
|---|---|---|---|
| Letter of Recommendation | `LR` | `institute/226-lor-view.blade.php` | `institute/new-lor-view.blade.php` |
| Medium of Instruction | `MI` | `institute/226-moi-view.blade.php` | `institute/new-moi-view.blade.php` |
| Migration Certificate | `MG` | `institute/226-migration-view.blade.php` | `institute/new-migration-view.blade.php` |
| Provisional Certificate | `PC` | admin only — see §5 | admin only — see §5 |
| Character Certificate | `CC` | admin only — see §5 | admin only — see §5 |
| Bonafide Certificate | `BC` | admin only — see §5 | admin only — see §5 |
| Transfer Certificate | `TC` | admin only — see §5 | admin only — see §5 |
| Course Completion Certificate | `CT` | admin only — see §5 | admin only — see §5 |
| Attendance Certificate | `AT` | admin only — see §5 | admin only — see §5 |
| Consolidated Marksheet | `CM` | admin only — see §5 | admin only — see §5 |

The six certificates and the consolidated marksheet are **admin-panel**
documents: the institute side still renders its own older design
(`institute/226-cert-view.blade.php`, `institute/226-consolidated-view.blade.php`,
`institute/new-consolidated-view.blade.php`). Sections §1–§4 below describe the
shared sheet; §5 lists what each admin document prints and from where.

---

## 1. Three-layer structure

```
wrapper view  (institute/226-lor-view.blade.php)
    │   • sets <html>/<head>/<title> + the print/download script
    │   • passes doc row + docCode + section + docTitle + bodyView
    ▼
shared sheet  (institute/partials/gahsc-document.blade.php)
    │   • A4 chrome: frames, corners, crest watermark, header, ref block,
    │     signature block, barcode + QR strip, footer note
    │   • resolves ALL data (student, registry, admin info, signatory, dates)
    ▼
body partial  (institute/partials/body-lor.blade.php | body-moi | body-migration)
        • only the document wording, using the variables the sheet prepared
```

The sheet partial is the only place that talks to the database. Body partials
must not query anything — they only print variables the sheet already resolved.

Wrapper include looks like this:

```blade
@include('institute.partials.gahsc-document', [
    'doc'       => $lor,                    // the approved request row
    'docCode'   => 'LR',                    // Auth-No document code (config/document_codes.php)
    'section'   => '22_26',                 // '22_26' or 'new'
    'docTitle'  => 'Letter of Recommendation',
    'docClass'  => 'lor',                   // css hint on .page
    'bodyView'  => 'institute.partials.body-lor',
    // migration only:
    'refLabel'  => 'Migration No.',
    'dateLabel' => 'Date of Issue',
])
```

---

## 2. Where each printed value comes from

All of this lives in `institute/partials/gahsc-document.blade.php`.

### Candidate identity

| Printed | Source (22-26) | Source (new) |
|---|---|---|
| Name, father, mother, gender, DOB, session | `App\Services\Transcript226Service::studentFor($enrollmentNo)` → `oldstudents_fromnew_institute_22_26` then `oldstudents_fromnew_22_26` (`old_*` columns) | `App\Models\InstituteStudentPersonalDetails` (`institutestudentpersonaldetails`) where `applicant_enrollment_no` (`applicant_*` columns) |
| Enrollment No. | the request row (`$doc->enrollment_no`) | same |
| Course | student `old_course`, fallback `$doc->course` | student `applicant_course`, fallback `$doc->course` |
| Duration | `App\Models\ClgSkillDevelopment226` (`clg_skill_development_22_26`) `duration` | `App\Models\CreateCourse` (`create_courses`) `course_hours` |
| Study centre | `$doc->institute_name` (request row) | same |
| Academic session | student `old_session`; a bare year is printed as `2025-26` | student `applicant_course_session` |

> There is **no registration number** on any of these documents — do not
> reintroduce a `Registration No.` line. **Mother's name is required on every
> document** and is printed unconditionally (no `@if`).

### Ref. No. / serial / barcode / QR — the Auth-No registry

Source table: **`document_authentications`** (model `App\Models\DocumentAuthentication`),
always through the service `App\Services\DocumentAuthenticationService`:

```php
$svc  = app(App\Services\DocumentAuthenticationService::class);
$auth = $svc->forSource($doc->getTable(), (int) $doc->getKey(), $docCode); // $docCode = 'LR'|'MI'|'MG'
```

| Printed | Registry column |
|---|---|
| Ref. No. (top right) | `document_serial_no` (e.g. `GAHSC/G2/LR/2026/000001`) — falls back to the row's `lor_no` / `moi_no` / `migration_no` for pre-registry documents |
| Date | `issue_date`, fallback `$doc->issue_date` |
| Barcode image | `$svc->barcodeImage($auth)` (Code 128 PNG from `barcode_value`) |
| QR image | `$svc->qrImagePng($auth)` — encodes `qr_url` (`https://globechealth.ac.in/verify/<auth_no>`) |
| `(DUPLICATE)` tag | `status` = `Duplicate` / `Reissued` **and no copy band** — a duplicate copy is named by the centred band under its ribbon, so it never repeats the tag after the serial; the tag is kept for a REISSUED original, which has no band |

The barcode prints **no number underneath it** (the design's number line was
removed on request) — the serial above and the QR carry the reference.

**Every document prints the same verification mark**, taken from the base sheet
classes and never overridden per document: the barcode sits in a gold-bordered
white box at 280 × 40 px and the QR is a plain 100 × 100 px mark with no frame,
its `SCAN TO VERIFY` caption underneath — exactly how LOR / MOI / Migration have
always printed it. Do **not** re-add the bordered/84 px QR variant from the
certificate design files (`resources/views/institute/partials/gahsc-document.blade.php`,
section “GAHSC CERTIFICATE SERIES”): it made the certificates, the consolidated
marksheet and the attendance record look different from the rest.

A document with **no registry row** and no legacy `barcode` column prints neither
code (there is no Auth No. to encode). That happens for documents issued before
the registry existed — mint their rows with
`php artisan documents:backfill-authentications` and both codes appear.

Legacy fallback: when no registry row exists (documents issued before the
registry — guardrail G1), the sheet uses the row's own `barcode` column and the
`<doc>_no` column, so old documents still print.

Duplicates: the duplicate renderer shares its own registry row via
`View::share('authOverride', …)`; the sheet prefers `$authOverride` over the
source row, so a duplicate prints its own `DP` Auth No.

### Council header

`App\Models\AdminInfo` (`admin_info`, the row with `is_active = 1`):
`address`, `phone`, `email`, `website`. Organisation name comes from
`$auth->organisationLabel()` / `config('document_codes.sections.<key>.organisation')`
and the `(GAHSC)` tag from `.org_code`. The tagline line is static text — there
is no tagline column in `admin_info`.

### Signature + seal

`App\Models\AddSign` (`add_sign`, first row):

| Printed | Column | URL |
|---|---|---|
| Signature image | `examination_controller` | `url('storage') . '/' . $sign->examination_controller` |
| Seal / stamp image | `stamp_pic` | `url('storage') . '/' . $sign->stamp_pic` |

Uploads are managed from the admin panel's **Add Sign** modal.

### Watermark

Centred crest on every page: `public/assets/images/logo.png`, rendered by the
`.watermark` block in the sheet (`opacity: .10`, `z-index: 2` — behind the text
at `z-index: 3`, above the frames at `z-index: 1`).

### Migration-only boxes

| Printed | Source |
|---|---|
| Date of Enrollment | student `created_at` (admission) |
| Date of Completion | latest `exam_held_date` from the student's marksheets |
| Date of Result Declaration | latest `main_dateofissue` (fallback `date_of_issue`) |
| Result | distinct `result` values — `PASS` when all rows pass |
| Mode of Study | `$doc->mode` (`express` → `EXPRESS`, otherwise `REGULAR`) |
| Medium of Instruction | fixed `ENGLISH` |
| Migration No. / Issue Date / Valid Till | registry serial / `issue_date` / `NA` |
| Verification URL / Method | `qr_url` (fallback `<website>/verify`) / `Scan QR Code` |

Marksheet table per section:

* 22-26 → `old_marksheet_submits_22_26`
* new → `marksheet_submits`

---

## 2b. Figures shared by the document series

The sheet also resolves, for every page in the series:

| Printed | Source |
|---|---|
| `$approvedYears` | the student's approved terms — `Transcript226Service::approvedSemesterYears()` (`old_marksheet_semester_22_26.syllabus_year` where `marksheet_status = approved`) / `TranscriptNewService::approvedSemesterYears()` (`marksheet_semester.syllabus_year` where `marksheet_status = approved`) |
| `$lastSemester` | the highest approved term (e.g. `4th Semester`, `Final`) — the Transfer Certificate's *Last Examination Appeared* |
| `$dateOfCompletion` | the last `exam_held_date` of the student's marksheets |
| `$programmeDuration` | 22-26 `clg_skill_development_22_26.duration`; new `create_courses.course_hours`; final fallback `old_duration` / `applicant_course_duration` |
| `$photoBase64` | candidate photo as an inline data URI, so the printed page never depends on the web server serving `/storage`. Field: `old_profile_img` (22-26) / `applicant_profile` (new); searched under `storage/app/public`, `.../studentdetails`, `.../old_student`, `.../old_student_new`, `public/storage/...`, `public/storage/studentdetails/...`. `null` when nothing is found → the design's “affix photograph” box prints instead |

---

## 3. Adding the next document on this design

1. **Find the approved request row** (the model whose row is passed to the view,
   e.g. `App\Models\Lor226`) and note its table + `enrollment_no`, `course`,
   `institute_name`, `issue_date`, `mode`.
2. **Make sure the Auth-No registry has a row** for it:
   * new generations call `DocumentAuthenticationService::issue()` at approval
     time (see `docs/DOCUMENT_AUTHENTICATION_SYSTEM.md` §14 for the code map);
   * existing rows can be coded with
     `php artisan documents:backfill-authentications` (`BackfillDocumentAuthentications`).
   * code must exist in `config/document_codes.php` → `documents`.
3. **Add the document code to the section map** in
   `docs/DOCUMENT_AUTHENTICATION_SYSTEM.md` §14 and (if it is a new type) to
   `config/document_codes.php`.
4. **Create the body partial** — copy the wording from the design file into
   `resources/views/institute/partials/body-<doc>.blade.php` and replace every
   `[…]` placeholder with the sheet variables:
   `$cName, $cFather, $cMother, $enrollmentNo, $cCourse, $cSession, $duration,
   $studyCentre, $cDobText, $dateOfEnrollment, $dateOfExam, $dateOfResult,
   $resultText, $orgName, $orgCode, $docSerial, $issueDate, $verifyUrl`.
5. **Create the wrapper view** for each section (`institute/226-<doc>-view.blade.php`
   and `institute/new-<doc>-view.blade.php`) as shown in §1 — nothing else is
   needed; the sheet handles reg-no removal, mother name, watermark, ref,
   barcode, QR, signature and the seal automatically.
6. **Point the controller at it.** Existing controllers already do
   `return view('institute.226-lor-view', ['lor' => $lor]);` — keep passing the
   same variable name your wrapper expects.
7. **Verify** (see §4).

Admin-only documents put the body partial in
`resources/views/admindashboard/documents/partials/` and the wrapper in
`resources/views/admindashboard/documents/` — everything else is identical.

### Blade gotcha

Blade cannot compile **two `@if … @endif` pairs on one line** — it leaves the
second `@if` literal and the file fails with
`syntax error, unexpected token "endif"`. Put each directive on its own line.

---

## 4. Verification checklist

The checks below are the ones that were actually run for the certificate
series. They were throwaway scripts (deleted after use) — recreate them from
these snippets when you add a document.

```bash
# 1. every blade compiles
php artisan view:cache                     # must exit 0
```

```php
// 2. render harness: boot the app, render each document against a REAL row and
//    assert the printed values. Admin certificate views:
$html = app(App\Http\Controllers\AdminController::class)
    ->View226Cert(Illuminate\Http\Request::create('/'), 'provisional', 1)->render();
//    …then assert it contains the ribbon title, the student name, the father and
//    mother names, the registry document_serial_no, the issue date, the last
//    exam_held_date, the last main_dateofissue, the watermark
//    (assets/images/logo.png), a base64 barcode/QR, and NONE of
//    'Registration No', 'class="bar-no"' or an un-substituted '[…]' placeholder.

// 3. HTTP harness: drive the real admin routes without a login form by
//    pre-resolving the guard — the auth:admin middleware then passes.
Auth::guard('admin')->setUser(App\Models\Admin::first());
$response = app(Illuminate\Contracts\Http\Kernel::class)
    ->handle(Illuminate\Http\Request::create(route('admin-226-provisional-view', ['certId' => 1])));
//    expect 200 + the same value assertions as (2).
```

```js
// 4. layout probe: write each rendered page to a self-contained HTML file
//    (inline every <img> src as a data URI first, otherwise the signature/seal
//    images 404 over file:// and the measurement lies), append this script and
//    run headless Chrome:
//    chrome --headless=new --dump-dom --window-size=1200,2200 file:///… | grep '{"pageH"'
window.addEventListener('load', function () {
    var page = document.querySelector('.page'), content = document.querySelector('.content');
    var pr = page.getBoundingClientRect(), sigs = document.querySelector('.sigs');
    var flowBottom = 0;
    Array.prototype.forEach.call(content.children, function (el) {
        if (['sigs','verify','note'].some(function (c) { return el.classList.contains(c); })) return;
        flowBottom = Math.max(flowBottom, el.getBoundingClientRect().bottom - pr.top);
    });
    document.title = JSON.stringify({
        pageH: Math.round(pr.height),                 // must be 1123 (one A4 sheet)
        flowBottom: Math.round(flowBottom),
        sigsTop: Math.round(sigs.getBoundingClientRect().top - pr.top),   // must be BELOW flowBottom
        overflow: page.scrollHeight > page.clientHeight + 1               // must be false
    });
});
```

Everything the sheet prints is resolved at render time, so a value that is
missing in the database prints as `—` instead of breaking the page.

---

## 5. Admin document series — what each page prints and from where

### Wiring

| Document | Code | Admin route (both cohorts) | Controller | Body partial |
|---|---|---|---|---|
| Provisional Certificate | `PC` | `admin/226-provisional/view/{certId}`, `admin/new-provisional/view/{certId}` | `View226Cert` / `ViewNewCert` | `admindashboard/documents/partials/body-provisional` |
| Character Certificate | `CC` | `admin/226-character/view/{certId}`, `admin/new-character/view/{certId}` | `View226Cert` / `ViewNewCert` | `body-character` |
| Bonafide Certificate | `BC` | `admin/226-bonafide/view/{certId}`, `admin/new-bonafide/view/{certId}` | `View226Cert` / `ViewNewCert` | `body-bonafide` |
| Transfer Certificate | `TC` | `admin/226-transfer/view/{certId}`, `admin/new-transfer/view/{certId}` | `View226Cert` / `ViewNewCert` | `body-transfer` |
| Course Completion Certificate | `CT` | `admin/226-course-completion/view/{certId}`, `admin/new-course-completion/view/{certId}` | `View226Cert` / `ViewNewCert` | `body-completion` |
| Attendance Certificate | `AT` | `admin/226-attendance/view/{certId}`, `admin/new-attendance/view/{certId}` | `View226Cert` / `ViewNewCert` | `body-attendance-cert` |
| Consolidated Marksheet | `CM` | `admin/226-consolidated/view/{id}`, `admin/new-consolidated/view/{id}` | `View226Consolidated` / `ViewNewConsolidated` | `body-consolidated` |
| Attendance Record (subject-wise) | `AT` | `admin/attendance-record/view/{id}` | `AdminAttendanceView` | `body-attendance-record` |

Both certificate cohorts share one wrapper (`admindashboard/documents/cert-view.blade.php`),
which only maps `docKey` → document code → page class → body partial. The
`$section` (`22_26` / `new`) passed by the controller decides which student table,
which marksheet table and which registry section the sheet reads.

The attendance record is the one document whose request row is an
`AttendanceRecord` (not a certificate/consolidated row) and whose `section`
(`22_26` / `new`) is read straight off that row. Its approved-section action in
the admin panel is a single **View** button
(`resources/views/admindashboard/admin-js.blade.php`) opening
`admin/attendance-record/view/{id}`; the older `admin/attendance-record/print/{id}`
route and `attendance.record-print` view are still there but nothing links to them
any more. The **institute** panel prints this document on its own plain white
sheet (`institute/226-attendance-record-plain-view` /
`institute/new-attendance-record-plain-view`) — the same no-chrome design as its
LOR / MOI / Migration / certificate / consolidated pages — which reuses this
admin body partial (`admindashboard.documents.partials.body-attendance-record`)
so the printed figures match one-for-one.

| Document | `.page` class | Reference label | Detail box |
|---|---|---|---|
| Provisional | `prov` | Ref. No. | RESULT DETAILS |
| Character | `chr` | Certificate No. | — |
| Bonafide | `bon` | Ref. No. | — |
| Transfer | `tc` | Certificate No. | STUDENT DETAILS |
| Course Completion | `cmp` | Ref. No. | PROGRAMME DETAILS |
| Attendance | `att` | Ref. No. | ATTENDANCE DETAILS |
| Consolidated | `ms` | Serial No. | RESULT SUMMARY |

### Data behind each box

| Printed | Source |
|---|---|
| Ref. / Certificate No., Date, barcode, QR | registry `document_authentications` through `DocumentAuthenticationService::forSource($cert->getTable(), $id, '<code>')`; legacy fallback = the row's `certificate_no` / `consolidated_no` + `barcode` |
| Name, father, mother, DOB, gender, course, session, study centre, duration | the student row for `$cert->enrollment_no` (see §2) + `$cert->institute_name` |
| **Provisional** *Date of Completion* | last `exam_held_date` of the student's marksheets |
| **Provisional** *Date of Result Declaration* | last `main_dateofissue` (fallback `date_of_issue`) |
| **Provisional / Course Completion / Transfer** *Result* | the distinct `result` values on those marksheet rows (`PASS` when they agree) |
| **Provisional / Course Completion** *Mode of Study*, *Medium* | fixed `REGULAR` / `ENGLISH` (there is no column for either) |
| **Transfer** *Last Examination Appeared* | the highest approved term (`approvedSemesterYears()`, §2b) |
| **Transfer** *Reason for Leaving* | derived: `Completion of Course` when every term is approved and the result is `PASS`, otherwise `—` (never guessed) |
| **Attendance Certificate** *Total Scheduled / Attended / Percentage* | the candidate's **approved** subject-wise record: `attendance_records` (matching `section` + `enrollment_no`, `status = approved`) + `attendance_record_subjects` — scheduled = Σ(`course_theory_hours` + `course_practical_hours`), attended = Σ(`theory_hours` + `practical_hours`), percentage = `total_percentage` (recomputed from the sums when null). No approved record → `—`, never an invented figure |
| **Consolidated** candidate photo | `$photoBase64` (§2b) |
| **Consolidated** STATEMENT OF MARKS | 22-26: the frozen `years` on `consolidated_marksheet_22_26` + the LIVE approved rows via `Transcript226Service::marksForYear()` (`old_marksheet_submits_22_26`), subject codes from `subjectCodesFor()`. New: the frozen `year_data_json` snapshot on `consolidated_marksheet_new` (stamped at approval, so later marksheet edits cannot change an issued sheet) |
| **Attendance Record** (subject table + ATTENDANCE DETAILS box) | `attendance_records` + `attendance_record_subjects` for that record, grouped per approved term by `AttendanceRecordService::subjectsByYear()` — scheduled = Σ(`course_theory_hours` + `course_practical_hours`), attended = Σ(`theory_hours` + `practical_hours`), percentage = the stored `total_percentage` (recomputed from the sums when null) |
| **Consolidated** RESULT SUMMARY | computed from those rows: maximum = Σ(theory+practical max), obtained = Σ(theory+practical), percentage = obtained/max, grade `A+ ≥ 90`, `A ≥ 80`, `B+ ≥ 70`, `B ≥ 60`, `C ≥ 50`, else `F`; overall result = the single recorded result, or `PASS` when every subject of every term passes; *Date of Result Declaration* = the sheet's `$dateOfResult` |

Page height is handled in §6 below.

---

## 6. Page height, density tiers and multi-sheet documents

The A4 sheet is **794 × 1123 px**. Two different behaviours exist, and a
document must pick the right one:

| Kind | Pages | How it is built |
|---|---|---|
| Fixed one-sheet | the six certificates, LOR / MOI / Migration | `.page` is a fixed `794 × 1123` box with `overflow: hidden`; the signature block, QR strip and footer bar are absolutely positioned (`bottom: 180px` / `56px` / `0`). One page in, one sheet out — no surprises |
| Growing | Consolidated Marksheet (`.page.ms`), Attendance Record (`.page.rec`) | `.page` is `height: auto; min-height: 1123px` and a flex column, `.content` is in normal flow (`position: static`) and `.sigs` sits at the foot via `margin-top: auto`. The page is at least one full sheet, taller when the data needs it, and **nothing is ever clipped** |

Both growing pages have a **density tier** so the common case still lands on a
single sheet. The wrapper adds the `dense` class when the document has more than
8 subject rows (`$msRowCount` / `$rowCount` in the two wrappers):

* `.page.ms.dense` — tighter photo, fields, table and result box
* `.page.rec.dense` — tighter prose and subject table

Measured with headless Chrome (§4, step 4):

| Page | Subject rows | Height | Sheets |
|---|---|---|---|
| Certificate (any) | — | 1123 px | 1 |
| LOR / MOI / Migration | — | 1123 px | 1 |
| Consolidated, one term | 7 | 1123 px | 1 |
| Consolidated, four terms (dense) | 28 | 1292 px | 2 |
| Attendance Record, one term | 7 | 1123 px | 1 |
| Attendance Record, four terms (dense) | 28 | 1447 px | 2 |

On the growing pages the print rules keep a subject row, a detail box and the
QR/signature strip from being split across the break
(`.data-table tr { break-inside: avoid }`, `.page.ms .sigs { break-after: avoid }`),
so a long record breaks on clean boundaries instead of mid-row.

If you need a long programme to stay on exactly one sheet, the lever is the
density tier: add a tighter `.page.ms.dense` / `.page.rec.dense` rule rather than
shrinking the shared classes — that keeps every other document untouched.
