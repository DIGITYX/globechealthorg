# PRODUCTION DEPLOYMENT — Old Student Integration (34 Legacy Students) + Academic 22-26

> **Read this BEFORE touching production.** This document is the exact, ordered checklist to
> push the old-student feature **and the Academic 22-26 menu** from local (`globalc` DB, branch
> `old`) to production **without breaking the flow**.
>
> Companion doc: [`OLD_STUDENT_INTEGRATION.md`](./OLD_STUDENT_INTEGRATION.md) — explains the
> architecture, field mapping and the import commands in detail.
>
> 🖥️ **You work on the production server via Putty (SSH).** All `php artisan ...` and `mysql ...`
> commands below are run from the project root after logging in with Putty.

---

## 0. TL;DR — the two ways to get data to production

| Option | What you do | When to use |
|---|---|---|
| **A — Import pipeline on prod** (recommended) | Push SQL files to prod root → import 4 source tables into prod DB → run the `clg:` artisan commands on prod. | Always works, no dumps, data is generated fresh on prod. |
| **B — Your plan: clean local → dump tables → import into prod** | On local: clean dummy data → re-import fresh → `mysqldump` the **exact tables** → copy image folders → import into prod DB. | When you want to move the *final verified* local data as-is. |

Both options share the same **base steps** (§3). Option A is safer and is what the import
commands were built for. Option B is fine **if** you follow the table list and gotchas in §5–§9.

> ⚠️ **762-student section (`clg_certificate` + `clg_online_verification`) is OUT OF SCOPE.**
> Do NOT import, dump, truncate or modify those tables. The admin "old students view - old"
> and institute "old students view" tabs keep reading them exactly as they work today.

**Academic 22-26 scope (this deploy):** new admin menu "Academics 22-26" (copy of academic old)
with 9 submenus. Data comes from the **same 2 SQL files** already used by academic-old
(`clg_department_old.sql` + `clg_skill_development.sql`), imported into 2 new tables
(`clg_department_22_26`, `clg_skill_development_22_26`) via `php artisan academic:import-226`.
The other 6 `_22_26` tables are UI-managed (no SQL file) — see §5 for the dump path.

---

## 1. What to push (code) — `git add + commit + push` on branch `old`

Run locally:

```bash
git add -A
git commit -m "Old student integration + marksheet flow fixes + academic 22-26"
git push origin old
```

**Key files in this feature (make sure they are in the commit):**

| Area | Files |
|---|---|
| Import commands | `app/Console/Commands/ImportClgOldAdmissions.php`, `ImportClgOldMarksheets.php`, `ImportClgInstitutes.php`, `ImportClgCertificateImages.php`, `ImportClgAdmissionImages.php`, **`ImportAcademic226.php` (NEW — `academic:import-226`)** |
| Migrations | `2026_08_06_000001_create_institute_legacy_data_table.php`, `2026_08_06_000002_add_legacy_clg_admission_id_to_oldstudents_fromnew_institute_table.php`, `2026_08_06_000003_create_legacy_marksheet_data_table.php`, `2026_08_06_000004_add_row_key_to_legacy_marksheet_data_table.php`, **`2026_08_10_170241_create_academic_226_tables.php` (NEW — creates all 8 `_22_26` tables)**, `2026_08_10_180000_add_new_fee_to_old_center_fees_22_26.php` (NEW — adds `new_fee` column to `old_center_fees_22_26`), **`2026_08_11_170000_restore_migrated_columns_on_academic_old_tables.php` (NEW — re-adds `is_visible`/`department_content` to `clg_department_old` + `department` to `clg_skill_development` lost by SQL re-import, backfills course→dept) |
| Services | `app/Services/OldMarksheetNumberService.php` (new), `app/Services/ClgOldStudentViewService.php` |
| Models | `app/Models/ClgOnlineVerification.php`, `InstituteLegacyData.php`, edits to `OldStudentfromInstituteNew.php`, **`ClgDepartment226.php`, `ClgSkillDevelopment226.php`, `ClgSession226.php`, `ClgBatchSchedule226.php`, `ClgOccupied226.php`, `ClgExamHeld226.php`, `ClgSubject226.php`, `OldCenterFee226.php` (NEW — 22-26)** |
| Controllers | `app/Http/Controllers/AdminController.php`, `InstituteController.php`, `Controller.php` |
| Views/JS | `resources/views/admindashboard/*` (dashboard, admin-js, admin-navsubmenu, admin-old-marksheet-edit), `resources/views/institute/*` (dashboard, institute-js, old-marksheet-semester-view), `resources/views/components/*` (old-student-view, new-old-students-view, old-marksentry-certificategenerate, **`academics-22-26-*.blade.php` (9 files) + `departments-226-view.blade.php` (NEW)**), `routes/web.php` |
| Docs | `OLD_STUDENT_INTEGRATION.md`, `PRODUCTION_DEPLOYMENT.md` |

