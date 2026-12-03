<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Bearer tokens for the mobile app (table api_tokens; only the hash is stored). */
class ApiToken
{
    public const DAYS = 90;

    /** Sign a student in on the app: this becomes their only signed-in device. Returns [plain token, expires_at]. */
    public static function issue(string $source, string $enrollment, string $name, string $userAgent, ?string $ip, ?string $deviceName): array
    {
        $label = $deviceName ? 'App on ' . $deviceName : 'Mobile app';
        $deviceToken = StudentDevice::claim($source, $enrollment, $userAgent, $ip, $label);
        $plain = Str::random(64);
        $expires = now('UTC')->addDays(self::DAYS);

        DB::transaction(function () use ($source, $enrollment, $name, $label, $deviceToken, $ip, $plain, $expires) {
            self::revokeAll($source, $enrollment, 'new_sign_in');
            DB::table('api_tokens')->insert([
                'token_hash' => hash('sha256', $plain), 'subject_type' => 'student', 'student_source' => $source, 'enrollment_no' => $enrollment,
                'name' => Str::limit($name, 200, ''), 'device' => Str::limit($label, 120, ''), 'device_token' => $deviceToken, 'ip' => $ip,
                'expires_at' => $expires, 'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        return [$plain, $expires];
    }

    /** The live token row for a plain bearer token, or null with the reason. */
    public static function resolve(?string $plain): array
    {
        if (!$plain || strlen($plain) > 200) {
            return [null, 'missing'];
        }
        $row = DB::table('api_tokens')->where('token_hash', hash('sha256', $plain))->first();
        if (!$row) {
            return [null, 'invalid'];
        }
        if ($row->revoked_at) {
            return [null, $row->revoked_reason === 'new_sign_in' || $row->revoked_reason === 'other_device' ? 'other_device' : 'revoked'];
        }
        if (now('UTC')->gte(\Illuminate\Support\Carbon::parse($row->expires_at, 'UTC'))) {
            return [null, 'expired'];
        }
        // Signed in on the website (or elsewhere) since: single device rule.
        if (StudentDevice::enabled() && $row->device_token !== null) {
            $current = DB::table('student_devices')->where('student_key', StudentDevice::key($row->student_source, $row->enrollment_no))->value('token');
            if ($current !== null && !hash_equals($current, $row->device_token)) {
                self::revoke($row->id, 'other_device');
                return [null, 'other_device'];
            }
        }
        if (!$row->last_used_at || abs(now('UTC')->diffInSeconds(\Illuminate\Support\Carbon::parse($row->last_used_at, 'UTC'))) > 60) {
            DB::table('api_tokens')->where('id', $row->id)->update(['last_used_at' => now('UTC')]);
        }

        return [$row, null];
    }

    public static function revoke(int $id, string $reason): void
    {
        DB::table('api_tokens')->where('id', $id)->whereNull('revoked_at')->update(['revoked_at' => now('UTC'), 'revoked_reason' => $reason, 'updated_at' => now()]);
    }

    public static function revokeAll(string $source, string $enrollment, string $reason): int
    {
        return DB::table('api_tokens')->where('student_source', $source)->where('enrollment_no', $enrollment)->whereNull('revoked_at')
            ->update(['revoked_at' => now('UTC'), 'revoked_reason' => $reason, 'updated_at' => now()]);
    }
}
