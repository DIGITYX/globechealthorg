<?php

namespace App\Support\Tenancy;

use App\Models\Platform\Tenant;
use App\Models\Platform\TenantDomain;
use Illuminate\Cache\FileStore;
use Illuminate\Cache\Repository;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Throwable;

/**
 * Finds the institute (tenant) of a request and switches the app to it:
 * its own database, name, uploads folder, cache folder and session cookie.
 * The primary institute (GAHSC) keeps the paths it always had.
 */
class TenantManager
{
    private static ?Tenant $current = null;
    private static array $hostMemo = [];
    /** Config as it was before any institute was switched on (restored when going back to the primary). */
    private static ?array $baseline = null;
    private const SWITCHED = [
        'filesystems.disks.public.root', 'filesystems.disks.local.root', 'cache.stores.file.path', 'session.files',
        'security.turnstile.enabled', 'filesystems.disks.public.url', 'session.cookie', 'organization.name', 'organization.short', 'app.name',
        'app.url', 'mail.default', 'mail.from', 'mail.reply_to', 'mail.mailers.tenant',
    ];

    /** The primary site's own value of a setting (e.g. app.url), even while another institute is active. */
    public static function primaryConfig(string $key)
    {
        return self::$baseline !== null && array_key_exists($key, self::$baseline) ? self::$baseline[$key] : config($key);
    }

    public static function enabled(): bool
    {
        return (bool) config('tenancy.enabled');
    }

    public static function current(): ?Tenant
    {
        return self::$current;
    }

    public static function isCentral(string $host): bool
    {
        return in_array(TenantDomain::normalise($host), array_map([TenantDomain::class, 'normalise'], config('tenancy.central_domains', [])), true);
    }

    /** Institute for a web address, cached for a minute (null = none). */
    public static function findByHost(string $host): ?Tenant
    {
        $host = TenantDomain::normalise($host);
        // Never touches Laravel's cache manager: it must not be resolved before
        // activate() has pointed it at the institute's own cache folder.
        $id = self::$hostMemo[$host] ?? null;
        if ($id === null) {
            try {
                $id = self::hostCache()->remember('tenant-host:' . $host, 60, fn () => TenantDomain::where('domain', $host)->value('tenant_id') ?? 0);
            } catch (Throwable $e) {
                report($e);
                return null;
            }
            self::$hostMemo[$host] = $id;
        }

        return $id ? Tenant::with('domains')->find($id) : null;
    }

    public static function activate(Tenant $tenant): void
    {
        self::$baseline ??= collect(self::SWITCHED)->mapWithKeys(fn ($k) => [$k => config($k)])->all();
        $wasOther = self::$current && !self::$current->is_primary;
        self::$current = $tenant;
        config(array_intersect_key(self::$baseline, array_flip(['organization.name', 'organization.short', 'app.name'])));
        $db = $tenant->db_database;
        if (config('database.connections.mysql.database') !== $db) {
            config(['database.connections.mysql.database' => $db]);
            DB::purge('mysql');
        }

        $names = config('organization.name');
        config([
            'organization.name' => [
                'en' => $tenant->name ?: $names['en'],
                'hi' => $tenant->name_hi ?: ($tenant->is_primary ? $names['hi'] : ''),
                'bn' => $tenant->name_bn ?: ($tenant->is_primary ? $names['bn'] : ''),
            ],
            'organization.short' => $tenant->short_name ?: $tenant->slug,
            'organization.primary_color' => $tenant->primary_color,
            'organization.accent_color' => $tenant->accent_color,
            'organization.logo' => $tenant->logo_path,
            'app.name' => $tenant->name ?: config('app.name'),
        ]);

        if (!$tenant->is_primary) {
            // Own uploads folder, cache folder and cookies for every other institute.
            // Sessions get their own folder too: a session id from one institute can
            // never be replayed at another (its login ids point to another database).
            $dir = 't/' . $tenant->slug;
            $paths = [
                'filesystems.disks.public.root' => public_path('storage/' . $dir),
                'filesystems.disks.local.root' => storage_path('app/' . $dir),
                'cache.stores.file.path' => storage_path('framework/cache/data/' . $dir),
                'session.files' => storage_path('framework/sessions/' . $dir),
            ];
            foreach ($paths as $path) {
                if (!is_dir($path)) {
                    @mkdir($path, 02775, true);
                }
            }
            config($paths + [
                // The Turnstile site key belongs to the primary domain only; other
                // institutes rely on login throttling (and 2FA) until they add their own keys.
                'security.turnstile.enabled' => false,
                'filesystems.disks.public.url' => '/storage/' . $dir,
                'session.cookie' => 'inst_' . str_replace('-', '_', $tenant->slug) . '_session',
            ]);
            self::configureMailAndUrl($tenant);
            self::forgetServices();
        } elseif ($wasOther) {
            // Back to the primary in the same process (console loops): its own paths again.
            config(self::$baseline);
            self::forgetServices();
            if (app()->runningInConsole()) {
                \Illuminate\Support\Facades\URL::forceRootUrl(self::$baseline['app.url']);
            }
        }
    }

