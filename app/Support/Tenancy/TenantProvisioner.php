<?php

namespace App\Support\Tenancy;

use App\Models\Platform\Tenant;
use App\Models\Platform\TenantDomain;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Creates a new institute: platform record, its own database built from the
 * schema template, its first admin login and contact details.
 */
class TenantProvisioner
{
    /**
     * $data: slug, name, short_name, name_hi, name_bn, contact_name, contact_email, contact_phone,
     *        address, plan_id, trial_days, domain, admin_email, admin_password
     */
    public static function create(array $data): Tenant
    {
        $slug = Str::slug($data['slug']);
        if (!preg_match('/^[a-z0-9][a-z0-9-]{1,38}$/', $slug)) {
            throw new RuntimeException('Use 2-39 small letters, digits or dashes for the short code.');
        }
        $db = config('tenancy.database_prefix') . str_replace('-', '_', $slug);
        $template = config('tenancy.template');
        if (!is_file($template)) {
            throw new RuntimeException('The institute database template is missing. Run php artisan tenancy:template.');
        }
        if (Tenant::where('slug', $slug)->orWhere('db_database', $db)->exists()) {
            throw new RuntimeException('An institute with this short code already exists.');
        }
        $domain = !empty($data['domain']) ? TenantDomain::normalise($data['domain']) : null;
        if ($domain && TenantDomain::where('domain', $domain)->exists()) {
            throw new RuntimeException('This web address is already used by another institute.');
        }

        // 1. database + structure (the template carries the migrations list, so later
        //    migrations apply to it like to every other institute)
        $server = DB::connection(config('tenancy.landlord_connection'));
        $server->statement('CREATE DATABASE `' . $db . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        try {
            config(['database.connections._provision' => array_merge(config('database.connections.mysql'), ['database' => $db])]);
            $conn = DB::connection('_provision');
            $conn->unprepared(file_get_contents($template));

            // 2. first admin login and the public contact block
            $conn->table('admins_credentials')->insert([
                'adminemail' => strtolower(trim($data['admin_email'])), 'password' => Hash::make($data['admin_password']),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $conn->table('admin_info')->insert([
                'address' => $data['address'] ?? null, 'phone' => $data['contact_phone'] ?? null, 'email' => $data['contact_email'] ?? null,
                'is_active' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            DB::purge('_provision');
            $server->statement('DROP DATABASE IF EXISTS `' . $db . '`');
            throw new RuntimeException('Could not build the institute database: ' . $e->getMessage(), 0, $e);
        } finally {
            DB::purge('_provision');
        }

        // 3. platform record
        $trialDays = (int) ($data['trial_days'] ?? 14);
        $tenant = Tenant::create([
            'slug' => $slug, 'name' => trim($data['name']), 'short_name' => $data['short_name'] ?? null,
            'name_hi' => $data['name_hi'] ?? null, 'name_bn' => $data['name_bn'] ?? null,
            'status' => 'trial', 'db_database' => $db, 'plan_id' => $data['plan_id'] ?? null,
            'trial_ends_on' => now('Asia/Kolkata')->addDays(max(0, $trialDays))->toDateString(),
            'contact_name' => $data['contact_name'] ?? null, 'contact_email' => $data['contact_email'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null, 'address' => $data['address'] ?? null,
        ]);
        if ($domain) {
            $tenant->domains()->create(['domain' => $domain, 'is_primary' => true]);
            TenantManager::forgetHost($domain);
        }

        return $tenant;
    }
}
