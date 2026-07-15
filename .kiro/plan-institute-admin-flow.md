# Institute ↔ Admin Student Flow — Complete Plan

---

## WHAT IS ALREADY DONE (from git diff)

| Done | Detail |
|---|---|
| ✅ Model fillable | `marksheet_status`, `marksheet_rejected_reason` added to `InstituteStudentPersonalDetails` |
| ✅ Migration created | `marksheet_status` ENUM + `marksheet_rejected_reason` on `institutestudentpersonaldetails` |
| ✅ `SubmitMarksheetForApproval` route + method | `POST institute/marksheet/submit/{enrollmentno}` → sets `marksheet_status = submitted` |
| ✅ Institute admission form — status table | Below the admission form in `v-pills-new-students`, shows all submitted students with Pending/Approved/Rejected badge and rejection reason |
| ✅ Marks entry tab — `marksheet_status` column | `institute-date-entry.blade.php` + marks entry in `institute/dashboard.blade.php` now show Pending/Awaiting Review/Approved/Rejected badge |
| ✅ Marksheet edit page — "Submit for Admin Approval" button | `institute/marksheet-edit-page.blade.php` has Save + Submit for Approval buttons |
| ✅ Admin admission table — filter | Institute name dropdown + search input added to `institute-admission.blade.php`, JS filter logic in `admin-js.blade.php` |

---

## WHAT IS MISSING (gaps identified)

### GAP 1 — Admin: No marksheet pending/approved sections in admin panel
The admin has NO place to see submitted marksheets, approve or reject them.
`admin-navsubmenu.blade.php` still does NOT have "marksheet pending" or "marksheet approved" items.
`dashboard.blade.php` still does NOT have those section divs.
`AdminController.php` has NO `FetchPendingMarksheets`, `ApproveMarksheet`, `RejectMarksheet` methods.
There are NO routes for those.

### GAP 2 — Institute: No "marksheet review" tab for rejected marksheets
When admin rejects a marksheet, the institute currently:
- CAN see "Rejected" badge in the marks entry table
- But there is NO dedicated section showing ALL rejected marksheets with reason + edit button grouped together

### GAP 3 — Admin admission table filter is CLIENT-SIDE only
The current filter hides/shows rows using JS data attributes. This means:
- It only works on the students already loaded on page load
- No AJAX fetch — still server-rendered via Blade
- Works fine as-is since all institute students load at page start
- **No change needed here** — this is acceptable

### GAP 4 — Marks entry action column does NOT respect `marksheet_status`
Currently in the institute marks entry tab, the action column always shows the edit button regardless of `marksheet_status`.
- If `marksheet_status = submitted` → institute should NOT be able to re-edit (awaiting review)
- If `marksheet_status = approved` → institute should NOT be able to re-edit
- If `marksheet_status = rejected` → institute CAN edit (with Edit & Resubmit button)
- If `marksheet_status = pending/null` → institute CAN enter marks (Enter Marks button)

