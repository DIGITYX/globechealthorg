<?php

namespace App\Console\Commands;

use App\Models\Platform\Tenant;
use App\Models\Platform\TenantDomain;
use App\Support\Tenancy\TenantManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

/**
 * Sets up the platform database and registers the current (.env) database
 * as the primary institute (GAHSC) with its web addresses. Safe to re-run.
 *   php artisan tenancy:install --domains=globechealth.ac.in,www.globechealth.ac.in
 */
class TenancyInstall extends Command
{
    protected $signature = 'tenancy:install {--domains= : Comma-separated web addresses of the primary institute}';
    protected $description = 'Create the platform tables and register the primary institute';

    public function handle(): int
    {
        Artisan::call('migrate', ['--database' => 'landlord', '--path' => 'database/migrations/landlord', '--force' => true]);
        $this->line(trim(Artisan::output()));

        $db = config('database.connections.mysql.database');
        $tenant = Tenant::firstOrCreate(['is_primary' => true], [
            'slug' => strtolower(config('organization.short', 'main')), 'name' => config('organization.name.en'),
            'name_hi' => config('organization.name.hi'), 'name_bn' => config('organization.name.bn'),
            'short_name' => config('organization.short'), 'status' => 'active', 'db_database' => $db,
        ]);
        if ($tenant->db_database !== $db) {
            $tenant->update(['db_database' => $db]);
        }
        foreach (array_filter(array_map('trim', explode(',', (string) $this->option('domains')))) as $i => $d) {
            $d = TenantDomain::normalise($d);
            TenantDomain::updateOrCreate(['domain' => $d], ['tenant_id' => $tenant->id, 'is_primary' => $i === 0, 'ssl_status' => 'active']);
            TenantManager::forgetHost($d);
        }
        $this->info('Primary institute: ' . $tenant->name . ' (db ' . $tenant->db_database . ') at ' . $tenant->domains()->pluck('domain')->implode(', '));

        return self::SUCCESS;
    }
}