    /**
     * Links in emails and scheduled jobs point to the institute's own address; emails carry its
     * name and reply to its contact email. With its own mail server set (and real sending on),
     * mail goes out through that server from its own address.
     */
    private static function configureMailAndUrl(Tenant $tenant): void
    {
        $domain = $tenant->primaryDomain();
        $base = self::$baseline;
        $from = ['address' => $base['mail.from']['address'] ?? null, 'name' => $tenant->name];
        $cfg = [
            'app.url' => $domain ? 'https://' . $domain : $base['app.url'],
            'mail.reply_to' => $tenant->contact_email ? ['address' => $tenant->contact_email, 'name' => $tenant->name] : null,
            'mail.default' => $base['mail.default'],
        ];
        // Own mail server only when this installation really sends mail (never on the test copy, which logs).
        if ($tenant->usesOwnMail() && ($base['mail.default'] ?? 'log') !== 'log') {
            $port = (int) ($tenant->mail_port ?: 587);
            $cfg['mail.mailers.tenant'] = [
                'transport' => 'smtp', 'host' => $tenant->mail_host, 'port' => $port,
                'encryption' => $tenant->mail_encryption ?: 'tls', 'scheme' => $port === 465 || $tenant->mail_encryption === 'ssl' ? 'smtps' : 'smtp',
                'username' => $tenant->mail_username, 'password' => $tenant->mail_password, 'timeout' => 20,
            ];
            $cfg['mail.default'] = 'tenant';
            $from['address'] = $tenant->mail_from_address;
        }
        config($cfg + ['mail.from' => $from]);
        if (app()->runningInConsole()) {
            \Illuminate\Support\Facades\URL::forceRootUrl($cfg['app.url']);
        }
    }

    /** Services already built with the old paths are dropped, including the copies the facades keep. */
    private static function forgetServices(): void
    {
        foreach (['cache', 'cache.store', 'filesystem', 'filesystem.disk', 'filesystem.cloud', 'session', 'session.store', 'mail.manager', 'mailer'] as $service) {
            app()->forgetInstance($service);
            Facade::clearResolvedInstance($service);
        }
    }

    /**
     * Run something inside every institute (console use). With $openOnly, institutes whose
     * site is closed are skipped. One institute failing never stops the others. Afterwards
     * the primary (or the original database) is active again.
     */
    public static function eachTenant(callable $fn, bool $openOnly = false): void
    {
        if (!self::enabled()) {
            $fn(null);
            return;
        }
        $original = config('database.connections.mysql.database');
        foreach (Tenant::with('domains')->orderByDesc('is_primary')->orderBy('id')->get() as $tenant) {
            if ($openOnly && !$tenant->isOpen()) {
                continue;
            }
            try {
                self::activate($tenant);
                $fn($tenant);
            } catch (Throwable $e) {
                report($e);
            }
        }
        $primary = Tenant::with('domains')->where('is_primary', true)->first();
        if ($primary) {
            self::activate($primary);
        } else {
            config(['database.connections.mysql.database' => $original]);
            DB::purge('mysql');
        }
        self::$current = null;
    }

    public static function forgetHost(string $host): void
    {
        unset(self::$hostMemo[TenantDomain::normalise($host)]);
        try {
            self::hostCache()->forget('tenant-host:' . TenantDomain::normalise($host));
        } catch (Throwable $e) {
        }
    }

    /** The host lookup cache is shared by all institutes, so it never uses an institute's cache folder. */
    private static function hostCache(): Repository
    {
        return new Repository(new FileStore(new Filesystem(), storage_path('framework/cache/data/_platform')));
    }
}
