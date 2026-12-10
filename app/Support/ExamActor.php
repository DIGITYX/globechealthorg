<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Who is managing exams right now: an Exam Controller (staff login) or the
 * admin. Maker-checker rules compare these (type + id) pairs, and every
 * change is written to exam_audit_logs.
 */
class ExamActor
{
    public static function current(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && $staff->role === 'exam_controller') {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name];
        }
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            return ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin'];
        }

        return null;
    }

    /**
     * Who may mark written answers: the admin, an Exam Controller, or an
     * Examiner (staff login). 'manager' is true for admin / Exam Controller.
     */
    public static function evaluator(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && in_array($staff->role, ['exam_controller', 'examiner'], true)) {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name, 'manager' => $staff->role === 'exam_controller'];
        }
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            return ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin', 'manager' => true];
        }

        return null;
    }

    /**
     * Who may watch live exams: the admin, an Exam Controller, or an
     * Invigilator. 'manager' (admin / Exam Controller) may record the review;
     * 'institute' limits an Invigilator to one centre's students.
     */
    public static function invigilator(): ?array
    {
        $staff = Auth::guard('staff')->user();
        if ($staff && $staff->is_active && in_array($staff->role, ['exam_controller', 'invigilator'], true)) {
            return ['type' => 'staff', 'id' => (int) $staff->id, 'name' => $staff->name, 'manager' => $staff->role === 'exam_controller',
                'institute' => $staff->role === 'invigilator' ? ($staff->institute_name ?: null) : null];
        }
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            return ['type' => 'admin', 'id' => (int) $admin->getAuthIdentifier(), 'name' => 'Admin', 'manager' => true, 'institute' => null];
        }

        return null;
    }

    public static function same(array $actor, ?string $type, $id): bool
    {
        return $actor['type'] === $type && (int) $actor['id'] === (int) $id;
    }

    /** Back link: the staff portal for staff, the admin panel for the admin. */
    public static function homeUrl(array $actor): string
    {
        return $actor['type'] === 'staff' ? route('staff-dashboard') : route('admindashboard');
    }

    public static function label(?string $type, $id): string
    {
        if ($type === 'admin') {
            return 'Admin';
        }
        if ($type === 'staff') {
            return (string) (DB::table('staff_members')->where('id', $id)->value('name') ?? 'Staff #' . $id);
        }
        if ($type === 'online') {
            return 'Online payment (Razorpay)';
        }

        return '—';
    }

    public static function audit(string $action, ?string $subject = null, array $meta = []): void
    {
        $actor = self::current() ?? self::evaluator() ?? self::invigilator() ?? \App\Http\Controllers\OnlineClassController::actor() ?? \App\Http\Controllers\ErpFeeController::actor() ?? \App\Http\Controllers\ErpCrmController::actor() ?? \App\Http\Controllers\ErpHrController::actor();
        DB::table('exam_audit_logs')->insert([
            'actor_type' => $actor['type'] ?? 'system',
            'actor_id' => $actor['id'] ?? null,
            'action' => $action,
            'subject' => $subject,
            'meta' => $meta ? json_encode($meta) : null,
            'ip' => request()->ip(),
            'created_at' => now('UTC'),
        ]);
    }
}
