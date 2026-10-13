# Document Authentication System — Design, Decisions & Flow

> **Status:** Implemented (Phase 1 generation + Phase 2 public verification). See §14 for the per-section document-type → code map.
> **Purpose of this file:** the single reference for how document serial numbers,
> Authentication Numbers, QR codes and barcodes work across the three student
> sections. Read this before changing any part of the document-identity flow so
> you understand *why* it is built this way before you change *what* it does.
>
> **Scope (owner decision):** Apply to **all three sections (RA, G2, GN).** The
> new Authentication No. is attached to every document **generated from go-live
> onward**, in any section. **No already-generated document — in any section — is
> ever modified.** (See §7.)
>
> **Build phases (BOTH in scope now):**
> - **Phase 1 — Generation:** generate + store + print the identifiers
>   (Authentication No. + formatted Serial No. + Code 128 barcode + QR) on every
>   newly generated document, all three sections.
> - **Phase 2 — Verification:** a **public** verify page at `verify/{authNo}` that
>   looks the Auth No. up in the `document_authentications` registry and shows the
>   spec §8 details (Auth-No / registry driven — **not** the old token page). Build
>   right after Phase 1.
>
> **Not in scope:** no verification UI inside the **admin panel** (the admin
> scanner is left unchanged); the optional read-only backfill stays deferred.
>
> The QR encodes `…/verify/{auth_no}`, which the Phase 2 page resolves — so a scan
> opens the page showing the student/document details.
>
> Source spec: `GAHSC_Document_Authentication_QR_Barcode_Specification.docx`
> (owner-provided). This document is the engineering interpretation of that spec
> plus the decisions taken in review.

---

## 1. The four identifiers (and how they differ)

| Identifier | What it is | Example | Audience |
|---|---|---|---|
| **Serial No.** | Internal office/filing number. Sequential, for records. | `GAHSC/GN/TR/2026/000001` | Office / records |
| **Authentication No.** | Public, unique, non-guessable verification key. The *master identity* of a document. | `GNTR26A7K2T8` | Verifier (public) |
| **Barcode** | Code 128 image whose **value = the Authentication No.** | (image of `GNTR26A7K2T8`) | Scanner lookup |
| **QR code** | Image that opens the verify page for that Auth No. | `…/verify/GNTR26A7K2T8` | Phone camera |

**One document = one Auth No = one barcode value = one QR target.** The barcode
carries the Auth No, the QR links to its verify page, the serial is the separate
internal filing number.

Why the Auth No is separate from the serial: the serial is sequential and
guessable (`000001`, `000002`…), which is unsafe as a public key. The Auth No's
last 6 chars are random, so valid codes cannot be guessed — that is the security.

---

## 2. The three sections (issuer codes)

Every document belongs to one section, identified by a 2-letter **section code**
that is the first 2 characters of the Auth No. The section reflects the issuing
organisation and must be preserved historically.

| Section | Issuing organisation | Code |
|---|---|---|
| Old students | Rural Allied Healthcare Skill Council of India | `RA` |
| 2022–2026 students | Globe Allied Healthcare Skill Council | `G2` |
| New students | Globe Allied Healthcare Skill Council | `GN` |

> Historical documents keep the organisation name under which they were actually
> issued — never silently rebrand an old certificate.

---

## 3. Document master codes

2-letter **document code** = characters 3–4 of the Auth No.

| Document | Code |
|---|---|
| Transcript | `TR` |
| LOR | `LR` |
| MOI | `MI` |
| Migration | `MG` |
| Consolidated Marksheet | `CM` |
| Provisional Certificate | `PC` |
| Character Certificate | `CC` |
| Bonafide Certificate | `BC` |
| Transfer Certificate | `TC` |
| Course Completion Certificate | `CT` |
| Attendance Certificate | `AT` |
| Document Fee | `DF` |
| Duplicate | `DP` |

---

## 4. Authentication No. format (12 characters)

```
[Section 2][Document 2][Year 2][Random sequence 6] = 12 chars
   GN         TR          26        A7K2T8          = GNTR26A7K2T8
```

- Uppercase `A–Z` and `0–9` only. No spaces/specials.
- Year = last 2 digits of the issue year.
- Random sequence = 6 chars, cryptographically random, checked for uniqueness.
- **Never reused.** Each document (and each duplicate) gets its own.