> 💡 The 16 `.sql` data files in root are **untracked** (`git status` shows them as `??`) —
> they are **not** pushed by git. They must be **uploaded separately** (see §2). Same for
> `student.zip` (686 MB — too big for git).

---

## 2. Upload data files to the project root on production

Upload these to the **same folder as `artisan`** (project root) on the server:

```
clg_admission_old.sql              ← 34 legacy students (source)
clg_department_old.sql             ← academic-old departments (ALSO feeds 22-26)
clg_subject_old.sql                ← academic-old subjects
clg_skill_development.sql          ← academic-old courses (ALSO feeds 22-26)
clg_old_marksheet_data_first.sql   ← marksheet headers 1st year
clg_old_marksheet_detail_first.sql ← subject marks 1st year
clg_old_marksheet_data_second.sql
clg_old_marksheet_detail_second.sql
clg_old_marksheet_data_third.sql
clg_old_marksheet_detail_third.sql
clg_old_marksheet_data_forth.sql
clg_old_marksheet_detail_forth.sql
clg_old_marksheet_data_fifth.sql
clg_old_marksheet_detail_fifth.sql
clg_old_marksheet_data_sixth.sql
clg_old_marksheet_detail_sixth.sql
student.zip                        ← student photos/documents (~686 MB)
```

> ⚠️ `clg_centerlist.sql` (institutes) is **not present in root anymore**. The institutes
> (SMEG EDULABS etc.) were imported locally earlier. If you need them on prod, either:
> - restore `clg_centerlist.sql` to root and run `php artisan clg:import-institutes`, **or**
> - dump `add_institute` (only the new rows) + `institute_legacy_data` from local (Option B).

---

## 3. Base steps on production (BOTH options)

