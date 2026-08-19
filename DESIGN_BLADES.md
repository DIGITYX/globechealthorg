# Document Design Blades — Reference & Restore Guide

This file documents every **original document design** (marksheets, id cards,
certificates) that lives in this codebase. The designs are **kept intact** on
disk — nothing was deleted — but the admin routes that render them are
**temporarily pointed at a placeholder** (`admindashboard.dummy-document`) so the
pages show a simple white design with the logo, student details, and a QR code.

Use this guide to restore the real designs later.

---

## How to restore

1. Open `app/Http/Controllers/AdminController.php`.
2. Find the controller method listed below.
3. Locate the `return view('admindashboard.dummy-document', ...)` line.
4. Change it back to the **Original blade** value in the table below.
   - Keep the same `compact(...)` / data array — it already matches the
     original blade's expected variables.
5. The blade itself was never modified, so the design renders exactly as before.

---

## Swapped pages (currently showing the dummy design)

| # | Page | Route | Controller method | Original blade (restore this) | Blade file |
|---|------|-------|-------------------|-------------------------------|------------|
| 1 | Old-student marksheet (front) | `admin/old-marksheet/semester/view/{semesterId}` | `ViewOldSemesterMarksheet` | `admindashboard.old-marksheet-front` | `resources/views/admindashboard/old-marksheet-front.blade.php` |
| 2 | Old-student marksheet (back) | `admin/old-marksheet/back` | `OldMarksheetBack` | `admindashboard.old-marksheet-back` | `resources/views/admindashboard/old-marksheet-back.blade.php` |
| 3 | 22-26 marksheet (front) | `admin/student-226-marksheet/semester/view/{semesterId}` | `View226SemesterMarksheet` | `admindashboard.226-marksheet-front` | `resources/views/admindashboard/226-marksheet-front.blade.php` |
| 4 | 22-26 marksheet (back) | `admin/student-226-marksheet/back` | `View226MarksheetBack` | `admindashboard.226-marksheet-back` | `resources/views/admindashboard/226-marksheet-back.blade.php` |
| 5 | Old-site (clg) marksheet | `admin/clg-marksheet/{enrolmentno}/{marksheet_id?}` | `ViewClgMarksheet` | `admindashboard.clg-marksheet` | `resources/views/admindashboard/clg-marksheet.blade.php` |
| 6 | 22-26 certificate | `226-certificate/{enrollmentno}` | `View226Certificate` | `admindashboard.226-institute-certificate` | `resources/views/admindashboard/226-institute-certificate.blade.php` |
| 7 | Old-student certificate | `old-certificate/{enrollmentno}` | `OldCertificate` | `admindashboard.old-certificate` | `resources/views/admindashboard/old-certificate.blade.php` |
| 8 | RAHSC certificate | `rahsc-certificate/{id}` | `RahscCertificate` | `admindashboard.rahsc-certificate` | `resources/views/admindashboard/rahsc-certificate.blade.php` |
| 9 | Student id card (new) | `admin/id-card/{enrollmentNo}` | `GenerateIdCard` | `idcard.student-id-card` | `resources/views/idcard/student-id-card.blade.php` |
| 10 | Institute (centre) id card | `admin/institute/id-card/{id}` | `GenerateInstituteIdCard` | `idcard.institute-id-card` | `resources/views/idcard/institute-id-card.blade.php` |
| 11 | 22-26 student id card | `admin/student-22-26/id-card/{enrollmentNo}` | `Generate226StudentIdCard` | `idcard.student-226-id-card` | `resources/views/idcard/student-226-id-card.blade.php` |
| 12 | Student id card (legacy route) | `studentidcard/{enrollmentno}` | `StudentIdCard` | `admindashboard.idCard` | `resources/views/admindashboard/idCard.blade.php` |

> Note on #12: `StudentIdCard` was also swapped to the dummy for consistency.

---

## Not swapped (still live) — documented for reference

These document designs were **not** part of the swap, but are listed so you know
where they live if you ever need them:

| Page | Route | Controller method | Blade | Blade file |
|------|-------|-------------------|-------|------------|
| New-student certificate | `certificate/{enrollmentno}` | `certificate` | `admindashboard.certificate` | `resources/views/admindashboard/certificate.blade.php` |
| New-student marksheet (year 1) | `marksheet/{enrollmentno}` | `marksheet` | `admindashboard.marksheet` | `resources/views/admindashboard/marksheet.blade.php` |
| New-student marksheet (year 2) | `marksheet/{enrollmentno}/2` | `marksheetsecond` | `admindashboard.marksheet-second-year` | `resources/views/admindashboard/marksheet-second-year.blade.php` |
| New-student marksheet (year 3) | `marksheet/{enrollmentno}/3` | `marksheetthird` | `admindashboard.marksheet-third-year` | `resources/views/admindashboard/marksheet-third-year.blade.php` |
| New-student marksheet (year 4) | `marksheet/{enrollmentno}/4` | `marksheetfourth` | `admindashboard.marksheet-fourth-year` | `resources/views/admindashboard/marksheet-fourth-year.blade.php` |
| Old-student marksheet (year 1) | `old-marksheet/{enrollmentno}` | `Oldmarksheet` | `admindashboard.old-marksheet-first` | `resources/views/admindashboard/old-marksheet-first.blade.php` |
| Old-student marksheet (year 2) | `old-marksheet/{enrollmentno}/2` | `Oldmarksheetsecond` | `admindashboard.old-marksheet-second` | `resources/views/admindashboard/old-marksheet-second.blade.php` |
| Old-student marksheet (year 3) | `old-marksheet/{enrollmentno}/3` | `Oldmarksheetthird` | `admindashboard.old-marksheet-third` | `resources/views/admindashboard/old-marksheet-third.blade.php` |
| Old-student marksheet (year 4) | `old-marksheet/{enrollmentno}/4` | `Oldmarksheetfourth` | `admindashboard.old-marksheet-fourth` | `resources/views/admindashboard/old-marksheet-fourth.blade.php` |
| Institute student certificate | `admin/institute-student-certificate/{enrollmentNo}` | `InstituteStudentCertificate` | `admindashboard.institute-student-certificate` | `resources/views/admindashboard/institute-student-certificate.blade.php` |
| Institute affiliation certificate | `admin/institute/affiliation-certificate/{id}` | `InstituteAffiliationCertificate` | `admindashboard.institute-affiliation-certificate` | `resources/views/admindashboard/institute-affiliation-certificate.blade.php` |
| Institute renewal certificate | `admin/renewal/certificate/{id}` | `InstituteRenewalCertificate` | `admindashboard.institute-renewal-certificate` | `resources/views/admindashboard/institute-renewal-certificate.blade.php` |
| Pass-out certificate | `passout-certificate` | `PassoutCertificate` | `admindashboard.passout-certificate` | `resources/views/admindashboard/passout-certificate.blade.php` |
| Consolidated marksheet | `consolidated-marksheet` | `ConsolidatedMarksheet` | `admindashboard.consolidated-marksheet` | `resources/views/admindashboard/consolidated-marksheet.blade.php` |

---

## Supporting / edit-page blades (not document designs)

These are workbench/editor pages, not the printed designs — left untouched:

- `resources/views/admindashboard/226-marksheet-semester-view.blade.php`
- `resources/views/admindashboard/old-marksheet-semester-view.blade.php`
- `resources/views/admindashboard/marksheet-semester-view.blade.php`
- `resources/views/admindashboard/admin-226-marksheet-edit.blade.php`
- `resources/views/admindashboard/admin-old-marksheet-edit.blade.php`
- `resources/views/admindashboard/admin-institute-marksheet-edit.blade.php`
- `resources/views/admindashboard/marksheet-edit-page.blade.php`
- `resources/views/admindashboard/old-marksheet-edit-page.blade.php`
- `resources/views/admindashboard/institute-marksheet-edit-page.blade.php`

---

## PDF generators (separate from HTML blades)

The admin panel also streams PDFs via DomPDF from dedicated PDF blades. These
were **not** swapped:

- `DownloadOldSemesterMarksheetPdf` → `pdf.old-marksheet-semester` → `resources/views/pdf/old-marksheet-semester.blade.php`
- `Download226SemesterMarksheetPdf` → `pdf.226-marksheet-semester` → `resources/views/pdf/226-marksheet-semester.blade.php`

If you want the PDFs to also show the dummy design, swap the `Pdf::loadView(...)`
arguments in those two methods the same way.

---

## The temporary dummy design

- Blade: `resources/views/admindashboard/dummy-document.blade.php`
- Shows: council logo, student name / father's name / enrollment no / course /
  dob / session / institute, plus a QR code (enrollment-based).
- It defensively reads whichever variables the controller passes, so every
  swapped route works with the same dummy view.