> **Decision — length:** 12 chars (6-char sequence) was chosen. The source DOCX
> is internally inconsistent (its title/examples also show a 10-char/4-seq form);
> we standardised on the 12-char form from spec section 2 for collision safety.

### Document Serial No. format (new documents)

```
ORG/SECTION/DOC/YEAR/SEQ   →   GAHSC/GN/TR/2026/000001
```

Legacy documents keep their existing serial (see §7); this format is only for
newly issued documents.

---

## 5. Architecture — a central registry over the existing tables

Document content stays where it already lives (per-section, per-type tables).
We add **one central ledger** that indexes every document's identity.

### New table: `document_authentications` (the registry)

| Column | Purpose |
|---|---|
| `id` | PK |
| `auth_no` (unique) | 12-char Authentication No. |
| `document_serial_no` | formatted serial (new docs) or existing serial (legacy) |
| `section_code` | RA / G2 / GN |
| `document_code` | TR / LR / … / DP |
| `student_section` | logical section (old / 22_26 / new) |
| `enrollment_no` | student key |
| `source_table` + `source_id` | pointer back to the real record (nullable) |
| `student_name`, `course`, `session`, `issue_date` | **snapshot** of display fields, frozen at issue |
| `organisation_name` | issuer at time of issue (historical accuracy) |
| `status` | Active / Cancelled / Reissued / Duplicate |
| `original_auth_no` | for duplicates/reissues → links to the original |
| `qr_url` | `https://globechealth.ac.in/verify/{auth_no}` |
| `qr_token` | existing StudentDocument token when applicable (unifies old+new verify) |
| `barcode_value` | = `auth_no` (Code 128) |
| `document_version` | reissue/version counter |
| `created_by`, `approved_by`, timestamps | audit trail |

**Why a registry (not columns scattered across 12 tables):**
- **Uniqueness** → one table to check.
- **Verification** → one lookup by `auth_no`, no 12-table joins.
- **Uniform** across the three sections even though their data lives in different tables.
- The **snapshot** means the verify page never depends on the live per-type tables
  (same "freeze" idea already used for signatures in `StudentDocumentService`).

The registry **points to** the content; it does **not** move or duplicate it.

### Relationship to existing tables (unchanged)

| Section | Content tables (unchanged) | Linked from registry by |
|---|---|---|
| New (GN) | `student_documents`, `clg_admission`, `marksheet_submit`, `cert_new`, `lor_new`, … | `source_table`+`source_id` (+ enrollment + doc code) |
| 22-26 (G2) | `*_226` tables, `clg_admission_22_26`, `cert_226`, `lor_226`, … | same |
| Old (RA) | `clg_admission_old`, `oldmarksheet_submit`, … | same |

---

## 6. Uniqueness

`App\Services\UniqueDocumentNumberService` already enforces unique `serial_no` +
`bar_code`/`barcode_value` across **9** tables (old / 22-26 / new / marksheets /
institute). We extend it:

- Add `document_authentications` to the `serialTaken()` / `barcodeTaken()` checks.
- Add `authNoTaken(string $authNo): bool` → checks the registry.
- Add `uniqueAuthNo(string $sectionCode, string $documentCode, int $year): string`
  → builds `SS DD YY` + a random 6-char sequence, regenerating until not taken.

The existing serial/barcode generators stay as they are (legacy data relies on them).

---

## 7. Already-generated documents — **Option A (never change them), all sections**

> **Decision:** an already-generated document — in **any** of the three sections
> (RA, G2, GN) — is **never** re-coded, modified, or re-stamped.

- Whatever serial / barcode / QR is on a document that has already been generated
  **stays identical in the system forever.** When an admin opens that student's
  record, they see the *same* codes as the student's physical copy — **no mismatch.**
- The system already **reuses stored** serial/barcode/QR on re-download (it does
  not regenerate), so this is preserved — we must simply not force new codes onto
  documents that already exist.
- Already-generated documents are **not** given a new Auth No on their existing
  record. They may only be *indexed* into the registry **read-only, using their
  existing codes** (see §10), so verification is unified without altering anything.

### Where the new scheme applies (all three sections)

| Case | Behaviour |
|---|---|
| Any section, document **already generated** (has codes) | **Untouched.** Same codes as the physical copy. |
| Any section, document **generated from go-live onward** | New Auth No scheme (Auth No + serial + QR + barcode). |
| New admission (any section) | New Auth No scheme from day one. |