```bash
cd /path/to/project

# 1) Deploy code (git pull on prod, or upload files)
git pull origin old          # or copy the pushed files

# 2) Install dependencies
composer install --no-dev --optimize-autoloader    # first deploy
# composer dump-autoload -o                         # later deploys

# 3) Verify .env database credentials point to the prod DB

# 4) Run migrations (creates: institute_legacy_data, legacy_marksheet_data,
#    adds legacy_clg_admission_id to oldstudents_fromnew_institute, adds row_key,
#    and the 8 academic 22-26 tables: clg_department_22_26, clg_skill_development_22_26,
#    session_22_26, batch_schedule_22_26, occupied_22_26, exam_held_22_26,
#    old_center_fees_22_26, clg_subject_22_26)
php artisan migrate --force

# 5) Storage link (needed for student photos served from /storage/old_student/...)
php artisan storage:link

# 6) Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

**Expected after migrate:** `legacy_marksheet_data`, `institute_legacy_data` tables exist;
`oldstudents_fromnew_institute.legacy_clg_admission_id` column exists; all 8 `_22_26` tables exist.

---

## 4. Option A — Import pipeline directly on production (RECOMMENDED)

Do these **in order**. Every command is **idempotent** (safe to re-run — no duplicates).

### Step A1 — Import the 4 source tables into the prod DB

These SQL files contain `CREATE TABLE` + `INSERT` (phpMyAdmin dumps, **no DROP TABLE**), so the
tables must **not exist yet** on prod, or you drop them first.

Via phpMyAdmin (Import tab) — easiest:
```
clg_admission_old.sql    → table clg_admission_old
clg_department_old.sql   → table clg_department_old
clg_subject_old.sql      → table clg_subject_old
clg_skill_development.sql→ table clg_skill_development
```

Or via CLI (adjust credentials):
```bash
mysql -u USER -p DBNAME < clg_admission_old.sql
mysql -u USER -p DBNAME < clg_department_old.sql
mysql -u USER -p DBNAME < clg_subject_old.sql
mysql -u USER -p DBNAME < clg_skill_development.sql
```

> The 12 marksheet `.sql` files are **NOT imported into the DB** — the import command reads
> them **from the project root** and parses them directly. Just leave them in root.

### Step A2 — Import the 34 legacy students

```bash
php artisan clg:import-old-admissions --dry-run   # preview (reads clg_admission_old table)
php artisan clg:import-old-admissions             # import → oldstudents_fromnew_institute (approved)
```

### Step A3 — Import the legacy marksheets

```bash
php artisan clg:import-old-marksheets --dry-run   # preview counts
php artisan clg:import-old-marksheets             # → old_marksheet_semesters + old_marksheet_submits + legacy_marksheet_data
```

### Step A4 — Extract student photos/documents

```bash
php artisan clg:import-student-images             # reads student.zip → storage old_student/ + old_student_new/
```

### Step A5 — (only if institutes needed) import institutes

```bash
php artisan clg:import-institutes                 # needs clg_centerlist.sql in root
```

### Step A6 — Import Academic 22-26 data (departments + courses)

> ⚠️ This command is **NOT idempotent** — if you re-run it, pass `--clean` first or it will
> error on duplicate ids.

```bash
# Reads the 2 SQL files from the project root (clg_department_old.sql + clg_skill_development.sql)
# → fills clg_department_22_26 (1 row) + clg_skill_development_22_26 (241 rows)
php artisan academic:import-226
```

| Flag | Effect |
|---|---|
| *(none)* | Import departments + courses (explicit ids from the SQL) |
| `--clean` | **Truncate `clg_department_22_26` + `clg_skill_development_22_26` first**, then re-import fresh |

> The other 6 `_22_26` tables (session, batch, occupied, exam held, center fees, subjects) have
> **no SQL file** — they are UI/DB-managed. If prod needs their data, use Option B (§5).

### Step A7 — Verify (see §7)

---

## 5. Option B — YOUR PLAN: clean local → dump exact tables → import into prod

This is what you described: *“after testing the old student flow, delete all data from related
tables, reset, import as required, then take the local tables and import into prod DB.”*

### Step B1 — Clean the local DB (remove test/dummy data)

```bash
# 1) Re-import legacy students fresh (wipes previous import + your test edits on them)
php artisan clg:import-old-admissions --clean

# 2) Re-import legacy marksheets fresh
php artisan clg:import-old-marksheets --clean

# 3) Delete DUMMY students (anything not legacy) + their marksheets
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
DB::table('oldstudents_fromnew')->delete(); // admin-side dummy old students (empty in prod flow)
```

> ⚠️ Run this only on the **local test DB**. Expected after clean: **34 legacy students, 0 dummy**.

**Academic 22-26 (Optional B1):** re-import the SQL-sourced tables fresh to wipe local test edits:
```bash
php artisan academic:import-226 --clean    # wipes + re-imports clg_department_22_26 + clg_skill_development_22_26
```
> The other 6 `_22_26` tables have no SQL source — if you added test rows to them locally,
> delete them manually (tinker/phpMyAdmin) before dumping, or they will carry into prod.

### Step B2 — Verify local counts (§7) before dumping

### Step B3 — Dump the EXACT tables (NOT the whole DB!)

```bash
mysqldump -u root -p globalc \
  clg_admission_old \
  clg_department_old \
  clg_subject_old \
  clg_skill_development \
  oldstudents_fromnew_institute \
  old_marksheet_semesters \
  old_marksheet_submits \
  legacy_marksheet_data \
  > old_student_prod_upload.sql
```

**Also dump these if your prod DB does not already have them** (academic-old reference data —
no SQL files exist for them locally, they are UI/DB-managed):
```bash
mysqldump -u root -p globalc \
  session_old batch_schedule_old occupied_old exam_held_old \
  > academic_old_ref_prod_upload.sql
```

**Academic 22-26 tables** (all 8 — dump these if prod needs the UI-managed data too):
```bash
mysqldump -u root -p globalc \
  clg_department_22_26 \
  clg_skill_development_22_26 \
  session_22_26 \
  batch_schedule_22_26 \
  occupied_22_26 \
  exam_held_22_26 \
  old_center_fees_22_26 \
  clg_subject_22_26 \
  > academic_226_prod_upload.sql
