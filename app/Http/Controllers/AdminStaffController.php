<?php

namespace App\Http\Controllers;

use App\Models\AddInstitute;
use App\Models\AuditLog;
use App\Models\StaffMember;
use App\Services\ExamModeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Admin → Online Exam: staff accounts and roles, and the exam-mode review
 * (online / offline exam per student). Admin login only.
 */
class AdminStaffController extends Controller
{
    public function index()
    {
        return view('admindashboard.staff.index', [
            'staff' => StaffMember::orderBy('role')->orderBy('name')->get(),
            'roles' => StaffMember::ROLES,
            'duties' => StaffMember::ROLE_DUTIES,
            'institutes' => AddInstitute::orderBy('institute_name')->pluck('institute_name'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:staff_members,email',
            'mobile' => 'nullable|digits:10',
            'role' => ['required', Rule::in(array_keys(StaffMember::ROLES))],
            'institute_name' => 'nullable|string|max:255',
            'password' => ['required', Password::min(10)->letters()->numbers()],
        ]);

        $staff = StaffMember::create($data + ['is_active' => true, 'created_by' => Auth::guard('admin')->id()]);
        $this->audit('staff.created', $staff, ['role' => $staff->role]);

        return back()->with('success', "Account created for {$staff->name}. Share the password with them in person or by phone; they can change it after signing in.");
    }

    public function update(Request $request, StaffMember $staff)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(StaffMember::ROLES))],
            'institute_name' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
            'password' => ['nullable', Password::min(10)->letters()->numbers()],
        ]);

        $before = $staff->only(['role', 'institute_name', 'is_active']);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $staff->fill($data)->save();
        $this->audit('staff.updated', $staff, ['before' => $before, 'after' => $staff->only(['role', 'institute_name', 'is_active']), 'password_reset' => isset($data['password'])]);

        return back()->with('success', "Saved changes for {$staff->name}.");
    }

    public function examModes(Request $request, ExamModeService $modes)
    {
        return view('admindashboard.staff.exam-mode', [
            'summary' => $modes->summary(),
            'students' => $modes->headOfficeStudents($request->query('q')),
            'search' => $request->query('q'),
        ]);
    }

    public function decideExamMode(Request $request, ExamModeService $modes)
    {
        $data = $request->validate([
            'student_source' => ['required', Rule::in(['admin', 'old_admin', '226_admin'])],
            'enrollment_no' => 'required|string|max:100',
            'mode' => ['required', Rule::in([ExamModeService::ONLINE, ExamModeService::OFFLINE])],
            'reason' => 'required|string|min:5|max:1000',
        ]);

        if (!$modes->exists($data['student_source'], $data['enrollment_no'])) {
            return back()->withErrors(['enrollment_no' => 'No such student in that list.']);
        }

        $previous = DB::table('exam_mode_overrides')
            ->where('student_source', $data['student_source'])->where('enrollment_no', $data['enrollment_no'])->value('mode');

        DB::table('exam_mode_overrides')->updateOrInsert(
            ['student_source' => $data['student_source'], 'enrollment_no' => $data['enrollment_no']],
            ['mode' => $data['mode'], 'reason' => $data['reason'], 'decided_by' => Auth::guard('admin')->id(), 'updated_at' => now(), 'created_at' => now()]
        );

        $this->audit('exam_mode.decided', null, $data + ['previous' => $previous]);

        return back()->with('success', "Exam mode for {$data['enrollment_no']} set to " . strtoupper($data['mode']) . '.');
    }

    private function audit(string $action, ?StaffMember $staff, array $meta): void
    {
        if (!config('security.audit_log.enabled')) {
            return;
        }
        $admin = Auth::guard('admin')->user();
        AuditLog::create([
            'user_type' => 'admin',
            'user_id' => $admin?->getAuthIdentifier(),
            'email' => $admin->adminemail ?? null,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'meta' => ($staff ? ['staff_id' => $staff->id, 'staff_email' => $staff->email] : []) + $meta,
        ]);
    }
}