The dividing line is **"already generated" vs "generated from now on"** — not the
section. All three sections behave the same way.

---

## 8. Duplicates / reissues — code `DP`

> **Decision:** follow the DOCX — duplicates use the `DP` document code.

- A duplicate gets a **brand-new** Document Serial No. and a **brand-new** Auth No
  using document code `DP` (e.g. `GNDP26XXXXXX`).
- `status = Duplicate` (or `Reissued`).
- `original_auth_no` links back to the original document's Auth No.
- The original record is **never deleted** (audit trail retained).
- The verify page shows **DUPLICATE / REISSUED** for these.

### Printing the DP code on a duplicate (important)

Duplicates are rendered by the shared duplicate renderers (`render226Duplicate`,
`renderNewDuplicate`, `viewOldDuplicate`) which **reuse the original document's
Blade view**. Those views pass the *original* row to the `_auth-strip`, so by
default the strip would resolve the **original's** code. To make a duplicate
print its **own** DP code:

- Each duplicate renderer calls `View::share('authOverride', <DP registry row>)`,
  resolved via `DocumentAuthenticationService::forSource($dupDoc->getTable(),
  $dupDoc->getKey(), 'DP')` — the DP row was keyed to the duplicate record by
  `registerDuplicateAuth` at approval.
- `_auth-strip` **prefers `$authOverride`** over `authDoc`, and shows the
  original Auth No. for context. It does **not** print a `(DUPLICATE)` tag: a
  copy is already named by the centred band in the page itself
  (`verification._dup-gen-note`), so no duplicate text is repeated next to the
  Ref. / Serial / Auth No.

So a duplicate prints its DP Auth No. + barcode + QR, and scanning it shows
**DUPLICATE** on the verify page. The original remains untouched.

### Which design a duplicate prints on

A copy always prints on the **same design as the original it copies** — never a
second, drifting design:

- Certificate documents (provisional / character / bonafide / transfer / course
  completion / attendance), the consolidated marksheet and the attendance
  record print on the **official GAHSC sheet** in the *admin* panel
  (`admindashboard/documents/*-view`) — the same sheet `View226Cert` /
  `ViewNewCert` / the consolidated and attendance views print the original on.
- The **institute** side keeps its own designs (`institute/226-cert-view`,
  `institute/226-consolidated-view`, `institute/new-consolidated-view`,
  `attendance/record-print`), and an institute copy uses them — as before.
- LOR / MOI / Migration reuse their one shared `gahsc-document` view on both
  sides.

The copy is marked by the shared band `verification._dup-gen-note`, included
right after the ribbon / document title in every body partial — including the
admin series partials (`body-provisional`, `body-character`, … `body-consolidated`,
`body-attendance-record`). It reads
`DUPLICATE DOCUMENT 1ST TIME` (uppercase ordinal of that document's generation
number for the enrollment, no full stop) and renders **nothing** for an
original, so it is always safe to include.

---

## 9. Verification (Phase 2) — Auth-No / registry driven

> **This is a NEW page keyed by the Authentication No., reading the
> `document_authentications` registry — it is NOT a copy of the old-student page
> and does NOT use the `qr_token` lookup.** The old token page is kept only so
> already-issued legacy documents keep verifying; new documents verify purely by
> their Auth No.

**New (build this):**
- Public route `GET verify/{authNo}` → look up `document_authentications` by
  `auth_no` → render the result from the registry **snapshot**:
  **VERIFIED / INVALID / CANCELLED / DUPLICATE / REISSUED.**
- Optional public landing `GET verify` with an input to type/scan an Auth No,
  which redirects to `verify/{authNo}` (this is how a **barcode** value is checked:
  scan reads the Auth No text → enter it → see details).
- The page shows (spec §8), reading the registry only — no joins to 12 tables:
  Result, Organisation, Document Type, Serial No, **Auth No**, Student Name,
  Student ID/Enrollment, Course, Session, Issue Date, Status, verify timestamp.
  Limit personal data shown publicly.

**Kept unchanged (do NOT modify):**
- `verify/document/{token}` → `DocumentVerificationController@show` → `StudentDocument`
  by `qr_token` (serves already-issued legacy documents).

**Out of scope for now (owner decision):**
- No verification UI inside the **admin panel**; the admin scanner
  (`admin/document-verification`) is **left unchanged**.

