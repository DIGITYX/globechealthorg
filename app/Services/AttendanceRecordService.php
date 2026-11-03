<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\DocumentFee226;
use App\Models\DocumentFeeNew;

/**
 * Shared logic for the subject-wise attendance record.
 *
 * The whole feature is the transcript flow minus marks, so this service keeps
 * the two genuinely cohort-specific pieces (student lookup, subject snapshot)
 * behind one interface and both panels call the same methods.
 */
class AttendanceRecordService
{
    /** The transcript service matching a cohort section. */
    public function transcriptServiceFor(string $section)
    {
        return $section === 'new'
            ? new TranscriptNewService()
            : new Transcript226Service();
    }

    /** Look up the student for an enrollment number within a cohort. */
    public function studentFor(string $enrollmentNo, string $section)
    {
        return $this->transcriptServiceFor($section)->studentFor($enrollmentNo);
    }

    /** The wallet purpose for a cohort — used for the debit and its ledger note. */
    public function purposeFor(string $section): string
    {
        return $section === 'new' ? 'student_new_attendance_record' : 'student_226_attendance_record';
    }

    /** Document label used in wallet notes and messages. */
    public function documentLabel(string $section): string
    {
        return ($section === 'new' ? 'New student' : '22-26') . ' attendance record';
    }

    /** The fee resolver for a cohort. */
    public function feeResolverFor(string $section)
    {
        return $section === 'new'
            ? [DocumentFeeNew::class, 'resolveAttendanceRecordFee']
            : [DocumentFee226::class, 'resolveAttendanceRecordFee'];
    }

    /** Normalise and validate a submitted processing mode. */
    public function sanitizeMode(?string $mode): string
    {
        return $mode === 'express' ? 'express' : 'normal';
    }

    /** Attendance-record fee for a cohort in the requested processing mode. */
    public function resolveFee(string $section, string $mode): float
    {
        [$class, $method] = $this->feeResolverFor($section);

        return (float) $class::$method(false, $mode);
    }

    /**
     * Freeze the subject rows for a record: every subject of every approved
     * year, paired with the syllabus hours that cap what the institute may
     * enter.
     *
     * Mirrors the transcript snapshot minus the marks — the subject set still
     * comes from the student's approved marksheet years so an attendance record
     * covers exactly the subjects the transcript does.
     */
    public function snapshotSubjects(AttendanceRecord $record, string $enrollmentNo, string $section): int
    {
        $service = $this->transcriptServiceFor($section);
        $student = $service->studentFor($enrollmentNo);
        if (!$student) {
            return 0;
        }

        $record->subjects()->delete();

        $codes = $service->subjectCodesFor($student);
        $courseHours = $service->syllabusHoursFor($student);
        $created = 0;

        foreach ($service->approvedSemesterYears($student) as $year) {
            foreach ($service->marksForYear($enrollmentNo, $year, $codes) as $m) {
                $hours = $courseHours[$m->subject_name] ?? null;

                $record->subjects()->create([
                    'syllabus_year' => $year,
                    'subject_code' => $codes[$m->subject_name] ?? ($m->subject_code ?: null),
                    'subject_name' => $m->subject_name,
                    // Which exam parts this subject actually has — a practical-only
                    // subject never asks the institute for theory hours.
                    'has_theory' => $m->theory_max_marks !== null || $m->theory_marks !== null,
                    'has_practical' => $m->practical_max_marks !== null || $m->practical_marks !== null,
                    'course_theory_hours' => is_array($hours) ? ($hours['theory'] ?: null) : null,
                    'course_practical_hours' => is_array($hours) ? ($hours['practical'] ?: null) : null,
                    'theory_hours' => null,
                    'practical_hours' => null,
                ]);
                $created++;
            }
        }

        return $created;
    }

    /**
     * Recalculate every subject percentage and the record's overall figure.
     *
     * The overall percentage is the sum of conducted hours over the sum of
     * syllabus hours across all subjects — a single weighted number, so a
     * subject with more prescribed hours weighs more, which is the honest way
     * to summarise a whole course.
     */
    public function recalculate(AttendanceRecord $record): ?float
    {
        $totalEntered = 0.0;
        $totalPrescribed = 0.0;

        foreach ($record->subjects()->get() as $subject) {
            $subject->recalculatePercentages();
            $subject->save();

            // Only the parts the subject actually has count towards the overall
            // figure — a subject with no theory paper contributes no theory hours.
            $parts = [];
            if ($subject->hasTheory()) {
                $parts[] = [$subject->theory_hours, $subject->course_theory_hours];
            }
            if ($subject->hasPractical()) {
                $parts[] = [$subject->practical_hours, $subject->course_practical_hours];
            }

            foreach ($parts as [$entered, $prescribed]) {
                $prescribed = (float) $prescribed;
                if ($prescribed <= 0.0) {
                    continue;
                }
                $totalPrescribed += $prescribed;
                $totalEntered += (float) $entered;
            }
        }

        $overall = $totalPrescribed > 0.0
            ? round(($totalEntered / $totalPrescribed) * 100, 2)
            : null;

        $record->total_percentage = $overall;
        $record->save();

        return $overall;
    }

    /**
     * True when a subject is still missing hours for a part it actually has.
     * A part the marksheet does not carry is never required.
     */
    public function hasMissingHours(AttendanceRecord $record): bool
    {
        return $record->subjects()->get()->contains(fn ($s) => $s->hoursMissing());
    }

    /**
     * Subject rows grouped by year, shaped for the entry table, the read-only
     * admin hours view and the view modal alike.
     */
    public function subjectsByYear(AttendanceRecord $record): array
    {
        $years = [];

        foreach ($record->subjects->groupBy('syllabus_year') as $year => $rows) {
            $years[] = [
                'year' => $year,
                'rows' => $rows->values()->map(function ($s) {
                    return [
                        'subject_id' => $s->id,
                        'subject_code' => $s->subject_code,
                        'subject_name' => $s->subject_name,
                        'has_theory' => $s->hasTheory(),
                        'has_practical' => $s->hasPractical(),
                        'course_theory_hours' => $s->course_theory_hours,
                        'course_practical_hours' => $s->course_practical_hours,
                        'theory_hours' => $s->theory_hours,
                        'practical_hours' => $s->practical_hours,
                        'theory_percentage' => $s->theory_percentage,
                        'practical_percentage' => $s->practical_percentage,
                    ];
                })->all(),
            ];
        }

        return $years;
    }

    /**
     * Data for the printable attendance record page — deliberately the same
     * shape as the transcript view data so the two pages feel identical.
     */
    public function buildViewData(AttendanceRecord $record): array
    {
        return [
            'record' => $record,
            'sectionLabel' => $record->sectionLabel(),
            'years' => $this->subjectsByYear($record),
            'subjects' => $record->subjects,
            'total_percentage' => $record->total_percentage,
            'sign' => \App\Models\AddSign::first(),
        ];
    }
}
