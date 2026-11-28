<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Support\ReferralService;
use Illuminate\Support\Facades\DB;

/** Student side: "Refer a Friend" — own code, share link, reward per course, own referrals. */
class ReferralController extends Controller
{
    public function index()
    {
        if (!session('student_login') || !session('student_enrollment') || !session('student_type')) {
            session(['student_return' => route('refer')]);
            return redirect()->route('Studentlogin')->with('failed', 'Please sign in to refer a friend.');
        }
        $student = ['source' => (string) session('student_type'), 'enrollment_no' => (string) session('student_enrollment'), 'name' => (string) session('student_name')];
        $rows = ReferralService::refresh(DB::table('referrals')->where('referrer_source', $student['source'])->where('referrer_enrollment', $student['enrollment_no'])->orderByDesc('id')->get());
        $rates = DB::table('referral_rates')->where('is_active', true)->where('amount', '>', 0)->orderBy('course_name')->get();
        $link = route('online-application', ['ref' => $student['enrollment_no']]);
        $totals = [
            'count' => $rows->count(),
            'earned' => (float) $rows->whereIn('status', ['approved', 'paid'])->sum('amount'),
            'paid' => (float) $rows->where('status', 'paid')->sum('amount'),
        ];

        return view('referral.student', compact('student', 'rows', 'rates', 'link', 'totals') + ['statuses' => ReferralService::STATUSES]);
    }
}