| Document | QR/barcode | Verifies via | Breaks? |
|---|---|---|---|
| Already-issued legacy (old QR) | old token/barcode (unchanged) | existing `verify/document/{token}` (kept) | No |
| New (Auth No) | new Auth No | new `verify/{authNo}` → registry | No |

The two paths are additive and independent — neither copies the other.

---

## 10. Backfill (one-time, **read-only**, optional)

A one-time command may walk each existing content table once and **index** already
-generated documents into `document_authentications` using **their existing codes**.

**Hard rule:** the backfill is **read-only on the source tables** — it may only
`INSERT` registry rows; it must **never** `UPDATE`/`DELETE` any existing document
row. This honours "do not touch any already-generated document." Its only effect
is to make existing documents discoverable through the unified registry; it changes
nothing a student holds.

> Giving already-generated documents an internal-only Auth No is explicitly
> **deferred** / optional. Default: index with existing codes only.

---

## 11. Libraries (already installed)

- QR: `chillerlan/php-qrcode`
- Barcode: `picqer/php-barcode-generator` (Code 128) — matches the spec.

Both are already used by `StudentDocumentService` / `InstituteDocumentService`.

---

## 12. Touch points (implementation checklist)

**Phase 1 — NOW (generate + store + print only):**
- [ ] Migration: `document_authentications` table (§5).
- [ ] Model: `DocumentAuthentication` (+ relations/snapshot helpers).
- [ ] Service: `DocumentAuthenticationService` — `issue()`, `issueDuplicate()`,
      `uniqueAuthNo()`, serial formatting, QR/barcode rendering, snapshot freeze.
- [ ] Extend `UniqueDocumentNumberService` — registry in `serialTaken()` /
      `barcodeTaken()`, add `authNoTaken()` / `uniqueAuthNo()`.
- [ ] Wire the document generators in **all three sections** (old / 22-26 / new:
      Transcript, LOR, MOI, Migration, Consolidated Marksheet, the certificates,
      Attendance, Document Fee, etc.) to request an Auth No **only when generating
      a new document**, and render the QR/barcode from it. **Never** touch or
      re-code a document that was already generated.
- [ ] Duplicate generators (`Duplicate226Service`, `OldDuplicateService`, new) →
      `DP` code + `original_auth_no` link + `status`.
- [ ] Section/document code maps in one config/constants file (single source).

**Phase 2 — Verification (build now, after Phase 1):**
- [ ] Public route `GET verify/{authNo}` + verify page (Auth-No/registry driven, spec §8 fields).
- [ ] Optional public landing `GET verify` with Auth-No input → redirect to `verify/{authNo}`.
- [ ] Keep `verify/document/{token}` unchanged.

**Out of scope (do NOT build):**
- [ ] No admin-panel verification UI; leave the admin scanner unchanged.
- [ ] Optional read-only backfill command (§10) — deferred.

---

## 13. Decision log (from review)

