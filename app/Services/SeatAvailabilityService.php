<?php

namespace App\Services;

/**
 * Single source of truth for "can this course batch still take an admission?".
 *
 * The three sections keep their limits in three separate tables:
 *   new  -> course_seats        (total_seat)
 *   old  -> occupied_old        (total_seats + filled_seats baseline)
 *   226  -> occupied_22_26      (total_seats + filled_seats baseline)
 *
 * Rules:
 *  - Occupied seats are DERIVED from real approved admissions, so approving adds
 *    to the count and rejecting frees the seat again.
 *  - A stored filled_seats value is still honoured as a floor (manual baseline).
 *  - A configured total of 0 means "explicitly unlimited": the admin opted that
 *    batch out of a cap, so it is admittable but never reported full.
 *  - NO row for course + session + month means the batch is NOT CONFIGURED, and
 *    a new admission is refused until the admin sets a seat limit for it.
 *
 * Course / session / month are matched case- and whitespace-insensitively: the
 * seat's month comes from the batch schedule and the student's batch comes from
 * the admission form, and the batch schedule is session- and exam-held-driven,
 * so a casing or trailing-space drift must not hide a genuine occupant — nor
 * make a configured limit look unconfigured.
 */
class SeatAvailabilityService
{
    public const NEW_STUDENT = 'new';
    public const OLD_STUDENT = 'old';
    public const STUDENT_226 = '226';

    /** A configured total of 0 means the batch has no cap. */
    public const UNLIMITED_TOTAL = 0;

    /** Case/whitespace-insensitive equality filter for a seat-key column. */
    private static function whereSeatKey($query, string $column, ?string $value)
    {
        if ($value === null || trim((string) $value) === '') {
            return $query; // no filter when the key part is unknown
        }

        return $query->whereRaw('LOWER(TRIM(' . $column . ')) = ?', [mb_strtolower(trim((string) $value))]);
    }

    /** Count approved NEW-student admissions consuming a seat (course+session+month). */
    public static function countNewStudentSeats(?string $course, ?string $session, ?string $month): int
    {
        if ($course === null || trim($course) === '') {
            return 0;
        }

        $admin = self::whereSeatKey(
            \App\Models\StudentPersonalDetails::whereRaw('LOWER(TRIM(status)) = ?', ['approved']),
            'applicant_course', $course
        );
        $admin = self::whereSeatKey($admin, 'applicant_course_session', $session);
        $admin = self::whereSeatKey($admin, 'applicant_course_month', $month)->count();

        $institute = self::whereSeatKey(
            \App\Models\InstituteStudentPersonalDetails::whereRaw('LOWER(TRIM(status)) = ?', ['approved']),
            'applicant_course', $course
        );
        $institute = self::whereSeatKey($institute, 'applicant_course_session', $session);
        $institute = self::whereSeatKey($institute, 'applicant_course_month', $month)->count();

        $online = self::whereSeatKey(
            \App\Models\OnlineApplication::whereRaw('LOWER(TRIM(status)) = ?', ['approved'])->whereNotNull('admission_pdf'),
            'online_applicant_chcourse', $course
        );
        $online = self::whereSeatKey($online, 'online_applicant_csession', $session);
        $online = self::whereSeatKey($online, 'online_applicant_chmonths', $month)->count();

        return $admin + $institute + $online;
    }

    /** Count approved OLD-student admissions consuming a seat (admin + institute tables). */
    public static function countOldStudentSeats(?string $course, ?string $session, ?string $month): int
    {
        if ($course === null || trim($course) === '') {
            return 0;
        }

        $total = 0;
        foreach ([\App\Models\OldStudentfromNew::class, \App\Models\OldStudentfromInstituteNew::class] as $model) {
            $query = self::whereSeatKey(
                $model::whereRaw('LOWER(TRIM(status)) = ?', ['approved']),
                'old_course', $course
            );
            $query = self::whereSeatKey($query, 'old_session', $session);
            $total += self::whereSeatKey($query, 'old_months', $month)->count();
        }

        return $total;
    }

    /** Count approved 22-26 admissions consuming a seat (admin + institute tables). */
    public static function count226StudentSeats(?string $course, ?string $session, ?string $month): int
    {
        if ($course === null || trim($course) === '') {
            return 0;
        }

        $total = 0;
        foreach ([\App\Models\OldStudentfromNew226::class, \App\Models\OldStudentfromInstituteNew226::class] as $model) {
            $query = self::whereSeatKey(
                $model::whereRaw('LOWER(TRIM(status)) = ?', ['approved']),
                'old_course', $course
            );
            $query = self::whereSeatKey($query, 'old_session', $session);
            $total += self::whereSeatKey($query, 'old_months', $month)->count();
        }

        return $total;
    }