### GAP 5 — Admin date entry (marksheet entry) section has no guard
Admin's "new student date entry" section (`nav-institute-approve-view`) links directly to the admin marksheet edit page for ALL approved students — but this is the ADMIN's own marks entry (not institute's). This flow is separate and doesn't need to change.

### GAP 6 — After admin approves marksheet — institute "download" tab shows regardless
The download tab currently shows all `status = approved` students. It should ideally only let you view the final marksheet when `marksheet_status = approved` too. Minor UX improvement.

---

## THE COMPLETE FLOW (step by step)

```
STEP 1: Institute applies for student
  → InstituteStudentPersonalDetails.status = null (pending)
  → Admin sees it in "new student admission" section with filter

STEP 2: Admin approves admission
  → InstituteStudentPersonalDetails.status = 'approved'
  → Institute sees "Approved" badge in their status table
  → Marks entry tab now shows this student (marksheet_status = null/pending)

  [OR] Admin rejects admission
  → InstituteStudentPersonalDetails.status = 'reject'
  → Institute sees "Rejected" badge + reason in their status table
  → Student does NOT appear in marks entry tab

STEP 3: Institute enters marks
  → Opens marksheet-edit-institute in new tab
  → Enters marks → clicks "Save" (just saves, no submission)
  → Clicks "Submit for Admin Approval"
  → InstituteStudentPersonalDetails.marksheet_status = 'submitted'
  → Student row in marks entry tab shows "Awaiting Review" badge (edit disabled)

STEP 4: Admin reviews submitted marksheet
  → Admin sees student in "marksheet pending" section
  → Clicks "View Marksheet" → opens marksheet in new tab
  → Clicks "Approve" → marksheet_status = 'approved'
    [OR]
  → Clicks "Reject" → modal appears, enters reason
  → marksheet_status = 'rejected', marksheet_rejected_reason = reason

STEP 5a: Marksheet approved
  → Student appears in "marksheet approved" section in admin panel
  → Institute marks entry tab shows "Approved ✓" (no edit)
  → Institute download tab shows the marksheet link

STEP 5b: Marksheet rejected
  → Institute's marks entry tab shows "Rejected" badge + rejection reason
  → Institute's "marksheet review" tab shows this student with Edit button
  → Institute clicks Edit → opens marksheet-edit-institute in new tab
  → Institute re-edits → clicks "Submit for Admin Approval" again
  → marksheet_status = 'submitted' → loop back to STEP 4
```

---

## WHAT NEEDS TO BE BUILT NOW

---

## PART A — Backend

### A1 — AdminController: 3 new methods

**`FetchPendingMarksheets()`**
```
GET /admin/institute-marksheet/pending
Query: ?institute=X (filter) ?search=Y (enrollment/name search)
Returns: students where marksheet_status = 'submitted'
Fields: id, applicant_enrollment_no, applicant_first_name, applicant_last_name,
        institute_name, applicant_course, applicant_course_session, marksheet_status
```

**`ApproveMarksheet(string $enrollmentNo)`**
```
POST /admin/institute-marksheet/approve/{enrollmentNo}
Action: InstituteStudentPersonalDetails.marksheet_status = 'approved'
        clear marksheet_rejected_reason
Returns: JSON success
```

**`RejectMarksheet(Request $request, string $enrollmentNo)`**
```
POST /admin/institute-marksheet/reject/{enrollmentNo}
Body: reason (required, min:10)
Action: marksheet_status = 'rejected'
        marksheet_rejected_reason = reason
Returns: JSON success
```

**`FetchApprovedMarksheets()`**
```
GET /admin/institute-marksheet/approved
Query: ?institute=X ?search=Y
Returns: students where marksheet_status = 'approved'
Same fields as FetchPendingMarksheets
```

### A2 — Routes (4 new admin routes)
```php
Route::get("admin/institute-marksheet/pending", "FetchPendingMarksheets")->name("admin-marksheet-pending");
Route::get("admin/institute-marksheet/approved", "FetchApprovedMarksheets")->name("admin-marksheet-approved");
Route::post("admin/institute-marksheet/approve/{enrollmentNo}", "ApproveMarksheet")->name("admin-marksheet-approve");
Route::post("admin/institute-marksheet/reject/{enrollmentNo}", "RejectMarksheet")->name("admin-marksheet-reject");
```

---

## PART B — Admin Panel UI

### B1 — `admin-navsubmenu.blade.php`
Add to `#institutes-navsubmenu`:
```html
<li class="... nav-institute-marksheet-pending">
    <i class="bi bi-hourglass-split me-2"></i>marksheet pending
</li>
<li class="... nav-institute-marksheet-approved">
    <i class="bi bi-check-circle me-2"></i>marksheet approved
</li>
```

### B2 — `dashboard.blade.php` (admin)
Add 2 new section divs alongside the other institute sections:

**Marksheet Pending Section** (`.nav-institute-marksheet-pending-view`)
```
┌─────────────────────────────────────────────────────────────┐
│  Marksheet Pending Review                                   │
│                                                             │
│  Filter: [Institute ▼]  [Search enrollment/name...]        │
│                                                             │
│  Table (AJAX-loaded):                                       │
│  # | Enroll No | Name | Institute | Course | Session | Action│
│                       [View Marksheet] [Approve] [Reject]   │
└─────────────────────────────────────────────────────────────┘
```

**Marksheet Approved Section** (`.nav-institute-marksheet-approved-view`)
```
┌─────────────────────────────────────────────────────────────┐
│  Marksheet Approved                                         │
│                                                             │
│  Filter: [Institute ▼]  [Search enrollment/name...]        │
│                                                             │
│  Table (AJAX-loaded):                                       │
│  # | Enroll No | Name | Institute | Course | Session | Action│
│                       [View Marksheet]                      │
└─────────────────────────────────────────────────────────────┘
```

### B3 — `admin-js.blade.php`
Add to `navItems` array:
```js
{ nav: '.nav-institute-marksheet-pending',  view: '.nav-institute-marksheet-pending-view'  },
{ nav: '.nav-institute-marksheet-approved', view: '.nav-institute-marksheet-approved-view' }
```

Add functions:
- `loadMarksheetPendingTable()` — AJAX GET to `admin-marksheet-pending`
- `loadMarksheetApprovedTable()` — AJAX GET to `admin-marksheet-approved`
- Approve button click → POST to `admin-marksheet-approve/{enrollmentNo}` → reload table
- Reject button click → open reject modal → POST to `admin-marksheet-reject/{enrollmentNo}` → reload table
- Filter inputs trigger re-fetch with query params
- Nav click `.nav-institute-marksheet-pending` → call `loadMarksheetPendingTable()`
- Nav click `.nav-institute-marksheet-approved` → call `loadMarksheetApprovedTable()`

### B4 — `admin-popups.blade.php`
Add reject marksheet modal:
```html
#rejectMarksheetModal
  - hidden input: enrollment_no
  - textarea: reason (min 10 chars, required)
  - Confirm Reject button
```

---

## PART C — Institute Panel UI

### C1 — `institute/dashboard.blade.php` sidebar
Add new sidebar button:
```html
<button id="v-pills-marksheet-review-tab"
        data-bs-target="#v-pills-marksheet-review"
        ...>
    marksheet review
</button>
```

### C2 — `institute/dashboard.blade.php` — Marks Entry Tab Action Column FIX
Currently the marks entry tab always shows the same edit button.
Change the action column logic based on `marksheet_status`:

```
marksheet_status = null/pending:
    → [Enter Marks] button → opens marksheet-edit-institute in new tab

marksheet_status = submitted:
    → badge "Awaiting Admin Review" (no button, greyed out)

marksheet_status = approved:
    → badge "✓ Approved" (green, no edit button)

marksheet_status = rejected:
    → badge "Rejected" (red)
    → [Edit & Resubmit] button → opens marksheet-edit-institute in new tab
    → Show rejection reason as tooltip or small text below
```

### C3 — `institute/dashboard.blade.php` — New "Marksheet Review" Tab Pane
Add new tab pane `#v-pills-marksheet-review`:

```
┌─────────────────────────────────────────────────────────────┐
│  Marksheet Review (Rejected by Admin)                       │
│                                                             │
│  ⚠ These marksheets were rejected by admin.                 │
│  Review the reason, edit the marksheet, and resubmit.       │
│                                                             │
│  Table (server-rendered from $instituteStudents):           │
│  # | Enrollment No | Name | Course | Rejection Reason | Action│
│                                          [Edit & Resubmit]  │
└─────────────────────────────────────────────────────────────┘
```

Filter: only show rows where `marksheet_status = 'rejected'`
Action: opens `marksheet-edit-institute/{enrollmentNo}` in new tab

### C4 — `institute/institute-js.blade.php` (no change needed for review tab — server-rendered)
The "marksheet review" tab is server-rendered from `$instituteStudents` filtered by `marksheet_status = rejected`, so no AJAX needed.

---

## PART D — Edge Cases & Guards

| Scenario | Handling |
|---|---|
| Institute tries to re-submit marksheet already `submitted` | `SubmitMarksheetForApproval` should check: if already `submitted` or `approved`, return error — cannot re-submit |
| Admin rejects a marksheet that was already approved | `RejectMarksheet` should only act on `submitted` status — prevent re-rejecting approved ones |
| Institute edits marks AFTER `marksheet_status = approved` | The "Enter Marks" button is NOT shown for `approved` — but if they navigate directly to the URL, `InstituteMarksheetEntry` should block saving if `marksheet_status = approved` |
| Admin tries to approve/reject a marksheet that isn't `submitted` | `ApproveMarksheet` and `RejectMarksheet` check status is `submitted` before acting |
| Student is `rejected` (admission) but somehow has marks | Marks entry tab only shows `status = approved` students — admission rejected students never appear there |

---

## FILES TO CHANGE

| File | Change |
|---|---|
| `AdminController.php` | Add `FetchPendingMarksheets`, `FetchApprovedMarksheets`, `ApproveMarksheet`, `RejectMarksheet` |
| `InstituteController.php` | Add guard in `SubmitMarksheetForApproval` (block re-submit if already submitted/approved); add guard in `InstituteMarksheetEntry` (block save if approved) |
| `routes/web.php` | Add 4 new admin routes |
| `admin-navsubmenu.blade.php` | Add 2 nav items under institutes |
| `dashboard.blade.php` (admin) | Add 2 new section divs |
| `admin-js.blade.php` | navItems entries + AJAX load + approve/reject handlers |
| `admin-popups.blade.php` | Add reject marksheet modal |
| `institute/dashboard.blade.php` | Fix marks entry action column; add marksheet review tab pane + sidebar button |

---

## IMPLEMENTATION ORDER

1. `AdminController.php` — 4 new methods
2. `routes/web.php` — 4 new routes
3. `InstituteController.php` — add guards
4. `admin-navsubmenu.blade.php` — 2 new nav items
5. `admin-popups.blade.php` — reject marksheet modal
6. `dashboard.blade.php` (admin) — 2 new sections
7. `admin-js.blade.php` — navItems + AJAX + handlers
8. `institute/dashboard.blade.php` — fix marks entry action column + marksheet review tab
