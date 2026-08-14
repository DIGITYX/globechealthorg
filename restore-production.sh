#!/usr/bin/env bash
# ═══════════════════════════════════════════════════════════════════════════
# restore-production.sh — Phase 2: wipe local/prod DB and restore REAL data.
#
#   Wipes ALL tables, imports your production backup, re-runs migrations,
#   imports the 10 legacy SQL files, then runs every import command so the
#   app tables are populated from the legacy data (and files are extracted
#   from the zips).
#
#   The 10 SQL files imported here are the REAL legacy files. If you tested
#   with dummy copies, point --sql-dir at a folder containing the real ones
#   (e.g. production-sql/). NEVER let dummy files ride along.
#
# USAGE:
#   bash restore-production.sh /path/to/prod_backup.sql [options]
#
# OPTIONS:
#   --sql-dir DIR   Folder containing the 10 legacy SQL files (default: project root)
#   --skip-backup   Skip the drop + backup import (already restored manually)
#   --skip-migrate  Skip `php artisan migrate`
#   --skip-files    Skip the zip file-extraction commands (storage restored from file backup)
#   --yes           Skip the confirmation prompt
#   --dry-run       Print every step without executing
#
# EXAMPLE:
#   bash restore-production.sh ~/backups/prod_backup.sql --sql-dir production-sql --yes
# ═══════════════════════════════════════════════════════════════════════════
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# ── Options ─────────────────────────────────────────────────────────────────
BACKUP_SQL="${1:-}"
SQL_DIR="$SCRIPT_DIR"
SKIP_BACKUP=0
SKIP_MIGRATE=0
SKIP_FILES=0
ASSUME_YES=0
DRY_RUN=0

shift || true
while [[ $# -gt 0 ]]; do
    case "$1" in
        --sql-dir)    SQL_DIR="$2"; shift 2 ;;
        --skip-backup) SKIP_BACKUP=1; shift ;;
        --skip-migrate) SKIP_MIGRATE=1; shift ;;
        --skip-files) SKIP_FILES=1; shift ;;
        --yes)        ASSUME_YES=1; shift ;;
        --dry-run)    DRY_RUN=1; shift ;;
        *) echo "❌ Unknown option: $1"; exit 1 ;;
    esac
done

# ── DB credentials from .env ────────────────────────────────────────────────
DB_HOST="$(grep -E '^DB_HOST=' .env | head -1 | cut -d= -f2- | tr -d '"' | tr -d "'")"
DB_PORT="$(grep -E '^DB_PORT=' .env | head -1 | cut -d= -f2- | tr -d '"' | tr -d "'")"
DB_NAME="$(grep -E '^DB_DATABASE=' .env | head -1 | cut -d= -f2- | tr -d '"' | tr -d "'")"
DB_USER="$(grep -E '^DB_USERNAME=' .env | head -1 | cut -d= -f2- | tr -d '"' | tr -d "'")"
DB_PASS="$(grep -E '^DB_PASSWORD=' .env | head -1 | cut -d= -f2- | tr -d '"' | tr -d "'")"
DB_PASS="${DB_PASS//\\\$/\\$}"   # keep literal $ in password safe inside heredoc below

# Locate mysql + php. Override with MYSQL_BIN / PHP_BIN if not auto-detected.
MYSQL="${MYSQL_BIN:-}"
if [[ -z "$MYSQL" ]]; then
    for c in mysql /c/xampp/mysql/bin/mysql.exe "C:/xampp/mysql/bin/mysql.exe"; do
        command -v "$c" >/dev/null 2>&1 && { MYSQL="$c"; break; }
    done
fi
PHP="${PHP_BIN:-}"
if [[ -z "$PHP" ]]; then
    for c in php /c/xampp/php/php.exe "C:/xampp/php/php.exe"; do
        command -v "$c" >/dev/null 2>&1 && { PHP="$c"; break; }
    done
fi

