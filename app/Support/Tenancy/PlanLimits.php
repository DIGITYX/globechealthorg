<?php

namespace App\Support\Tenancy;

use App\Exceptions\PlanLimitReached;
use App\Models\Platform\Plan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * What the current institute's plan allows. The primary institute (GAHSC),
 * an institute without a plan, or tenancy switched off: everything, no limits.
 */
class PlanLimits
{
    /** Web paths that belong to a plan feature (first match wins). */
    public const FEATURE_PATHS = [
        'crm' => ['erp/crm', 'erp/crm/*'],
        'erp' => ['erp/*', 'erp', 'my-fees', 'my-fees/*', 'refer'],
        'lms' => ['lms-manage', 'lms-manage/*', 'learn', 'learn/*', 'doubts', 'doubts/*', 'doubt-desk', 'doubt-desk/*'],
        'exams' => ['exam-manage', 'exam-manage/*', 'exam-invigilate', 'exam-invigilate/*', 'exam-evaluate', 'exam-evaluate/*', 'online-exam', 'online-exam/*'],
        'classes' => ['class-manage', 'class-manage/*', 'online-class', 'online-class/*'],
    ];

    public const STUDENT_TABLES = ['institutestudentpersonaldetails', 'oldstudents_fromnew_institute', 'oldstudents_fromnew_institute_22_26', 'online_applications', 'studentpersonaldetails', 'oldstudents_fromnew', 'oldstudents_fromnew_22_26'];

    public static function plan(): ?Plan
    {
        if (!TenantManager::enabled()) {
            return null;
        }
        $t = TenantManager::current();

        return $t && !$t->is_primary ? $t->plan : null;
    }

    public static function hasFeature(string $feature): bool
    {
        $plan = self::plan();

        return $plan === null || $plan->has($feature);
    }

    /** The feature a request path needs, if any. */
    public static function featureForPath(\Illuminate\Http\Request $request): ?string
    {
        foreach (self::FEATURE_PATHS as $feature => $patterns) {
            if ($request->is(...$patterns)) {
                return $feature;
            }
        }

        return null;
    }

    public static function limit(string $key): ?int
    {
        return self::plan()?->limit($key);
    }

    public static function usage(string $key): int
    {
        return match ($key) {
            'students' => self::studentCount(),
            'centres' => Schema::hasTable('add_institute') ? DB::table('add_institute')->count() : 0,
            'staff' => Schema::hasTable('staff_members') ? DB::table('staff_members')->count() : 0,
            default => 0,
        };
    }

    /** Students across the seven tables; copies of approved online applications count once. */
    private static function studentCount(): int
    {
        $n = 0;
        foreach (self::STUDENT_TABLES as $t) {
            if (!Schema::hasTable($t)) {
                continue;
            }
            $q = DB::table($t);
            if ($t === 'institutestudentpersonaldetails' && Schema::hasTable('online_applications')) {
                $q->where(fn ($w) => $w->whereNull('application_no')->orWhereNotIn('application_no', DB::table('online_applications')->whereNotNull('online_applicant_applicstion_no')->select('online_applicant_applicstion_no')));
            }
            $n += $q->count();
        }

        return $n;
    }

    /** Megabytes of uploads of the current institute (its own folders only). */
    public static function storageMb(?\App\Models\Platform\Tenant $t = null): int
    {
        $t = $t ?? TenantManager::current();
        if (!$t) {
            return 0;
        }
        $dirs = $t->is_primary ? [public_path('storage')] : [public_path('storage/t/' . $t->slug), storage_path('app/t/' . $t->slug)];
        $bytes = 0;
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)) as $f) {
                $bytes += $f->getSize();
            }
        }

        return (int) round($bytes / 1048576);
    }

    /** Throws PlanLimitReached when adding $n more would go over the plan. */
    public static function assertCanAdd(string $key, int $n = 1): void
    {
        $max = self::limit($key);
        if ($max === null) {
            return;
        }
        $used = self::usage($key);
        if ($used + $n > $max) {
            throw new PlanLimitReached($key, $max, $used);
        }
    }
}
