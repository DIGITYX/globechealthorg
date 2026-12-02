<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Builds database/tenant/schema.sql: the structure of the current (.env)
 * database with no data, plus the list of migrations already applied.
 * A new institute's database is created from this file.
 */
class TenancyTemplate extends Command
{
    protected $signature = 'tenancy:template';
    protected $description = 'Write the empty institute database template from the current database structure';

    public function handle(): int
    {
        $conn = DB::connection('mysql');
        $tables = collect($conn->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"'))->map(fn ($r) => array_values((array) $r)[0])->sort()->values();
        $out = ["-- Institute database template (structure only), built " . now()->toDateTimeString() . " from " . $tables->count() . " tables", 'SET FOREIGN_KEY_CHECKS=0;'];
        foreach ($tables as $t) {
            $create = array_values((array) $conn->selectOne('SHOW CREATE TABLE `' . $t . '`'))[1];
            $create = preg_replace('/ AUTO_INCREMENT=\d+/', '', $create);
            $out[] = $create . ';';
        }
        // The migrations already applied, so `migrate` only runs newer ones on a new institute.
        $rows = $conn->table('migrations')->orderBy('id')->get(['migration', 'batch']);
        foreach ($rows->chunk(100) as $chunk) {
            $out[] = 'INSERT INTO `migrations` (`migration`, `batch`) VALUES ' . $chunk->map(fn ($r) => '(' . $conn->getPdo()->quote($r->migration) . ', 1)')->implode(', ') . ';';
        }
        $out[] = 'SET FOREIGN_KEY_CHECKS=1;';
        @mkdir(dirname(config('tenancy.template')), 0775, true);
        file_put_contents(config('tenancy.template'), implode("\n\n", $out) . "\n");
        $this->info('Template written: ' . $tables->count() . ' tables, ' . $rows->count() . ' migrations -> ' . config('tenancy.template'));

        return self::SUCCESS;
    }
}
