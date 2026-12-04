<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

/** Help & support tickets: categories, who handles them, and how fast. */
class Helpdesk
{
    /** key => [label, hours to first answer, staff roles that handle it, who can choose it] */
    public const CATEGORIES = [
        'documents' => ['Marksheet / certificate / documents', 72, ['academic_admin'], 'both'],
        'correction' => ['Correction of name, date of birth or other details', 72, ['academic_admin'], 'both'],
        'exam' => ['Exam / admit card / result', 48, ['exam_controller'], 'both'],
        'fees' => ['Fees / payment / wallet', 48, ['accounts'], 'both'],
        'portal' => ['Login / student portal / website problem', 24, [], 'both'],
        'admission' => ['Admission / enrollment', 48, ['counsellor'], 'both'],
        'centre' => ['Centre renewal / affiliation / centre account', 72, [], 'centre'],
        'grievance' => ['Grievance / complaint (only the admin sees it)', 72, [], 'both'],
        'other' => ['Something else', 72, ['academic_admin'], 'both'],
    ];
    public const STATUSES = ['open' => 'Waiting for the office', 'replied' => 'Answered', 'resolved' => 'Resolved'];
    public const PRIORITIES = ['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'];
    public const FILE_RULE = 'nullable|file|max:5120|mimes:jpg,jpeg,png,webp,pdf';

    /** Categories a requester may choose. */
    public static function choices(string $type): array
    {
        return collect(self::CATEGORIES)->filter(fn ($c) => $c[3] === 'both' || $c[3] === $type)->map(fn ($c) => $c[0])->all();
    }

    public static function label(string $cat): string
    {
        return self::CATEGORIES[$cat][0] ?? ucfirst($cat);
    }

    public static function dueAt(string $cat, string $priority): Carbon
    {
        $h = self::CATEGORIES[$cat][1] ?? 72;
        $h = match ($priority) { 'urgent' => min($h, 8), 'high' => min($h, 24), default => $h };

        return now('UTC')->addHours($h);
    }

    public static function ref(int $id): string
    {
        return 'HD-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
    }

    /** Office side: the admin, or an active staff member whose role handles at least one category. */
    public static function deskActor(): ?array
    {
        if (Auth::guard('admin')->check()) {
            return ['type' => 'admin', 'id' => (int) Auth::guard('admin')->id(), 'name' => 'Admin office', 'roles' => null];
        }
        $s = Auth::guard('staff')->user();
        if ($s && $s->is_active && in_array($s->role, self::staffRoles(), true)) {
            return ['type' => 'staff', 'id' => (int) $s->id, 'name' => (string) $s->name, 'role' => $s->role, 'roles' => [$s->role]];
        }

        return null;
    }

    public static function staffRoles(): array
    {
        return collect(self::CATEGORIES)->pluck(2)->flatten()->unique()->values()->all();
    }

    /** Categories a staff role handles (the admin: all). */
    public static function categoriesFor(array $actor): ?array
    {
        if ($actor['type'] === 'admin') {
            return null;
        }

        return collect(self::CATEGORIES)->filter(fn ($c) => array_intersect($c[2], $actor['roles']))->keys()->all();
    }

    /** May this office user see the ticket? */
    public static function canSee(array $actor, object $t): bool
    {
        if ($actor['type'] === 'admin') {
            return true;
        }
        if ($t->assigned_type === 'staff' && (int) $t->assigned_id === $actor['id']) {
            return true;
        }

        return $t->category !== 'grievance' && in_array($t->category, self::categoriesFor($actor), true);
    }

    public static function when(?string $utc): string
    {
        return $utc ? Carbon::parse($utc, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '';
    }
}