| # | Question | Decision |
|---|---|---|
| 1 | Auth No length (10 vs 12)? | **12 chars** (6-char random sequence). |
| 2 | Storage approach? | **New central registry table** `document_authentications`. |
| 3 | Duplicate coding? | **`DP` code** per DOCX, linked to original via `original_auth_no`, status Duplicate/Reissued. |
| 4 | Legacy already-issued documents? | **Option A** — never changed; indexed only, keep existing codes. No mismatch with physical copies. |
| 5 | Do old + new documents both still verify? | **Yes** — old token route kept for legacy; new Auth-No route added for new docs; additive, nothing removed. |
| 7 | Phasing | **Both built now.** Phase 1 = generate + store + print codes (all 3 sections). Phase 2 = **public** Auth-No verify page (registry-driven, spec §8). No admin-panel UI; backfill deferred. |
| 8 | Is the verify page a copy of the old-student page? | **No.** It is keyed by the **Auth No** and reads the `document_authentications` registry (spec §8). The old token page is unrelated and kept only for legacy docs. |
| 9 | Do duplicates print their own code? | **Yes.** Duplicate renderers `View::share('authOverride', <DP row>)`; `_auth-strip` prefers it, so the duplicate prints its DP Auth No./barcode/QR and verifies as **DUPLICATE** (original untouched). |
| 10 | Legacy-number hiding also covers `serial_no`? | **Yes (fixed).** The first display-pass hid the `*_no` fields but left the legacy 5-digit `serial_no` showing as "SR. NO:" on the institute LOR/MOI/Migration/Consolidated/Cert views (G2/new). These now resolve the registry Document Serial No. (via `forSource`, or `authOverride` for duplicates) instead. |
| 11 | Local-only reset (2026-10-09) | Feature is local-only (not in production). Owner reset ALL G2/new document data + the whole `document_authentications` registry to a clean slate. Truncated the 22-26/new per-type tables + registry; deleted section IN ('22_26','new') rows from the shared `old_transcripts`/`attendance_records` (+their subjects). **Preserved:** old transcripts (section='old'), `old_duplicate_*`, `clg_certificate`. |
| 12 | OLD transcripts adopt the Auth No. system | Owner decision: **old transcripts only** (not other old doc types). Generation already wired (approve uses `$transcript->section`). Display now shows the registry serial (RA/RAHSC) on `old-student-transcript` + `institute-transcript-view`, in the admin/institute old-transcript list columns, and the approval message; legacy `transcript_no` is kept in DB but no longer shown for old transcripts. Existing approved old transcripts backfilled (`docauth:backfill --section=old`). |
| 13 | Old-transcript **duplicates** adopt the rule too | Owner follow-up. `registerDuplicateAuth` already mints a DP row for old duplicates (section 'old'); `viewOldDuplicate` shares it as `$authOverride` so the rendered duplicate shows its DP serial; and the admin + institute old-duplicate **list columns** now show the registry DP serial (via inline `forSource` / the `listDocNo` + `mapForSources('DP')` map) instead of the legacy `duplicate_no`. Applies to new old-duplicate data going forward. |
| 14 | All transcript DATA wiped (2026-10-09) | Owner also deleted the remaining old transcripts (section='old', 15 rows + 99 subjects) and their 8 registry rows → `old_transcripts` and `document_authentications` are now empty across all sections. `old_duplicate_*` and `clg_certificate` preserved (note: preserved old-duplicate transcript docs now reference deleted source transcripts). |
| 6 | Scope | **All 3 sections (RA, G2, GN).** New Auth No on every document generated from go-live onward; **no already-generated document is ever modified.** |
| 9 | Document Serial No. `ORG` component? | Per-section, preserving historical branding (guardrail G3): `RAHSC` for old/RA, `GAHSC` for G2/GN. |
| 10 | Verify URL stored on the registry? | `DOCUMENT_VERIFY_URL` (default `https://globechealth.ac.in/verify`) so printed codes always resolve publicly; the QR encodes `{base}/{auth_no}`. |
| 11 | Duplicate of a pre-go-live original (no registry row)? | The duplicate still gets its own `DP`-coded Auth No with status `Duplicate`; `original_auth_no` links back whenever the original has a registry row. The original is never touched. |

---

## 14. Per-section document-type → code map (enumerated)

Each row is a document type the section's panel can generate, mapped to its §3
master code. "Auth-No wired" means the generator calls
`DocumentAuthenticationService::issue()` / `issueDuplicate()` at the moment a
**new** document is generated, so the Auth No + formatted serial + Code 128
barcode + QR are stored and printed. Rows marked *legacy display* were already
generated before go-live and are **never** re-coded (§7, guardrail G1).

### RA — Old students — Rural Allied Healthcare Skill Council of India (`RA`)

| Document type | Code | Generator | Auth-No wired |
|---|---|---|---|
| Transcript | `TR` | `AdminController@ApproveTranscriptFinal` (via `OldTranscriptService`) | ✅ |
| Duplicate (transcript / marksheet / certificate) | `DP` | `AdminController@ApproveOldDuplicateApplication` (via `OldDuplicateService`) | ✅ |
| Attendance Certificate | `AT` | `AdminController@ApproveAttendanceFinal` (section `old`) | ✅ |
| Course certificate (`old-certificate`, `rahsc-certificate`) | `PC` (legacy) | already-generated rows only | legacy display — not re-coded |
| Migration card / transcript card (`migration-card`, `transcript-card`) | `MG` / `TR` (legacy) | already-generated rows only | legacy display — not re-coded |

### G2 — 2022-2026 students — Globe Allied Healthcare Skill Council (`G2`)

