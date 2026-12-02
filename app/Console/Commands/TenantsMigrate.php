<?php

namespace App\Console\Commands;

use App\Support\Tenancy\TenantManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/** Run the normal migrations inside every institute's database. */
class TenantsMigrate extends Command
{
    protected $signature = 'tenants:migrate {--tenant= : Only this institute (short code)}';
    protected $description = 'Run pending migrations for every institute database';

    public function handle(): int
    {
        TenantManager::eachTenant(function ($tenant) {
            if ($this->option('tenant') && $this->option('tenant') !== $tenant->slug) {
                return;
            }
            Artisan::call('migrate', ['--force' => true]);
            $out = trim(Artisan::output());
            $this->line('[' . $tenant->slug . '] ' . ($out ?: 'Nothing to migrate.'));
        });

        return self::SUCCESS;
    }
}