# The 10 legacy raw tables imported directly (NOT created by migrations).
# NOTE — DUAL-ROLE files: these are imported here to create the raw tables the
# app reads directly AND also stay in the project root so an artisan command
# can parse them:
#   • clg_admission.sql        → raw clg_admission (admissions list view + clg:import-images)
#                                + parsed by student226:import-admissions → clg_admission_22_26
#   • clg_department_old.sql   → raw clg_department_old (Academics Old section)
#                                + parsed by academic:import-226 → clg_department_22_26
#   • clg_skill_development.sql→ raw clg_skill_development (old courses)
#                                + parsed by academic:import-226 → clg_skill_development_22_26
LEGACY_SQL_FILES=(
    "clg_admission.sql"
    "clg_admission_old.sql"
    "clg_certificate.sql"
    "clg_online_verification.sql"
    "clg_marksheet.sql"
    "clg_marksheet_detail.sql"
    "clg_subject.sql"
    "clg_subject_old.sql"
    "clg_department_old.sql"
    "clg_skill_development.sql"
)

# ── Helpers ─────────────────────────────────────────────────────────────────
step()  { printf '\n\033[1;34m▶ %s\033[0m\n' "$*"; }
run()   {
    if [[ $DRY_RUN -eq 1 ]]; then
        printf '   \033[90m[dry-run] %s\033[0m\n' "$*"
        return 0
    fi
    printf '   \033[90m$\033[0m %s\n' "$*"
    eval "$@"
}

mysql_exec() { # $1 = sql to run (heredoc-safe)
    if [[ $DRY_RUN -eq 1 ]]; then
        printf '   \033[90m[dry-run] mysql: %s\033[0m\n' "$1"
        return 0
    fi
    MYSQL_PWD="$DB_PASS" "$MYSQL" -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" "$DB_NAME" -e "$1"
}

# ── Sanity checks ───────────────────────────────────────────────────────────
if [[ $SKIP_BACKUP -eq 0 ]]; then
    if [[ -z "$BACKUP_SQL" || ! -f "$BACKUP_SQL" ]]; then
        echo "❌ Usage: bash restore-production.sh /path/to/prod_backup.sql [options]"
        echo "   (or pass --skip-backup if the backup is already imported)"
        exit 1
    fi
fi

for f in "${LEGACY_SQL_FILES[@]}"; do
    if [[ ! -f "$SQL_DIR/$f" ]]; then
        echo "❌ Missing legacy SQL file in --sql-dir: $SQL_DIR/$f"
        exit 1
    fi
done

command -v "$MYSQL" >/dev/null 2>&1 || { echo "❌ mysql client not found. Set MYSQL_BIN (e.g. MYSQL_BIN=/c/xampp/mysql/bin/mysql)."; exit 1; }
command -v "$PHP" >/dev/null 2>&1 || { echo "❌ php not found. Set PHP_BIN (e.g. PHP_BIN=/c/xampp/php/php.exe)."; exit 1; }

echo ""
echo "═══ RESTORE PRODUCTION ═══"
echo "  DB      : $DB_NAME @ $DB_HOST:$DB_PORT ($DB_USER)"
echo "  Backup  : ${BACKUP_SQL:-<skipped>}"
echo "  SQL dir : $SQL_DIR"
[[ $DRY_RUN -eq 1 ]] && echo "  MODE    : DRY RUN (nothing will be written)"
echo ""

if [[ $ASSUME_YES -ne 1 ]]; then
    read -r -p "⚠️  This DROPS ALL TABLES in '$DB_NAME'. Continue? [y/N] " ans
    [[ "$ans" =~ ^[Yy]$ ]] || { echo "Aborted."; exit 1; }
fi

