# Official document design — data sourcing guide

How the GAHSC **LOR / MOI / Migration** documents are built, where every printed
value comes from, and the exact steps to put the next document on the same
design. Read this before touching any `institute/*-view.blade.php`.

Applies to:

| Document | Code | 22-26 view | New-student view |
|---|---|---|---|
| Letter of Recommendation | `LR` | `institute/226-lor-view.blade.php` | `institute/new-lor-view.blade.php` |
| Medium of Instruction | `MI` | `institute/226-moi-view.blade.php` | `institute/new-moi-view.blade.php` |
| Migration Certificate | `MG` | `institute/226-migration-view.blade.php` | `institute/new-migration-view.blade.php` |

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
| `(DUPLICATE)` tag | `status` = `Duplicate` / `Reissued` |

The barcode prints **no number underneath it** (the design's number line was
removed on request) — the serial above and the QR carry the reference.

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

### Blade gotcha

Blade cannot compile **two `@if … @endif` pairs on one line** — it leaves the
second `@if` literal and the file fails with
`syntax error, unexpected token "endif"`. Put each directive on its own line.

---

## 4. Verification checklist

```bash
# 1. every blade compiles
php artisan view:cache                     # must exit 0

# 2. render each view against a real row and check the dynamic values
#    (see the throwaway harness used during development; adapt as needed)
php -r '...view("institute.226-lor-view", ["lor" => App\Models\Lor226::find(1)])->render();...'

# 3. hit the real routes as the owning centre (HTTP 200 + values present)
#    institute/226-lor/view/{id}, institute/226-moi/view/{id},
#    institute/226-migration/view/{id} and the institute/new-*/view/{id} twins

# 4. layout fits the fixed A4 sheet (no overlap with the signature/QR strip)
#    headless Chrome probe measuring .content flow bottom vs .sigs top
```

Everything the sheet prints is resolved at render time, so a value that is
missing in the database prints as `—` instead of breaking the page.
