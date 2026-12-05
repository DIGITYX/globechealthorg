{{-- Signed-in student strip for the student pages outside the portal (Online Exam, Online Class): who is signed in, quick links and Logout. --}}
@if(session('student_login') && request()->header('X-Embed') !== '1')
<div class="stu-bar d-flex flex-wrap align-items-center gap-2 mb-3" role="region" aria-label="Signed-in student">
    <div class="stu-bar-who me-auto">
        <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
        <strong>{{ session('student_name') ?: 'Student' }}</strong>
        <span class="text-muted">({{ session('student_enrollment') }})</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('student-portal') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('student-portal') ? 'active' : '' }}"><i class="bi bi-grid me-1" aria-hidden="true"></i>Student Portal</a>
        <a href="{{ route('online-exam') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('online-exam*') ? 'active' : '' }}"><i class="bi bi-laptop me-1" aria-hidden="true"></i>Online Exam</a>
        <a href="{{ route('learn') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('learn*') ? 'active' : '' }}"><i class="bi bi-collection-play me-1" aria-hidden="true"></i>My Learning</a>
        <a href="{{ route('my-fees') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('my-fees*') ? 'active' : '' }}"><i class="bi bi-wallet2 me-1" aria-hidden="true"></i>My Fees</a>
        <a href="{{ route('online-class') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('online-class*') ? 'active' : '' }}"><i class="bi bi-camera-video me-1" aria-hidden="true"></i>Online Class</a>
        <a href="{{ route('my-attendance') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('my-attendance') ? 'active' : '' }}"><i class="bi bi-calendar-check me-1" aria-hidden="true"></i>Attendance</a>
        <a href="{{ route('my-progress') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('my-progress') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow me-1" aria-hidden="true"></i>My Progress</a>
        <a href="{{ route('doubts') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('doubt*') ? 'active' : '' }}"><i class="bi bi-question-circle me-1" aria-hidden="true"></i>Ask a Doubt</a>
        <a href="{{ route('support') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('support', 'support-show') ? 'active' : '' }}"><i class="bi bi-life-preserver me-1" aria-hidden="true"></i>Help &amp; Support</a>
        <a href="{{ route('refer') }}" class="btn btn-sm stu-bar-btn {{ request()->routeIs('refer') ? 'active' : '' }}"><i class="bi bi-gift me-1" aria-hidden="true"></i>Refer a Friend</a>
        <x-notification-bell />
        <form method="POST" action="{{ route('student-logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Logout</button>
        </form>
    </div>
</div>
<style>
    .stu-bar { background: #fff7e6; border: 1px solid #f0dfc0; border-radius: 10px; padding: 8px 12px; font-size: 14px; }
    .stu-bar .stu-bar-btn { border: 1px solid {{ brand('primary', '#7a0202') }}; color: {{ brand('primary', '#7a0202') }}; background: #fff; }
    .stu-bar .stu-bar-btn:hover, .stu-bar .stu-bar-btn.active { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; }
    @media (max-width: 575.98px) { .stu-bar .stu-bar-who { width: 100%; } .stu-bar .btn { flex: 1 1 auto; } }
</style>
@endif
