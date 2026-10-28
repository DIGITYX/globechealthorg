<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Database traits that DROP and re-create every table.
     */
    private const DESTRUCTIVE_DB_TRAITS = [
        \Illuminate\Foundation\Testing\RefreshDatabase::class,
        \Illuminate\Foundation\Testing\DatabaseMigrations::class,
        \Illuminate\Foundation\Testing\DatabaseTruncation::class,
    ];

    protected function setUp(): void
    {
        // The tests run against the same database the app uses (see
        // tests/bootstrap.php, which sets TESTS_LIVE_DB=1 for that case). A test
        // using RefreshDatabase / DatabaseMigrations would run migrate:fresh and
        // delete every real row, so it is refused — before parent::setUp(), because
        // that is where the refresh itself happens. Point TEST_DB_DATABASE at a
        // scratch database to run these tests.
        if ($this->isRunningOnLiveDatabase() && $this->usesDestructiveDatabaseTrait()) {
            // Plain env lookups only: the application is not booted yet, so the
            // config repository is not available at this point.
            $database = getenv('DB_DATABASE') ?: ($_SERVER['DB_DATABASE'] ?? 'the live');

            $this->markTestSkipped(
                'Refused: this test uses ' . implode(' / ', $this->destructiveTraitsUsed())
                . ', which would drop and re-create every table in the live "' . $database
                . '" database. Set TEST_DB_DATABASE to a scratch database to run it.'
            );
        }

        parent::setUp();
    }

    private function isRunningOnLiveDatabase(): bool
    {
        return (bool) (getenv('TESTS_LIVE_DB') ?: ($_SERVER['TESTS_LIVE_DB'] ?? false));
    }

    /**
     * @return array<int, string>
     */
    private function destructiveTraitsUsed(): array
    {
        $traits = class_uses_recursive(static::class);

        return array_values(array_intersect(self::DESTRUCTIVE_DB_TRAITS, array_keys($traits)));
    }

    private function usesDestructiveDatabaseTrait(): bool
    {
        return $this->destructiveTraitsUsed() !== [];
    }
}