    /** Occupied seats for a section (derived from admissions). */
    public static function countOccupied(string $section, ?string $course, ?string $session, ?string $month): int
    {
        return match ($section) {
            self::OLD_STUDENT => self::countOldStudentSeats($course, $session, $month),
            self::STUDENT_226 => self::count226StudentSeats($course, $session, $month),
            default => self::countNewStudentSeats($course, $session, $month),
        };
    }

    /** The seat-limit row for a course batch, or null when none is configured. */
    public static function seatRow(string $section, ?string $course, ?string $session, ?string $month)
    {
        if ($course === null || trim($course) === '') {
            return null;
        }

        $model = match ($section) {
            self::OLD_STUDENT => \App\Models\ClgOccupiedOld::class,
            self::STUDENT_226 => \App\Models\ClgOccupied226::class,
            default => \App\Models\CourseSeat::class,
        };

        $query = self::whereSeatKey($model::query(), 'course', $course);

        // Only narrow by the key parts we actually know: the seat form and the
        // admission form both send all three, but a partial lookup must not
        // silently miss the row.
        if ($session !== null && trim((string) $session) !== '') {
            $query = self::whereSeatKey($query, 'session', $session);
        }
        if ($month !== null && trim((string) $month) !== '') {
            $query = self::whereSeatKey($query, 'month', $month);
        }

        return $query->first();
    }

    /** Configured total for a seat row (new uses total_seat, old/22-26 total_seats). */
    public static function totalOf($seatRow): int
    {
        if (! $seatRow) {
            return 0;
        }

        return (int) ($seatRow->total_seat ?? $seatRow->total_seats ?? 0);
    }

    /**
     * Resolve the full state of a course batch.
     *
     * @return array{
     *   configured: bool, unlimited: bool, total: ?int, occupied: ?int,
     *   available: ?int, full: bool, message: string, row: mixed
     * }
     */
    public static function resolve(string $section, ?string $course, ?string $session, ?string $month): array
    {
        if ($course === null || trim((string) $course) === '') {
            return [
                'configured' => false, 'unlimited' => false, 'total' => null, 'occupied' => null,
                'available' => null, 'full' => false, 'message' => 'No course selected.', 'row' => null,
            ];
        }

        $row = self::seatRow($section, $course, $session, $month);

        if (! $row) {
            return self::unconfiguredState();
        }

        return self::resolveForRow($section, $row);
    }

    /**
     * The state a course batch has when no seat limit row exists for it: a new
     * admission is blocked until the admin configures one.
     */
    public static function unconfiguredState(): array
    {
        return [
            'configured' => false, 'unlimited' => false, 'total' => null, 'occupied' => null,
            'available' => null, 'full' => false, 'row' => null,
            'message' => 'No seat limit is set for this course batch. Please set the seat limit in '
                . 'Academics - Seat Configuration before admitting a student.',
        ];
    }

    /**
     * State of a batch whose seat row is already loaded (used by the occupied
     * list endpoints so they do not re-query the row for every listing).
     */
    public static function resolveForRow(string $section, $row): array
    {
        $total = self::totalOf($row);
        $counted = self::countOccupied($section, $row->course, $row->session, $row->month);

        // A manual filled_seats baseline still counts (old / 22-26 only).
        $occupied = max((int) ($row->filled_seats ?? 0), $counted);

        if ($total <= self::UNLIMITED_TOTAL) {
            return [
                'configured' => true, 'unlimited' => true, 'total' => $total, 'occupied' => $occupied,
                'available' => null, 'full' => false, 'row' => $row,
                'message' => 'Unlimited seats for this batch (' . $occupied . ' admitted so far).',
            ];
        }

        $available = max(0, $total - $occupied);

        return [
            'configured' => true, 'unlimited' => false, 'total' => $total, 'occupied' => $occupied,
            'available' => $available, 'full' => $available === 0, 'row' => $row,
            'message' => $available === 0
                ? 'No seats available for this course.'
                : $available . ' seat(s) available of ' . $total . '.',
        ];
    }

    /**
     * Why a NEW admission must be refused for this batch, or null when it is allowed.
     *
     * Returns null when any key part is missing: without course + session + month
     * the batch cannot be identified, so the caller's own validation reports it.
     */
    public static function blockReason(string $section, ?string $course, ?string $session, ?string $month): ?string
    {
        foreach ([$course, $session, $month] as $keyPart) {
            if ($keyPart === null || trim((string) $keyPart) === '') {
                return null;
            }
        }

        $state = self::resolve($section, $course, $session, $month);

        if (! $state['configured']) {
            return $state['message'];
        }

        if ($state['full']) {
            return 'No seats are available for this course batch: all '
                . $state['total'] . ' seat(s) are occupied.';
        }

        return null;
    }
}
