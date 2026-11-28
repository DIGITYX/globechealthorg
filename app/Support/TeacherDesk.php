<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * "Today" for a Teacher or an Academic Admin on the staff portal: today's
 * classes, classes still without attendance, doubts and assignments waiting.
 * A teacher sees their own classes (and the courses they teach); an Academic
 * Admin sees everything.
 */
class TeacherDesk
{
    private const TZ = 'Asia/Kolkata';

    public static function for(object $staff): array
    {
        $manager = $staff->role === 'academic_admin';
        $mine = fn ($q) => $manager ? $q : $q->where('c.teacher_id', $staff->id);
        $today = Carbon::today(self::TZ);
        $dayStart = $today->copy()->utc();
        $dayEnd = $today->copy()->endOfDay()->utc();

        $classes = fn () => $mine(DB::table('online_classes as c'))->where('c.status', '!=', 'cancelled');
        $todayClasses = $classes()->whereBetween('c.starts_at', [$dayStart, $dayEnd])->orderBy('c.starts_at')
            ->leftJoin('staff_members as s', 's.id', '=', 'c.teacher_id')->get(['c.*', 's.name as teacher_name']);
        $upcoming = $classes()->where('c.starts_at', '>', $dayEnd)->where('c.starts_at', '<=', $today->copy()->addDays(7)->endOfDay()->utc())
            ->orderBy('c.starts_at')->limit(6)->get(['c.id', 'c.title', 'c.course_name', 'c.starts_at', 'c.duration_min']);

        // Held in the last 14 days and nobody has marked attendance yet.
        $held = $classes()->whereBetween('c.starts_at', [now('UTC')->subDays(14), now('UTC')->subMinutes(30)])->get(['c.id', 'c.title', 'c.course_name', 'c.starts_at']);
        $marked = DB::table('online_class_attendance')->whereIn('class_id', $held->pluck('id'))->whereNotNull('status')->distinct()->pluck('class_id')->flip();
        $toMark = $held->filter(fn ($c) => !isset($marked[$c->id]))->sortBy('starts_at')->values();

        $classroomToday = DB::table('att_sessions')->where('held_on', $today->toDateString())
            ->when(!$manager, fn ($q) => $q->where('taken_by_type', 'staff')->where('taken_by', $staff->id))->count();

        // Courses this teacher teaches (from their classes); everything for a manager.
        $courses = $manager ? null : DB::table('online_classes')->where('teacher_id', $staff->id)->distinct()->pluck('course_name');
        $scopeCourses = fn ($q, string $col) => $courses && $courses->isNotEmpty() ? $q->whereIn($col, $courses) : $q;

        $doubtsQ = DB::table('doubts')->where('status', 'open')
            ->where(fn ($q) => $manager ? $q : $q->where('assigned_staff_id', $staff->id)->orWhereNull('assigned_staff_id'));
        $doubtsQ = $scopeCourses($doubtsQ, 'course_name');
        $doubts = (clone $doubtsQ)->orderBy('last_activity_at')->limit(5)->get(['id', 'title', 'student_name', 'enrollment_no', 'last_activity_at', 'assigned_staff_id']);
        $doubtCount = (clone $doubtsQ)->count();

        $subsQ = DB::table('lms_submissions as s')->join('lms_lessons as l', 'l.id', '=', 's.lms_lesson_id')->join('lms_modules as m', 'm.id', '=', 'l.lms_module_id')
            ->join('lms_courses as c', 'c.id', '=', 'm.lms_course_id')->where('s.status', 'submitted');
        $subsQ = $scopeCourses($subsQ, 'c.course_name');
        $subs = (clone $subsQ)->orderBy('s.submitted_at')->limit(5)->get(['s.id', 's.student_name', 's.enrollment_no', 's.submitted_at', 's.is_late', 'l.title', 'c.id as course_id', 'c.course_name']);
        $subCount = (clone $subsQ)->count();

        return [
            'manager' => $manager, 'today' => $today, 'todayClasses' => $todayClasses, 'upcoming' => $upcoming, 'toMark' => $toMark,
            'classroomToday' => $classroomToday, 'doubts' => $doubts, 'doubtCount' => $doubtCount, 'subs' => $subs, 'subCount' => $subCount,
            'courses' => $courses,
        ];
    }

    public static function local($utc): Carbon
    {
        return Carbon::parse($utc, 'UTC')->tz(self::TZ);
    }
}