| Document type | Code | Generator | Auth-No wired |
|---|---|---|---|
| Transcript | `TR` | `AdminController@Approve226TranscriptFinal` (via `Transcript226Service`) | ✅ |
| LOR | `LR` | `AdminController@Approve226Lor` | ✅ |
| MOI | `MI` | `AdminController@Approve226Moi` | ✅ |
| Migration Card | `MG` | `AdminController@Approve226Migration` | ✅ |
| Consolidated Marksheet | `CM` | `AdminController@Approve226Consolidated` | ✅ |
| Provisional Certificate | `PC` | `AdminController@Approve226Cert('provisional')` | ✅ |
| Character Certificate | `CC` | `AdminController@Approve226Cert('character')` | ✅ |
| Bonafide Certificate | `BC` | `AdminController@Approve226Cert('bonafide')` | ✅ |
| Transfer Certificate | `TC` | `AdminController@Approve226Cert('transfer')` | ✅ |
| Course Completion Certificate | `CT` | `AdminController@Approve226Cert('course_completion')` | ✅ |
| Attendance Certificate | `AT` | `AdminController@Approve226Cert('attendance')` + `ApproveAttendanceFinal` | ✅ |
| Duplicate (any) | `DP` | `AdminController@Approve226Duplicate` (via `Duplicate226Service`) | ✅ |

### GN — New students — Globe Allied Healthcare Skill Council (`GN`)

| Document type | Code | Generator | Auth-No wired |
|---|---|---|---|
| Transcript | `TR` | `AdminController@ApproveNewTranscriptFinal` (via `TranscriptNewService`) | ✅ |
| LOR | `LR` | `AdminController@ApproveNewLor` (`newDocAdminApprove`) | ✅ |
| MOI | `MI` | `AdminController@ApproveNewMoi` | ✅ |
| Migration Card | `MG` | `AdminController@ApproveNewMigration` | ✅ |
| Consolidated Marksheet | `CM` | `AdminController@ApproveNewConsolidated` | ✅ |
| Provisional Certificate | `PC` | `AdminController@ApproveNewCert('provisional')` | ✅ |
| Character Certificate | `CC` | `AdminController@ApproveNewCert('character')` | ✅ |
| Bonafide Certificate | `BC` | `AdminController@ApproveNewCert('bonafide')` | ✅ |
| Transfer Certificate | `TC` | `AdminController@ApproveNewCert('transfer')` | ✅ |
| Course Completion Certificate | `CT` | `AdminController@ApproveNewCert('course_completion')` | ✅ |
| Attendance Certificate | `AT` | `AdminController@ApproveNewCert('attendance')` + `ApproveAttendanceFinal` | ✅ |
| Duplicate (any) | `DP` | `AdminController@ApproveNewDuplicate` | ✅ |

> **Document Fee (`DF`)** is a fee configuration, not a generated document, so it
> carries no Auth No. **`StudentDocumentService`, `InstituteDocumentService` and
> `OldStudentDocumentService`** are the generic document stores for legacy
> ID-cards/marksheets; those documents are not part of the per-type Auth-No set
> and are left unchanged (their existing `verify/document/{token}` path is kept).

### Rendering

The printed Auth No + serial + Code 128 barcode + QR are rendered by the shared
partial `resources/views/verification/_auth-strip.blade.php`, included in the
approved-document views (`institute/226-cert-view`, `institute/226-consolidated-view`,
the matching `new-*` views, the transcript views and the attendance print page).
The partial renders **nothing** when no registry row exists for the source row,
so already-generated documents are untouched.

The **LOR, MOI and Migration** views (`institute/226-{lor,moi,migration}-view` and
the three matching `new-*` views) print the registry data inside the official
document design instead: they extend the shared sheet
`resources/views/institute/partials/gahsc-document.blade.php`, which resolves the
candidate, the council header (`admin_info`), the signatory/seal (`add_sign`),
the Ref. No. / serial / Code 128 barcode / verification QR
(`document_authentications`) and the exam/result dates (the student's marksheet
rows). Duplicates keep working: the shared `authOverride` registry row is
preferred over the source row, so a duplicate prints its own `DP` Auth No.
When no registry row exists the sheet falls back to the document's legacy
`*_no` / `barcode` columns, so already-generated documents still print.

### Remaining open items

- Whether the admin needs a UI to **cancel/reissue** (set `status`) a document.
  The public page already resolves Cancelled / Duplicate / Reissued from `status`.
- Optional read-only backfill of already-generated documents (§10) — still deferred.
