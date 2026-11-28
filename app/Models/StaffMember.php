<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Exam staff and teachers. They sign in through "Employee Login" (guard
 * `staff`), always with the emailed one-time code.
 */
class StaffMember extends Authenticatable
{
    protected $table = 'staff_members';

    protected $fillable = [
        'name', 'email', 'mobile', 'password', 'role', 'institute_name', 'is_active', 'last_login_at', 'created_by',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /** Roles and what each may do (enforced on the server, not only in menus). */
    public const ROLES = [
        'exam_controller' => 'Exam Controller',
        'examiner' => 'Examiner',
        'invigilator' => 'Invigilator',
        'academic_admin' => 'Academic Admin',
        'teacher' => 'Teacher',
        'accounts' => 'Accounts',
        'counsellor' => 'Admission Counsellor',
        'hr' => 'HR',
    ];

    public const ROLE_DUTIES = [
        'exam_controller' => 'Question approval, exam schedule, allotment, publishing and result release.',
        'examiner' => 'Marks only the anonymised written answers assigned to them.',
        'invigilator' => 'Watches live exams of their scope and reports incidents; cannot change marks.',
        'academic_admin' => 'Courses, timetable, online classes and teacher assignment.',
        'accounts' => 'Student fee plans, fee accounts, receipts and the dues report.',
        'counsellor' => 'Admission enquiries: follow-ups, counselling notes and conversions.',
        'hr' => 'Employees, attendance and payroll (payslips).',
        'teacher' => 'Own online classes (free Jitsi rooms or Google Meet), class materials, attendance, student doubts and assignment marking.',
    ];

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst(str_replace('_', ' ', (string) $this->role));
    }

    public function hasRole(string ...$roles): bool
    {
        return $this->is_active && in_array($this->role, $roles, true);
    }
}
