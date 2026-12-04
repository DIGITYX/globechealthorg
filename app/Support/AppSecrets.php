<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Keys saved from the admin Integrations page (encrypted). A value in .env is used when none is saved. */
class AppSecrets
{
    public static function get(string $name, ?string $default = null): ?string
    {
        $all = Cache::remember('app-secrets', 600, function () {
            try {
                return Schema::hasTable('app_secrets') ? DB::table('app_secrets')->pluck('value', 'name')->all() : [];
            } catch (Throwable $e) {
                return [];
            }
        });
        if (isset($all[$name])) {
            try {
                return Crypt::decryptString($all[$name]);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $default;
    }

    public static function has(string $name): bool
    {
        return self::get($name) !== null;
    }

    public static function put(string $name, ?string $value, $by = null): void
    {
        if ($value === null || $value === '') {
            DB::table('app_secrets')->where('name', $name)->delete();
        } else {
            DB::table('app_secrets')->updateOrInsert(['name' => $name], ['value' => Crypt::encryptString($value), 'updated_by' => $by, 'updated_at' => now(), 'created_at' => now()]);
        }
        Cache::forget('app-secrets');
    }

    /** "…a1b2" — enough to recognise a key, never the key itself. */
    public static function hint(string $name): ?string
    {
        $v = self::get($name);

        return $v === null ? null : '…' . substr($v, -4);
    }
}