```
> If you only need the SQL-sourced data (dept + courses), just dump the first two tables — or
> use Option A (`academic:import-226` on prod).

**If you need the legacy institutes too** (SMEG EDULABS, code `RAHSC/KL/101`, id=4, plus ids 5–6):

> ⚠️ **Never dump the whole `add_institute` table** — prod already has its own institutes (ids 1–3
> on local = GIT00101 / GIT00102 etc.) and a full dump would clash on primary keys or overwrite them.
> Dump **only the legacy institutes** by id, plus their legacy archive rows:
```bash
# Local — only the 3 imported legacy institutes (adjust ids if they differ on your local)
mysqldump -u root -p globalc add_institute --where="id IN (4,5,6)" > institutes_prod_upload.sql
mysqldump -u root -p globalc institute_legacy_data --where="institute_id IN (4,5,6)" >> institutes_prod_upload.sql
```

### Step B4 — Copy image folders (NOT in the DB!)

Photos are **files, not DB rows** — a dump will NOT carry them. Copy from local:

```
public/storage/old_student/      → 646 files
public/storage/old_student_new/  → 2461 files
```

Upload both folders into prod `storage/app/public/` (then `php artisan storage:link` makes
`public/storage` point at them). On local these live under `public/storage/` (Windows/XAMPP
quirk); on Linux prod the real location is `storage/app/public/`.

### Step B5 — Import the dumps into prod DB

> **Order matters because of foreign keys** (verified in the schema):
> - `old_marksheet_semesters.exam_held_id → exam_held_old` — so **academic ref must be imported FIRST**
> - `institute_legacy_data.institute_id → add_institute` — so **institutes must be imported FIRST**

```bash
# On prod:
mysql -u USER -p DBNAME <<'SQL'
SET FOREIGN_KEY_CHECKS=0;   -- safety: lets dumps import in any order
SQL

mysql -u USER -p DBNAME < academic_old_ref_prod_upload.sql      # exam_held_old etc. FIRST
mysql -u USER -p DBNAME < institutes_prod_upload.sql            # add_institute BEFORE institute_legacy_data
mysql -u USER -p DBNAME < old_student_prod_upload.sql           # students, semesters, subjects, archive
mysql -u USER -p DBNAME < academic_226_prod_upload.sql          # 22-26 tables (if you created this dump)

