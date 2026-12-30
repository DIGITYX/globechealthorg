<?php

namespace App\Http\Controllers;

use App\Models\StudentReview;
use App\Models\TestimonialContent;
use App\Services\ExamModeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Reviews from the council's own students and study centres.
 *
 * The office asked for testimonials on the landing page but nobody had sent any
 * in, because there was no way for a student to write one: the admin panel's
 * Testimonials form was the only entry. A student signs in to the portal,
 * writes a review against their own enrollment number and course, and the
 * office approves it before it appears anywhere. Nothing is invented and no
 * review is published without the writer's own consent to show their name.
 */
class ReviewController extends Controller
{
    /** Student portal: write a review, and see the one already sent. */
    public function student()
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('student-review')]);

            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to write a review.');
        }
        $student = [
            'source' => (string) session('student_type'),
            'enrollment_no' => (string) session('student_enrollment'),
            'name' => (string) session('student_name'),
        ];
        $student['course'] = $this->courseOf($student['source'], $student['enrollment_no']);
        $mine = StudentReview::where('source', 'student')
            ->where('enrollment_no', $student['enrollment_no'])
            ->orderByDesc('id')->get();

        return view('reviews.student', compact('student', 'mine') + ['statuses' => StudentReview::STATUSES]);
    }

    public function storeStudent(Request $request)
    {
        if (!session('student_login') || !session('student_enrollment')) {
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in first.');
        }
        $data = $this->validated($request);
        $enrollment = (string) session('student_enrollment');
        $type = (string) session('student_type');

        if (StudentReview::where('source', 'student')->where('enrollment_no', $enrollment)
            ->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('failed', 'You have already sent a review. The office will look at it.');
        }

        StudentReview::create($data + [
            'source' => 'student',
            'enrollment_no' => $enrollment,
            'student_type' => $type,
            'name' => (string) session('student_name'),
            'course' => $this->courseOf($type, $enrollment),
            'designation' => $this->courseOf($type, $enrollment),
            'status' => 'pending',
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'Thank you. Your review has been sent to the Council and will appear on the website once it is approved.');
    }

    /** Centre panel: a centre writes about working with the Council. */
    public function storeCentre(Request $request)
    {
        $centre = Auth::guard('center')->user();
        abort_unless($centre, 403);
        $data = $this->validated($request);

        if (StudentReview::where('source', 'centre')->where('institute_id', $centre->id)
            ->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('failed', 'Your centre has already sent a review.');
        }

        StudentReview::create($data + [
            'source' => 'centre',
            'institute_id' => $centre->id,
            'name' => (string) $centre->institute_name,
            'designation' => 'Study Centre',
            'status' => 'pending',
            'ip' => $request->ip(),
        ]);

        return back()->with('success', 'Thank you. Your review has been sent to the Council for approval.');
    }

    // ── Admin side (inside the admin dashboard's Testimonials section) ──

    public function pending(Request $request)
    {
        $status = array_key_exists((string) $request->query('status'), StudentReview::STATUSES)
            ? $request->query('status') : 'pending';

        return response()->json([
            'status' => 200,
            'counts' => StudentReview::selectRaw("SUM(status='pending') pending, SUM(status='approved') approved, SUM(status='rejected') rejected")->first(),
            'reviews' => StudentReview::where('status', $status)->orderByDesc('id')->limit(200)->get(),
        ]);
    }

    /** Approve: the review is copied into the testimonials the landing page shows. */
    public function approve(int $id)
    {
        $review = StudentReview::findOrFail($id);
        if ($review->status !== 'pending') {
            return response()->json(['status' => 422, 'message' => 'Only a review waiting for approval can be approved.'], 422);
        }
        if (!$review->consent) {
            return response()->json(['status' => 422, 'message' => 'This person did not agree to have their name shown on the website, so it cannot be published.'], 422);
        }
        DB::transaction(function () use ($review) {
            $t = TestimonialContent::create([
                'testimonial_name' => $review->name,
                'testimonial_designation' => $review->designation ?: $review->course,
                'testimonial_review' => $review->review,
                'testimonial_rating' => $review->rating,
                'testimonial_image' => $this->photoOf($review),
            ]);
            $review->update([
                'status' => 'approved', 'testimonial_id' => $t->id, 'reject_reason' => null,
                'reviewed_at' => now(), 'reviewed_by' => Auth::guard('admin')->id(),
            ]);
        });

        return response()->json(['status' => 200, 'message' => 'Approved. It is now on the website.']);
    }

    public function reject(Request $request, int $id)
    {
        $review = StudentReview::findOrFail($id);
        if ($review->status !== 'pending') {
            return response()->json(['status' => 422, 'message' => 'Only a review waiting for approval can be rejected.'], 422);
        }
        $reason = trim((string) $request->validate(['reason' => 'required|string|max:255'])['reason']);
        $review->update([
            'status' => 'rejected', 'reject_reason' => $reason,
            'reviewed_at' => now(), 'reviewed_by' => Auth::guard('admin')->id(),
        ]);

        return response()->json(['status' => 200, 'message' => 'Marked as not used. The review itself is kept.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:30|max:600',
            'consent' => 'accepted',
        ], [
            'review.min' => 'Please write at least a couple of sentences (30 characters).',
            'review.max' => 'Please keep the review under 600 characters.',
            'consent.accepted' => 'Please tick the box to let us show your name with the review.',
        ]) + ['consent' => true];
    }

    /** The student's own passport photo, when the record has one. */
    private function photoOf(StudentReview $review): ?string
    {
        if ($review->source !== 'student' || !$review->enrollment_no) {
            return null;
        }
        foreach (ExamModeService::SOURCES as $source => [$table, $enrollCol]) {
            if ($review->student_type && $source !== $review->student_type) {
                continue;
            }
            foreach (['applicant_profile', 'online_applicant_profile', 'old_profile'] as $col) {
                if (!\Illuminate\Support\Facades\Schema::hasColumn($table, $col)) {
                    continue;
                }
                $photo = DB::table($table)->where($enrollCol, $review->enrollment_no)->value($col);
                if ($photo) {
                    return (string) $photo;
                }
            }
        }

        return null;
    }

    /** The course name on the student's own record. */
    private function courseOf(string $source, string $enrollment): ?string
    {
        if (!isset(ExamModeService::SOURCES[$source], ExamModeService::COURSE_COLS[$source])) {
            return null;
        }
        [$table, $enrollCol] = ExamModeService::SOURCES[$source];
        [$courseCol] = ExamModeService::COURSE_COLS[$source];

        $value = DB::table($table)->where($enrollCol, $enrollment)->value($courseCol);

        return $value ? (string) $value : null;
    }
}
