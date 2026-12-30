<?php

namespace App\Http\Controllers;

use App\Models\InstituteStudentPersonalDetails;
use App\Models\MarksheetSemester;
use App\Models\MarksheetSubmit;
use App\Models\OldMarksheetSemester;
use App\Models\OldMarksheetSemester226;
use App\Models\OldMarksheetSubmit;
use App\Models\OldMarksheetSubmit226;
use App\Models\OldStudentfromInstituteNew;
use App\Models\OldStudentfromInstituteNew226;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Public result check: a student enters an enrollment number and date of birth
 * and sees the marksheets the Council has already approved for them.
 *
 * Deliberate limits:
 *  - Only approved semesters are shown. A pending or rejected marksheet is not
 *    a result yet, so the page says the result is not published instead.
 *  - Nothing personal beyond name, father's name, course, centre and marks is
 *    shown — no address, phone, e-mail, Aadhaar or photograph.
 *  - A wrong enrollment number and a wrong date of birth give the same message,
 *    so the page cannot be used to confirm that an enrollment number exists.
 *  - This is an information copy. It is not the official marksheet and carries
 *    no print or download button; the study centre issues the real document.
 *
 * Three student records exist side by side (the old batch, the 2022-26 batch
 * and the current system), so all three are searched in turn.
 */
class PublicResultController extends Controller
{
    public function index()
    {
        return view('public-result', [
            'searched' => false,
            'enrollment' => '',
            'dob' => '',
            'student' => null,
            'semesters' => collect(),
            'error' => null,
        ]);
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'enrollment_no' => ['required', 'string', 'max:60'],
            'dob' => ['required', 'date'],
        ], [
            'enrollment_no.required' => 'Please enter your enrollment number.',
            'dob.required' => 'Please enter your date of birth.',
            'dob.date' => 'Please enter a valid date of birth.',
        ]);

        $enrollment = trim($validated['enrollment_no']);
        $dob = Carbon::parse($validated['dob'])->toDateString();

        $found = $this->find226($enrollment, $dob)
            ?? $this->findOld($enrollment, $dob)
            ?? $this->findNew($enrollment, $dob);

        // One message for "no such student" and for "date of birth does not
        // match", so the page never confirms that an enrollment number exists.
        if ($found === null) {
            return view('public-result', [
                'searched' => true,
                'enrollment' => $enrollment,
                'dob' => $validated['dob'],
                'student' => null,
                'semesters' => collect(),
                'error' => 'no-match',
            ]);
        }

        return view('public-result', [
            'searched' => true,
            'enrollment' => $enrollment,
            'dob' => $validated['dob'],
            'student' => $found['student'],
            'semesters' => $found['semesters'],
            'error' => $found['semesters']->isEmpty() ? 'not-published' : null,
        ]);
    }

    /** 2022-26 batch. */
    private function find226(string $enrollment, string $dob): ?array
    {
        $student = OldStudentfromInstituteNew226::where('enrollment_no', $enrollment)
            ->whereDate('old_dob', $dob)
            ->where('status', 'approved')
            ->first();

        if (!$student) {
            return null;
        }

        $marks = OldMarksheetSubmit226::where('enrollment_no', $enrollment)->get();
        $semesters = OldMarksheetSemester226::where('enrollment_no', $enrollment)
            ->where('marksheet_status', 'approved')
            ->orderBy('syllabus_year')
            ->get();

        return [
            'student' => $this->studentCard(
                $student->old_name,
                $student->old_fathername,
                $student->old_course,
                $student->old_course_department,
                $student->old_centre,
                $enrollment,
                $student->old_session,
            ),
            'semesters' => $this->buildSemesters($semesters, $marks),
        ];
    }

    /** Old batch. */
    private function findOld(string $enrollment, string $dob): ?array
    {
        $student = OldStudentfromInstituteNew::where('enrollment_no', $enrollment)
            ->whereDate('old_dob', $dob)
            ->where('status', 'approved')
            ->first();

        if (!$student) {
            return null;
        }

        $marks = OldMarksheetSubmit::where('enrollment_no', $enrollment)->get();
        $semesters = OldMarksheetSemester::where('enrollment_no', $enrollment)
            ->where('marksheet_status', 'approved')
            ->orderBy('syllabus_year')
            ->get();

        return [
            'student' => $this->studentCard(
                $student->old_name,
                $student->old_fathername,
                $student->old_course,
                $student->old_course_department,
                $student->old_centre,
                $enrollment,
                $student->old_session,
            ),
            'semesters' => $this->buildSemesters($semesters, $marks),
        ];
    }

    /** Current admission system. */
    private function findNew(string $enrollment, string $dob): ?array
    {
        $student = InstituteStudentPersonalDetails::where('applicant_enrollment_no', $enrollment)
            ->whereDate('applicant_dob', $dob)
            ->where('status', 'approved')
            ->first();

        if (!$student) {
            return null;
        }

        $marks = MarksheetSubmit::where('enrollment_no', $enrollment)->get();
        $semesters = MarksheetSemester::where('enrollment_no', $enrollment)
            ->where('marksheet_status', 'approved')
            ->orderBy('syllabus_year')
            ->get();

        return [
            'student' => $this->studentCard(
                trim(($student->applicant_first_name ?? '') . ' ' . ($student->applicant_last_name ?? '')),
                $student->applicant_father_name,
                $student->applicant_course,
                $student->applicant_course_department,
                $student->institute_name,
                $enrollment,
                $student->applicant_course_session,
            ),
            'semesters' => $this->buildSemesters($semesters, $marks),
        ];
    }

    /** @return array<string, string|null> */
    private function studentCard(?string $name, ?string $father, ?string $course, ?string $department, ?string $centre, string $enrollment, ?string $session): array
    {
        return [
            'name' => $name ?: null,
            'father' => $father ?: null,
            'course' => $course ?: null,
            'department' => $department ?: null,
            'centre' => $centre ?: null,
            'enrollment' => $enrollment,
            'session' => $session ?: null,
        ];
    }

    /**
     * Groups the approved semesters with their subject rows and totals. The
     * overall verdict is only called a pass when every subject row says so;
     * anything else is left to the subject table rather than guessed at.
     */
    private function buildSemesters(Collection $semesters, Collection $marks): Collection
    {
        return $semesters->map(function ($semester) use ($marks) {
            $rows = $marks->where('syllabus_year', $semester->syllabus_year)
                ->sortBy(fn ($m) => $m->subject_code ?: $m->subject_name, SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            $maxTotal = $rows->sum(fn ($m) => (float) $m->theory_max_marks + (float) $m->practical_max_marks);
            $obtained = $rows->sum(fn ($m) => (float) $m->total_marks);
            $results = $rows->pluck('result')->filter()->map(fn ($r) => strtolower(trim($r)));

            return [
                'label' => $semester->semester_label ?: $semester->syllabus_year,
                'syllabus_year' => $semester->syllabus_year,
                'published_on' => $semester->date_of_publication ?: $semester->approved_at,
                'exam_held' => $rows->first()?->getRawOriginal('main_examheld')
                    ?: ($rows->first()?->getRawOriginal('exam_held_date') ?: $semester->exam_held_date),
                'rows' => $rows,
                'max_total' => $maxTotal,
                'obtained' => $obtained,
                'percentage' => $maxTotal > 0 ? round($obtained / $maxTotal * 100, 2) : null,
                'all_pass' => $results->isNotEmpty() && $results->every(fn ($r) => $r === 'pass'),
            ];
        })->filter(fn ($s) => $s['rows']->isNotEmpty())->values();
    }
}