mysql -u USER -p DBNAME -e "SET FOREIGN_KEY_CHECKS=1;"
```

Then run migrations if not done (§3):
```bash
php artisan migrate --force
php artisan storage:link
```

### Step B6 — Verify on prod (§7)

---

## 6. Table-by-table reference (what each table is & where it comes from)

| Table | Rows (local) | Source | How it reaches prod |
|---|---|---|---|
| `clg_admission_old` | 43 (36 w/ enrollment) | `clg_admission_old.sql` | Raw SQL import (§4.A1) or dump (§5.B3) |
| `clg_department_old` | 2 | `clg_department_old.sql` | Raw SQL import / dump |
| `clg_subject_old` | 36 | `clg_subject_old.sql` | Raw SQL import / dump |
| `clg_skill_development` | 241 | `clg_skill_development.sql` | Raw SQL import / dump |
| `session_old` | 2 | academic-old UI/DB | Dump from local (no SQL file) |
| `batch_schedule_old` | 78 | academic-old UI/DB | Dump from local (no SQL file) |
| `occupied_old` | 5 | academic-old UI/DB | Dump from local (no SQL file) |
| `exam_held_old` | 2 | academic-old UI/DB | Dump from local (no SQL file) |
| `oldstudents_fromnew_institute` | 37 (34 legacy + 3 dummy) | `clg:import-old-admissions` | Command (§4.A2) or dump after clean (§5.B3) |
| `old_marksheet_semesters` | 64 (58 legacy + 6) | `clg:import-old-marksheets` | Command (§4.A3) or dump after clean |
| `old_marksheet_submits` | 340 (310 legacy + 30) | `clg:import-old-marksheets` | Command (§4.A3) or dump after clean |
| `legacy_marksheet_data` | 368 | `clg:import-old-marksheets` (archive) | Command (§4.A3) or dump |
| `add_institute` | 5 | existing + `clg:import-institutes` | Only the new rows (SMEG id=4 etc.) |
| `institute_legacy_data` | 22 | `clg:import-institutes` | Dump or command (needs clg_centerlist.sql) |
| `clg_department_22_26` | 1 | `clg_department_old.sql` | `academic:import-226` (§4.A6) or dump (§5.B3) |
| `clg_skill_development_22_26` | 241 | `clg_skill_development.sql` | `academic:import-226` (§4.A6) or dump (§5.B3) |
| `session_22_26` | UI-managed | admin panel (academics 22-26 → session) | **Dump from local** (no SQL file) |
| `batch_schedule_22_26` | UI-managed | admin panel (batch schedule) | **Dump from local** (no SQL file) |
| `occupied_22_26` | UI-managed | admin panel (occupied) | **Dump from local** (no SQL file) |
| `exam_held_22_26` | UI-managed | admin panel (exam held) | **Dump from local** (no SQL file) |
| `old_center_fees_22_26` | UI-managed | admin panel (add/view center fee) | **Dump from local** (no SQL file) |
| `clg_subject_22_26` | UI-managed | (reserved — future syllabus view) | **Dump from local** (no SQL file) |
| `clg_certificate` / `clg_online_verification` | 678 / 769 | **762-section — OUT OF SCOPE** | **Do NOT touch** |

> After cleaning dummy rows locally the expected numbers are exactly:
> **34** legacy students · **58** approved semesters · **310** subject rows · **368** archive rows.

---

## 7. Verification checklist (run on the target environment)

```bash
php artisan tinker --execute="
echo 'legacy students: ' . DB::table('oldstudents_fromnew_institute')->whereNotNull('legacy_clg_admission_id')->count() . PHP_EOL;
echo 'approved semesters: ' . DB::table('old_marksheet_semesters')->where('marksheet_status','approved')->count() . PHP_EOL;
echo 'subject rows: ' . DB::table('old_marksheet_submits')->count() . PHP_EOL;
echo 'archive rows: ' . DB::table('legacy_marksheet_data')->count() . PHP_EOL;
echo 'source students: ' . DB::table('clg_admission_old')->count() . PHP_EOL;
"
```

**Expected (prod, clean):** `34 / 58 / 310 / 368 / 43`.

**Academic 22-26 counts:**
```bash
php artisan tinker --execute="
echo '22-26 departments: ' . DB::table('clg_department_22_26')->count() . PHP_EOL;
echo '22-26 courses: ' . DB::table('clg_skill_development_22_26')->count() . PHP_EOL;
"
```

**Expected (Option A):** `1 / 241`.

UI smoke tests:
- **Admin → academic old → old student admission (approved):** 34 rows, all with **Legacy** badge.
- **Admin → old marksheet approved:** 58 semester rows (1st + 2nd Year), each with Exam Held + View.
- **Admin → old marks entry:** all 34 students appear (approved) so admin can fill marks on their behalf.
- **Institute login (SMEG EDULABS) → old student view (approved):** 34 students, no Certificate button.
- **Institute → old marks entry / old result:** marksheets visible; Exam Held dropdown is filtered by course + year + session.
- Photos: `yourdomain.com/storage/old_student/<filename>` loads (proves storage:link + image upload).
- **Admin → Academics 22-26 → add department:** form works; list shows "Skill Development Courses".
- **Admin → Academics 22-26 → view course:** 241 courses, paginated, search + dept filter work.
- **Admin → Academics 22-26 → add course:** department dropdown populated; add succeeds.
- **Admin → Academics 22-26 → session / batch / occupied / exam held / center fee:** each page loads and accepts entries (UI-managed tables).
- **Academic Old menus still work** (same 2 SQL files are shared).

---

## 8. Safety / rollback

| Situation | Action |
|---|---|
| Command ran twice | No duplicates — all `clg:` imports are idempotent. ⚠️ **`academic:import-226` is NOT** — re-run it with `--clean` |
| Wrong data imported | `php artisan clg:import-old-admissions --clean` and `php artisan clg:import-old-marksheets --clean`, then re-import |
| Wrong 22-26 data imported | `php artisan academic:import-226 --clean` (re-imports dept + courses fresh from SQL) |
| Need to abort mid-test | Run §5 Step B1 cleanup; DB returns to pre-feature state (migrations stay) |
| Prod issue after Option B dump | The 16 SQL files + `legacy_marksheet_data` are the insurance — data is recoverable |
| Before any prod DB work | **Take a full prod DB backup first:** `mysqldump -u USER -p DBNAME > backup_before_oldstudent.sql` |

---

## 9. Gotchas — read before you click

1. **762-section untouched.** Never run dumps/imports for `clg_certificate` / `clg_online_verification`.
2. **Images are files, not rows.** A table dump does not include photos — copy
   `old_student/` + `old_student_new/` folders (or re-run `clg:import-student-images` with `student.zip`).
3. **`clg:import-old-admissions` reads the DB table `clg_admission_old`**, not the SQL file.
   The SQL file must be imported into MySQL first (§4.A1). The 12 marksheet files, however, are
   read **from project root** — keep them there.
4. **`add_institute` merge risk (Option B).** Prod already has its own institutes. Never dump/import
   the whole table — dump only the legacy ids (`--where="id IN (4,5,6)"` per §5.B3), keep existing
   IDs intact, and import `add_institute` **before** `institute_legacy_data` (FK constraint).
5. **`oldstudents_fromnew_institute` may already have real rows on prod.** If so, check counts
   before importing a dump — a full-table import could clash on IDs. Prefer Option A on prod in
   that case, or import with `--insert-ignore` (skips rows whose PK already exists).
6. **`clg_centerlist.sql` is missing from root.** Restore it if you want `clg:import-institutes`
   to run on prod; otherwise carry institutes via dump.
7. **Marksheet SQL files have `CREATE TABLE` but no `DROP TABLE`.** Importing them into the DB
   is NOT required (the command parses them), so this only matters for the 4 source tables in §4.A1
   — drop those tables first if they already exist on prod.
8. **After Option B, run `php artisan migrate --force` on prod** if migrations haven't run yet —
   the dump contains data, not schema.
9. **`academic:import-226` reads the 2 SQL files from the project root — do NOT import them into
   MySQL as tables.** (Unlike `clg_admission_old.sql`, these files are parsed by the command.)
10. **`academic:import-226` is NOT idempotent.** Re-run with `--clean` or you'll get duplicate-key errors.
11. **6 of the 8 `_22_26` tables have no SQL source** (session, batch, occupied, exam held, center
    fees, subjects) — they only exist if created in the admin UI. Carry them via Option B dump if
    prod needs them.
12. **The same 2 SQL files also feed academic-old** (`clg_department_old`, `clg_skill_development`).
    The 22-26 command only writes to `_22_26` tables, so academic-old is untouched.

---

## 10. Post-import: what can be deleted from root (and what to keep)

| File(s) in root | Goes where | After a SUCCESSFUL import + verification (§7) you can… |
|---|---|---|
| `clg_admission_old.sql` | imported **into DB** (table `clg_admission_old`) | delete the file — table stays in DB |
| `clg_department_old.sql` | imported **into DB** (academic-old) **AND read from root** by `academic:import-226` (22-26) | ⚠️ delete only **after** both imports verified; keep a backup copy |
| `clg_subject_old.sql` | imported **into DB** | delete the file |
| `clg_skill_development.sql` | imported **into DB** (academic-old) **AND read from root** by `academic:import-226` (22-26) | ⚠️ delete only **after** both imports verified; keep a backup copy |
| 12 marksheet files (`clg_old_marksheet_data_*` / `detail_*`) | read **from root** by `clg:import-old-marksheets` | ⚠️ **KEEP them** — the `--clean` re-import needs them. Keep a backup copy if you must delete from root |
| `clg_centerlist.sql` (if restored) | read **from root** by `clg:import-institutes` | delete after institutes verified (data is in `add_institute` + `institute_legacy_data`) |
| `student.zip` (686 MB) | read **from root** by `clg:import-student-images` | delete after photos verified (images are in `storage/app/public/old_student*`) |

**Rule of thumb:** once the data is safely in the DB and you see the correct counts (§7), the
`.sql` files are no longer needed *in the project root* — but **keep the 12 marksheet files**
(and ideally everything) in a **backup folder outside the repo** so a future `--clean` + re-import
is always possible. In particular `clg_department_old.sql` + `clg_skill_development.sql` are
needed **from root** every time you re-run `academic:import-226 --clean` (and by academic-old).
