<x-panel-page :title="$class->title" :back="route('class-manage')" back-label="All classes">
    @php
        $start = \Illuminate\Support\Carbon::parse($class->starts_at, 'UTC');
        $started = $start->isPast();
        $joined = $att->filter(fn ($a) => $a->first_joined_at)->count();
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <div>
                <div><strong>{{ $start->tz($tz)->format('l d M Y, h:i A') }}</strong> (IST) · {{ $class->duration_min }} min @if($class->subject) · {{ $class->subject }}@endif</div>
                <div class="small text-muted">{{ $class->course_name }} · {{ $class->session ?: 'any session' }} · {{ $class->batch_month ?: 'any batch' }} · {{ $class->institute_name ?: 'all centres' }} · Teacher: {{ $teacher ?: 'not assigned' }}</div>
                @if($class->description)<p class="small mb-0 mt-2" style="white-space:pre-line">{{ $class->description }}</p>@endif
            </div>
            <div class="d-flex gap-2 align-items-start">
                <span class="badge {{ $class->status === 'cancelled' ? 'text-bg-secondary' : 'text-bg-success' }} fs-6">{{ ucfirst($class->status) }}</span>
                @if($actor['manager'] && $class->status !== 'cancelled')
                    <a href="{{ route('class-edit', $class->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="POST" action="{{ route('class-cancel', $class->id) }}" class="d-flex gap-1" onsubmit="return confirm('Cancel this class?');">@csrf<input class="form-control form-control-sm" name="reason" placeholder="Reason" required minlength="3" aria-label="Reason to cancel" style="max-width:140px"><button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button></form>
                @endif
            </div>
        </div>
        @if($class->status === 'cancelled')<div class="alert alert-secondary small mt-2 mb-0">Cancelled: {{ $class->cancel_reason }}</div>@endif
        @if($mailStats = \App\Support\ClassMailer::stats($class->id))
            <div class="small text-muted mt-2"><i class="bi bi-envelope me-1"></i>Emails to students:
                @foreach(\App\Support\ClassMailer::KIND_LABELS as $k => $label)
                    @continue(!isset($mailStats[$k]))
                    <span class="me-2">{{ $label }}: {{ $mailStats[$k]['sent'] ?? 0 }} sent{{ ($mailStats[$k]['queued'] ?? 0) ? ', ' . $mailStats[$k]['queued'] . ' waiting' : '' }}{{ ($mailStats[$k]['failed'] ?? 0) ? ', ' . $mailStats[$k]['failed'] . ' failed' : '' }}{{ ($mailStats[$k]['no_email'] ?? 0) ? ', ' . $mailStats[$k]['no_email'] . ' without email' : '' }}.</span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="pp-card mb-3">
                @php
                    $own = \App\Support\OwnJitsi::isOwn($class->meet_url);
                @endphp
                <h2>Class link <span class="badge {{ $class->link_source === 'jitsi' ? 'text-bg-success' : 'text-bg-light border' }} align-middle" style="font-size:11px">{{ $own ? 'OUR VIDEO SERVER (FREE)' : ($class->link_source === 'jitsi' ? 'JITSI (AUTO, FREE)' : 'GOOGLE MEET') }}</span></h2>
                @if($own)
                    <p class="mb-2"><a class="btn btn-success" href="{{ route('class-start', $class->id) }}" target="_blank" rel="noopener"><i class="bi bi-camera-video-fill me-1"></i>Start the class (as teacher)</a></p>
                @elseif($class->meet_url)<p class="small mb-2"><a href="{{ $class->meet_url }}" target="_blank" rel="noopener">{{ $class->meet_url }}</a> (teacher / host)</p>@endif
                <form method="POST" action="{{ route('class-link', $class->id) }}" class="d-flex gap-2">
                    @csrf
                    <label class="visually-hidden" for="meet">Class link</label>
                    <input type="url" class="form-control form-control-sm" id="meet" name="meet_url" value="{{ $class->meet_url }}" placeholder="https://meet.google.com/abc-defg-hij" required>
                    <button class="btn btn-sm btn-brand" type="submit">Save</button>
                </form>
                <form method="POST" action="{{ route('class-link', $class->id) }}" class="mt-2">@csrf<input type="hidden" name="use" value="jitsi"><button class="btn btn-sm btn-outline-success" type="submit"><i class="bi bi-camera-video me-1"></i>{{ $class->link_source === 'jitsi' ? 'Make a new room' : (\App\Support\OwnJitsi::enabled() ? 'Use our own video server instead' : 'Use a free Jitsi room instead') }}</button></form>
                @if($own)
                    <div class="small mt-2 p-2 rounded" style="background:#f3faf4"><strong>Teacher:</strong> press <em>Start the class</em> a few minutes early — no outside account needed. You are the moderator (mute, remove, share screen); students join as participants with the button on their Online Class page. Only people sent from this website can enter the room.</div>
                @elseif($class->link_source === 'jitsi')
                    <div class="small mt-2 p-2 rounded" style="background:#f3faf4"><strong>Teacher, to start the class:</strong> open the link above a few minutes early, press <em>"I am the host"</em> and sign in once with a Google or GitHub account. Students wait until you start, then join with the button on their Online Class page (their name is filled in).</div>
                @endif
                <p class="small text-muted mt-2 mb-0">Students join through the portal button only (from 15 minutes before the start), which records who joined.</p>
            </div>
            <div class="pp-card">
                <h2>Class materials</h2>
                @if($materials->isNotEmpty())
                    <ul class="list-group mb-2">
                        @foreach($materials as $m)
                            <li class="list-group-item d-flex justify-content-between align-items-center small">
                                @if($m->file_path)<a href="{{ route('class-material', [$class->id, $m->id]) }}" target="_blank" rel="noopener"><i class="bi bi-file-earmark me-1"></i>{{ $m->title }}</a>@else<a href="{{ $m->url }}" target="_blank" rel="noopener"><i class="bi bi-link-45deg me-1"></i>{{ $m->title }}</a>@endif
                                <form method="POST" action="{{ route('class-material-delete', [$class->id, $m->id]) }}" onsubmit="return confirm('Remove this material?');">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove"><i class="bi bi-x-lg"></i></button></form>
                            </li>
                        @endforeach
                    </ul>
                @endif
                <form method="POST" action="{{ route('class-material-add', $class->id) }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-12"><label class="form-label small" for="mt">Title</label><input class="form-control form-control-sm" id="mt" name="title" required maxlength="200" placeholder="e.g. Notes — vital signs"></div>
                    <div class="col-12"><label class="form-label small" for="mf">File (PDF, PPT, DOC, image — max 10 MB)</label><input type="file" class="form-control form-control-sm" id="mf" name="file" accept=".pdf,.ppt,.pptx,.doc,.docx,.jpg,.jpeg,.png"></div>
                    <div class="col-12"><label class="form-label small" for="mu">or a link</label><input type="url" class="form-control form-control-sm" id="mu" name="url" placeholder="https://"></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Add material</button></div>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="pp-card">
                <div class="d-flex justify-content-between flex-wrap gap-2"><h2 class="mb-1">Students &amp; attendance</h2><span class="small text-muted">{{ count($roster) }} student(s) · {{ $joined }} joined via portal</span></div>
                @if(!$started)<p class="small text-muted">Attendance can be marked once the class starts. "Joined" fills in automatically when a student uses the Join button.</p>@endif
                @if(empty($roster))
                    <p class="text-muted mb-0">No enrolled student matches this class's course and group.</p>
                @else
                <form method="POST" action="{{ route('class-attendance', $class->id) }}">
                    @csrf
                    <div class="table-responsive" style="max-height:520px">
                        <table class="table table-sm">
                            <thead><tr><th>Student</th><th>Joined (IST)</th><th>Mark</th><th>Note</th></tr></thead>
                            <tbody>
                            @foreach($roster as $s)
                                @php
                                    $key = $s['source'] . '|' . $s['enrollment_no'];
                                    $a = $att[$key] ?? null;
                                @endphp
                                <tr>
                                    <td><small><strong>{{ $s['name'] }}</strong><br>{{ $s['enrollment_no'] }}</small></td>
                                    <td><small>{{ $a && $a->first_joined_at ? \Illuminate\Support\Carbon::parse($a->first_joined_at, 'UTC')->tz($tz)->format('h:i A') . ($a->join_count > 1 ? ' (' . $a->join_count . '×)' : '') : '—' }}</small></td>
                                    <td>
                                        <select class="form-select form-select-sm" name="marks[{{ $key }}]" aria-label="Attendance for {{ $s['name'] }}" {{ $started ? '' : 'disabled' }}>
                                            <option value="">—</option>
                                            <option value="present" {{ ($a->status ?? '') === 'present' ? 'selected' : '' }}>Present</option>
                                            <option value="absent" {{ ($a->status ?? '') === 'absent' ? 'selected' : '' }}>Absent</option>
                                        </select>
                                    </td>
                                    <td><input class="form-control form-control-sm" name="note[{{ $key }}]" value="{{ $a->note ?? '' }}" maxlength="255" aria-label="Note for {{ $s['name'] }}" {{ $started ? '' : 'disabled' }}></td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($started)<button class="btn btn-brand btn-sm mt-2" type="submit">Save attendance</button>@endif
                </form>
                @endif
            </div>
        </div>
    </div>
</x-panel-page>
