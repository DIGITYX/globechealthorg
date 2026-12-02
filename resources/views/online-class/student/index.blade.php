<x-DefaultLayout subheading="Online Class">
    @php
        $tz = \App\Http\Controllers\OnlineClassController::TZ;
        $attended = $attended ?? collect();
        $materials = $materials ?? collect();
    @endphp
    <main id="online-class-portal">
        <section class="ocp-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="ocp-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="ocp-head-img" width="1800" height="360">
                    <div class="ocp-head-title">ONLINE CLASS</div>
                </div>
                <x-student-bar />
                @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif

                @if(!$student)
                    <div class="ocp-card text-center">
                        <h3>Sign in to see your classes</h3>
                        <p>Use your student login. You will come back here after signing in.</p>
                        <a href="{{ route('Studentlogin') }}" class="btn btn-ocp px-4"><i class="bi bi-box-arrow-in-right me-1"></i>Student Login</a>
                    </div>
                @else
                    <p class="mb-3 small text-muted"><i class="bi bi-mortarboard me-1"></i>{{ $student['course'] }}</p>
                    @foreach(['Today' => $today, 'Upcoming' => $upcoming] as $heading => $list)
                        <h2 class="ocp-h2">{{ $heading }}</h2>
                        @forelse($list as $c)
                            @php($start = \Illuminate\Support\Carbon::parse($c->starts_at, 'UTC')->tz($tz))
                            <div class="ocp-card">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <div>
                                        <h3>{{ $c->title }}</h3>
                                        <div class="small text-muted">{{ $c->subject ? $c->subject . ' · ' : '' }}{{ $c->teacher_name ? 'Teacher: ' . $c->teacher_name : '' }}</div>
                                        <div class="mt-1"><i class="bi bi-clock me-1"></i>{{ $start->format('D d M, h:i A') }} · {{ $c->duration_min }} min</div>
                                        @if($c->description)<p class="small mb-0 mt-2" style="white-space:pre-line">{{ $c->description }}</p>@endif
                                    </div>
                                    <div class="text-lg-end">
                                        @if($c->state === 'cancelled')
                                            <span class="badge text-bg-secondary fs-6">Cancelled</span><div class="small text-muted mt-1">{{ $c->cancel_reason }}</div>
                                        @elseif($c->state === 'open')
                                            <a href="{{ route('online-class-join', $c->id) }}" class="btn btn-ocp btn-lg" target="_blank" rel="noopener"><i class="bi bi-camera-video me-1"></i>Join class</a>
                                            <div class="small text-muted mt-1">Opens the class video meeting</div>
                                        @else
                                            <span class="badge text-bg-warning fs-6">Join from {{ $start->copy()->subMinutes(\App\Http\Controllers\StudentClassController::JOIN_EARLY_MIN)->format('h:i A') }}</span>
                                        @endif
                                    </div>
                                </div>
                                @if(isset($materials[$c->id]))
                                    <div class="mt-2 small"><strong>Materials:</strong> @foreach($materials[$c->id] as $m)<a class="me-2" href="{{ $m->file_path ? route('online-class-material', [$c->id, $m->id]) : $m->url }}" target="_blank" rel="noopener"><i class="bi {{ $m->file_path ? 'bi-file-earmark' : 'bi-link-45deg' }}"></i> {{ $m->title }}</a>@endforeach</div>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted">{{ $heading === 'Today' ? 'No class today.' : 'No upcoming class scheduled.' }}</p>
                        @endforelse
                    @endforeach

                    @if($past->isNotEmpty())
                        <h2 class="ocp-h2">Past classes</h2>
                        <div class="table-responsive"><table class="table table-sm">
                            <thead><tr><th>Date</th><th>Class</th><th>Attendance</th><th>Materials</th></tr></thead>
                            <tbody>
                            @foreach($past as $c)
                                @php($a = $attended[$c->id] ?? null)
                                <tr>
                                    <td><small>{{ \Illuminate\Support\Carbon::parse($c->starts_at, 'UTC')->tz($tz)->format('d M, h:i A') }}</small></td>
                                    <td><small>{{ $c->title }}</small></td>
                                    <td><small>{{ $c->status === 'cancelled' ? 'Cancelled' : ($a && $a->status ? ucfirst($a->status) : ($a && $a->first_joined_at ? 'Joined' : '—')) }}</small></td>
                                    <td><small>@foreach($materials[$c->id] ?? [] as $m)<a class="me-2" href="{{ $m->file_path ? route('online-class-material', [$c->id, $m->id]) : $m->url }}" target="_blank" rel="noopener">{{ $m->title }}</a>@endforeach</small></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table></div>
                    @endif
                    <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Join with the button on this page; it opens the class video meeting (Jitsi or Google Meet). Use your real name so the teacher can mark your attendance.</p>
                @endif
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #online-class-portal { background: {{ brand('primary', '#7a0202') }}21; }
        #online-class-portal .ocp-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #online-class-portal .ocp-head { text-align: center; margin-bottom: 18px; }
        #online-class-portal .ocp-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #online-class-portal .ocp-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #online-class-portal .ocp-h2 { font-size: 17px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 18px 0 10px; text-transform: uppercase; letter-spacing: .4px; }
        #online-class-portal .ocp-card { border: 1px solid #f0dfc0; border-radius: 12px; padding: 16px; background: #fffdf6; margin-bottom: 12px; }
        #online-class-portal .ocp-card h3 { font-size: 17px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 2px; }
        #online-class-portal .btn-ocp { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        #online-class-portal .btn-ocp:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        @media screen and (max-width: 767.98px) { #online-class-portal .ocp-wrap { padding: 1rem; } }
    </style>
    @endsection
</x-DefaultLayout>
