<x-panel-page title="Staff Portal">
    <x-slot:actions>
        <a class="btn btn-sm btn-outline-secondary me-1" href="{{ route('panel-security') }}"><i class="bi bi-shield-lock me-1"></i>Security</a>
        <form method="POST" action="{{ route('staff-logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Sign out</button></form>
    </x-slot:actions>
    @if($desk)
        @include('staff._teacher-desk')
    @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="pp-card mb-3">
                <h2 class="mb-1">Welcome, {{ $staff->name }}</h2>
                <p class="mb-2"><span class="badge badge-role">{{ $staff->roleLabel() }}</span>@if($staff->institute_name) <span class="badge text-bg-light">{{ $staff->institute_name }}</span>@endif</p>
                <p class="small text-muted mb-0">{{ $duties }}</p>
            </div>
            <div class="pp-card">
                <h2 class="mb-2">Your tools</h2>
                <p class="small text-muted">These open here as each part of the Online Exam Portal and Online Class goes live.</p>
                <ul class="list-group">
                    @if(in_array($staff->role, ['exam_controller'], true))
                        <a href="{{ route('exam-questions') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-journal-text me-2"></i>Question bank</span><i class="bi bi-arrow-right"></i></a>
                        <a href="{{ route('exam-exams') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-calendar-check me-2"></i>Exams (builder, allotment, publish)</span><i class="bi bi-arrow-right"></i></a>
                    @endif
                    @if(in_array($staff->role, ['exam_controller', 'examiner'], true))
                        <a href="{{ route('exam-eval') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-pencil-square me-2"></i>Written answer evaluation</span><i class="bi bi-arrow-right"></i></a>
                        @php
                            $reevalWaiting = \App\Http\Controllers\ExamReevalController::pendingCount(\App\Support\ExamActor::evaluator());
                        @endphp
                        <a href="{{ route('exam-reeval') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-arrow-repeat me-2"></i>Re-evaluation @if($reevalWaiting)<span class="badge text-bg-danger ms-1">{{ $reevalWaiting }} waiting</span>@endif</span><i class="bi bi-arrow-right"></i></a>
                    @endif
                    @if(in_array($staff->role, ['exam_controller', 'invigilator'], true))
                        <a href="{{ route('invigilate') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-camera-video me-2"></i>Live invigilation</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                    @if(in_array($staff->role, ['hr', 'accounts'], true))
                        <a href="{{ route('erp-employees') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-people me-2"></i>HR &amp; payroll</span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ route('erp-visitors') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-person-badge me-2"></i>Visitor register</span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ route('erp-assets') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-box-seam me-2"></i>Asset register</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                    <a href="{{ route('staff-payslips') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-receipt me-2"></i>My payslips</span><i class="bi bi-chevron-right"></i></a>
                    <a href="{{ route('ai-helper') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-stars me-2"></i>AI helper (drafts)</span><i class="bi bi-chevron-right"></i></a>
                    @if($staff->role === 'counsellor')
                        <a href="{{ route('erp-crm') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-person-rolodex me-2"></i>Admission enquiries (CRM)</span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ route('erp-calls') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-telephone-outbound me-2"></i>Call queue (telecalling)</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                    @if($staff->role === 'accounts')
                        <a href="{{ route('erp-mis') }}" class="list-group-item list-group-item-action"><i class="bi bi-bar-chart-line me-2"></i>MIS dashboard (all figures)</a>
                        <a href="{{ route('erp-fees') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-cash-coin me-2"></i>Fees &amp; Accounts (ERP)</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                    @if(in_array($staff->role, ['academic_admin', 'teacher'], true))
                        <li class="list-group-item d-flex justify-content-between"><span><i class="bi bi-camera-video me-2"></i>Online classes</span><a href="{{ route('class-manage') }}" class="stretched-link small">Open</a></li>
                        <a href="{{ route('lms-manage') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-collection-play me-2"></i>Learning courses (LMS)</span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ route('attendance') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-calendar-check me-2"></i>Student attendance</span><i class="bi bi-chevron-right"></i></a>
                        <a href="{{ route('performance') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-graph-up-arrow me-2"></i>Student performance</span><i class="bi bi-chevron-right"></i></a>
                        @php $openDoubts = \App\Http\Controllers\DoubtController::openCount(); @endphp
                        <a href="{{ route('doubt-desk') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-question-circle me-2"></i>Student doubts @if($openDoubts)<span class="badge text-bg-danger ms-1">{{ $openDoubts }} waiting</span>@endif</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                    @if(in_array($staff->role, \App\Support\Helpdesk::staffRoles(), true))
                        @php $openTickets = \App\Http\Controllers\SupportController::openCount(); @endphp
                        <a href="{{ route('support-desk') }}" class="list-group-item list-group-item-action d-flex justify-content-between"><span><i class="bi bi-life-preserver me-2"></i>Help desk (student &amp; centre requests) @if($openTickets)<span class="badge text-bg-danger ms-1">{{ $openTickets }} waiting</span>@endif</span><i class="bi bi-chevron-right"></i></a>
                    @endif
                </ul>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="pp-card">
                <h2 class="mb-3">Change password</h2>
                <form method="POST" action="{{ route('staff-password') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small fw-semibold" for="cp">Current password</label><input type="password" class="form-control" id="cp" name="current_password" required autocomplete="current-password"></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="np">New password</label><input type="password" class="form-control" id="np" name="password" required minlength="10" autocomplete="new-password"></div>
                    <div class="mb-3"><label class="form-label small fw-semibold" for="np2">Repeat new password</label><input type="password" class="form-control" id="np2" name="password_confirmation" required autocomplete="new-password"></div>
                    <button class="btn btn-brand w-100" type="submit">Save password</button>
                </form>
            </div>
        </div>
    </div>
</x-panel-page>
