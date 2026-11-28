<?php

namespace App\Http\Controllers;

use App\Models\StaffMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/** The staff portal reached through Employee Login (exam staff and teachers). */
class StaffController extends Controller
{
    public function dashboard()
    {
        $staff = Auth::guard('staff')->user();

        return view('staff.dashboard', [
            'staff' => $staff,
            'duties' => StaffMember::ROLE_DUTIES[$staff->role] ?? '',
            'desk' => in_array($staff->role, ['teacher', 'academic_admin'], true) ? \App\Support\TeacherDesk::for($staff) : null,
        ]);
    }

    public function changePassword(Request $request)
    {
        $staff = Auth::guard('staff')->user();
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ]);

        if (!Hash::check($data['current_password'], $staff->password)) {
            return back()->withErrors(['current_password' => 'Your current password is not correct.']);
        }

        $staff->password = $data['password'];
        $staff->save();

        return back()->with('success', 'Password changed.');
    }

    public function logout(Request $request)
    {
        Auth::guard('staff')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Employeelogin')->with('success', 'You have signed out.');
    }
}
