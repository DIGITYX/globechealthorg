<?php

/**
 * Custom PHPUnit bootstrap.
 *
 * WHY THIS EXISTS (critical!):
 * This machine has OS-level environment variables set (DB_DATABASE=globalc,
 * DB_CONNECTION=mysql, ...). Those leak into $_SERVER and $_ENV, and Laravel's
 * env() helper reads $_SERVER → $_ENV → getenv() in that order. PHPUnit's
 * <env force="true"> only calls putenv(), so it loses to the OS vars.
 *
 * Consequence: RefreshDatabase (used by feature tests) runs migrate:fresh —
 * which DROPS and re-creates every table — and without this file it ran
 * against the LIVE globalc database. THREE times. Never again.
 *
 * This file hard-overrides all DB_* variables in $_SERVER/$_ENV/getenv BEFORE
 * the framework boots, so tests ALWAYS run against the dedicated test DB.
 *
 * It also removes any cached config: if bootstrap/cache/config.php exists,
 * Laravel skips env() entirely and uses the baked-in config array (which was
 * compiled with DB_DATABASE=globalc). That would silently defeat every override
 * below and let RefreshDatabase wipe the live DB again.
 *
 * Because there is no separate test database on this machine, the tests run
 * against the live DB by default. When that is the case this file sets
 * TESTS_LIVE_DB=1, and tests/TestCase.php then skips the tests that would drop
 * and re-create every table. Point TEST_DB_DATABASE at a scratch database to
 * run those destructive tests safely.
 */

// ── Remove any cached config so env overrides below actually take effect ──
$cachedConfig = __DIR__ . '/../bootstrap/cache/config.php';
if (is_file($cachedConfig)) {
    @unlink($cachedConfig);
}

$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    throw new RuntimeException('vendor/autoload.php not found. Run composer install first.');
}
require $autoload;

// ── Which database does the APP itself use? ("the live/work DB") ──────────
// Captured BEFORE the overrides below so we can tell whether the tests are
// pointed straight at the database people work in every day.
$liveDb = null;
$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (preg_match('/^\s*DB_DATABASE\s*=\s*(.+)$/', $line, $m)) {
            $liveDb = trim($m[1], " \t\"'");
            break;
        }
    }
}
$liveDb = $liveDb ?: (getenv('DB_DATABASE') ?: 'globalc');

// The tests run against the live DB by default (there is no separate test
// database on this machine). Set TEST_DB_DATABASE to aim them somewhere else.
$testDb = getenv('TEST_DB_DATABASE') ?: $liveDb;

$forced = [
    'APP_ENV'          => 'testing',
    'DB_CONNECTION'    => 'mysql',
    'DB_HOST'          => getenv('TEST_DB_HOST') ?: '127.0.0.1',
    'DB_PORT'          => getenv('TEST_DB_PORT') ?: '3306',
    'DB_DATABASE'      => $testDb,
    'DB_USERNAME'      => getenv('TEST_DB_USERNAME') ?: 'root',
    'DB_PASSWORD'      => getenv('TEST_DB_PASSWORD') ?: '',
    'DB_SOCKET'        => '',
    'MAIL_MAILER'      => 'array',
    'CACHE_STORE'      => 'array',
    'SESSION_DRIVER'   => 'array',
    'QUEUE_CONNECTION' => 'sync',
];

foreach ($forced as $key => $value) {
    putenv("{$key}={$value}");
    $_SERVER[$key] = $value;
    $_ENV[$key] = $value;
    $GLOBALS['_SERVER'][$key] = $value;
    $GLOBALS['_ENV'][$key] = $value;
}

// Tests are pointed at the live database: flag it so tests/TestCase.php can
// refuse the ones that would DROP and re-create every table there
// (RefreshDatabase / DatabaseMigrations / DatabaseTruncation).
if ($testDb === $liveDb) {
    putenv('TESTS_LIVE_DB=1');
    $_SERVER['TESTS_LIVE_DB'] = $_ENV['TESTS_LIVE_DB'] = '1';
    $GLOBALS['_SERVER']['TESTS_LIVE_DB'] = $GLOBALS['_ENV']['TESTS_LIVE_DB'] = '1';
}