# ── 1. Drop all tables + import backup ──────────────────────────────────────
if [[ $SKIP_BACKUP -eq 0 ]]; then
    step "1/6 Dropping ALL tables in $DB_NAME"
    mysql_exec "SET FOREIGN_KEY_CHECKS=0; SET GROUP_CONCAT_MAX_LEN=1000000;
        SET @tables = NULL;
        SELECT GROUP_CONCAT('\`', table_name, '\`') INTO @tables
          FROM information_schema.tables WHERE table_schema = '$DB_NAME';
        SET @tables = IFNULL(@tables, 'SELECT 1');
        SET @sql = CONCAT('DROP TABLE IF EXISTS ', @tables);
        PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
        SET FOREIGN_KEY_CHECKS=1;"

    step "2/6 Importing production backup: $BACKUP_SQL"
    if [[ $DRY_RUN -eq 1 ]]; then
        printf '   \033[90m[dry-run] mysql < %s\033[0m\n' "$BACKUP_SQL"
    else
        MYSQL_PWD="$DB_PASS" "$MYSQL" -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" "$DB_NAME" < "$BACKUP_SQL"
    fi
else
    step "1-2/6 Skipping drop + backup import (--skip-backup)"
fi

# ── 2. Import the 10 legacy SQL files ──────────────────────────────────────
#    IMPORTANT: this runs BEFORE `php artisan migrate`. Several migrations add
#    columns to these raw tables (e.g. clg_department_old.department_content /
#    is_visible, clg_skill_development.department, dropping certification_body)
#    — those only apply if the tables already exist when migrate runs. So the
#    SQL import must come first, then migrate patches the columns.
step "3/6 Importing the 10 legacy SQL files (from $SQL_DIR)"
for f in "${LEGACY_SQL_FILES[@]}"; do
    # Idempotency: drop the raw table first so re-runs never hit "table already
    # exists" (safe — the SQL file is the source of truth for legacy data).
    table="${f%.sql}"
    mysql_exec "DROP TABLE IF EXISTS \`$table\`;"
    if [[ $DRY_RUN -eq 1 ]]; then
        printf '   \033[90m[dry-run] mysql < %s/%s\033[0m\n' "$SQL_DIR" "$f"
    else
        printf '   \033[90m$\033[0m mysql < %s/%s\n' "$SQL_DIR" "$f"
        MYSQL_PWD="$DB_PASS" "$MYSQL" -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" "$DB_NAME" < "$SQL_DIR/$f"
    fi
done

# ── 3. Migrate (creates app tables AND patches the legacy raw tables) ──────
if [[ $SKIP_MIGRATE -eq 0 ]]; then
    step "4/6 Running php artisan migrate"
    run "\"$PHP\" artisan migrate --force"
else
    step "4/6 Skipping migrate (--skip-migrate)"
fi

# ── 4. Run the import commands ──────────────────────────────────────────────
step "5/6 Running import commands"
run "\"$PHP\" artisan academic:import-226"
run "\"$PHP\" artisan student226:import-admissions"
run "\"$PHP\" artisan clg:import-old-admissions"
run "\"$PHP\" artisan clg:import-institutes"
run "\"$PHP\" artisan clg:import-old-marksheets"
run "\"$PHP\" artisan clg:import-new-marksheets"

# ── 5. Extract files from zips (photos, PDFs, notice docs) ─────────────────
if [[ $SKIP_FILES -eq 0 ]]; then
    step "6/6 Extracting student files + notice files from zips"
    # clg:import-images         → clg_admission profile / aadhaar PDF / qualification docs
    # clg:import-student-images → clg_certificate + clg_online_verification + clg_admission_old + clg_marksheet images
    # clg:import-notices        → notice PDFs/docs + clg_marksheet profile images (searches student.zip + file.zip)
    if [[ -f student.zip ]]; then
        run "\"$PHP\" artisan clg:import-images student.zip"
        run "\"$PHP\" artisan clg:import-student-images student.zip"
    else
        echo "   ⚠ student.zip not found — skipping clg:import-images + clg:import-student-images"
    fi
    run "\"$PHP\" artisan clg:import-notices" || echo "   ⚠ clg:import-notices failed (check clg_notice.sql / file.zip exist)"
else
    step "6/6 Skipping file extraction (--skip-files) — restore storage/ from file backup"
fi

echo ""
echo "✅ DONE. Production data restored."
if [[ $DRY_RUN -eq 1 ]]; then echo "   (dry-run — nothing was written)"; fi
