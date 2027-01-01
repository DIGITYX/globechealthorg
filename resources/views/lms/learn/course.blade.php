<x-DefaultLayout :subheading="$course['title'] . ' — My Learning'">
    @php
        $icons = ['video' => 'bi-play-circle', 'pdf' => 'bi-file-earmark-pdf', 'text' => 'bi-file-text', 'link' => 'bi-link-45deg', 'quiz' => 'bi-patch-question', 'assignment' => 'bi-journal-arrow-up'];
        $tz = 'Asia/Kolkata';
        $res = $quiz['result'] ?? null;
        $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        $pct = $total ? (int) floor(100 * $completed / $total) : 0;
        $isDone = isset($done[$current->id]);
    @endphp
    <main id="lms-player">
        <div class="lp-wrap">
            <x-student-bar />
            <div class="lp-top">
                <a href="{{ route('learn') }}" class="lp-back"><i class="bi bi-arrow-left me-1"></i>My Learning</a>
                <h1 class="lp-course">{{ $course['title'] }}</h1>
                <div class="lp-prog"><div class="lp-bar" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Course progress"><span style="width: {{ $pct }}%"></span></div><span class="small"><strong>{{ $pct }}%</strong> · {{ $completed }}/{{ $total }}</span></div>
            </div>
            @if(session('success'))<div class="alert alert-success py-2" role="status">{{ session('success') }}</div>@endif
            @if($total && $completed >= $total)
                <div class="lp-cert"><i class="bi bi-award-fill" aria-hidden="true"></i><div class="flex-grow-1"><strong>Course completed!</strong> Your certificate of completion is ready.</div><a href="{{ route('learn-certificate', $course['id']) }}" class="btn btn-lp">Get certificate</a></div>
            @endif

            <div class="lp-grid">
                <article class="lp-main">
                    <div class="lp-lesson-head">
                        <span class="lp-type"><i class="bi {{ $icons[$current->type] ?? 'bi-file' }} me-1"></i>{{ \App\Http\Controllers\LmsManageController::TYPES[$current->type] ?? '' }}@if($current->duration_min) · {{ $current->duration_min }} min @endif</span>
                        <h2 class="lp-title">{{ $current->title }}</h2>
                    </div>
                    <div class="lp-content">
                        @if($current->type === 'video' && $current->youtube_id)
                            <div class="lp-video"><iframe src="https://www.youtube-nocookie.com/embed/{{ $current->youtube_id }}?rel=0&modestbranding=1&playsinline=1" title="{{ $current->title }}" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" loading="lazy"></iframe></div>
                        @elseif($current->type === 'pdf')
                            <div class="lp-pdf"><iframe src="{{ route('learn-pdf', [$course['id'], $current->id]) }}#view=FitH" title="{{ $current->title }}"></iframe></div>
                            <p class="small mt-2 mb-0"><a href="{{ route('learn-pdf', [$course['id'], $current->id]) }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-1"></i>Open the PDF in a new tab</a></p>
                        @elseif($current->type === 'link')
                            <div class="lp-link"><i class="bi bi-globe2"></i><div><p class="mb-2">This lesson is on another website.</p><a href="{{ $current->url }}" target="_blank" rel="noopener nofollow" class="btn btn-lp">Open the link <i class="bi bi-box-arrow-up-right ms-1"></i></a></div></div>
                        @elseif($current->type === 'assignment')
                            @php($due = $current->due_at ? \Illuminate\Support\Carbon::parse($current->due_at, 'UTC')->tz($tz) : null)
                            <div class="lp-assign">
                                <div class="lp-assign-meta">
                                    <span><i class="bi bi-award me-1"></i>Full marks {{ $current->max_marks ?? 10 }}</span>
                                    @if($due)<span class="{{ $due->isPast() ? 'text-danger' : '' }}"><i class="bi bi-calendar-event me-1"></i>Due {{ $due->format('d M Y, h:i A') }}{{ $due->isPast() ? ' (passed)' : '' }}</span>@endif
                                </div>
                                <div class="lp-text">@foreach(preg_split("/\R{2,}/", trim((string) $current->body)) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
                                @if($submission)
                                    <div class="lp-sub lp-sub-{{ $submission->status }}" role="status">
                                        @if($submission->status === 'graded')
                                            <strong><i class="bi bi-check2-circle me-1"></i>Marked: {{ rtrim(rtrim(number_format((float) $submission->marks, 2), '0'), '.') }} / {{ $current->max_marks ?? 10 }}</strong>
                                        @elseif($submission->status === 'returned')
                                            <strong><i class="bi bi-arrow-counterclockwise me-1"></i>Returned for rework — please submit again.</strong>
                                        @else
                                            <strong><i class="bi bi-hourglass-split me-1"></i>Submitted — waiting for your teacher to mark it.</strong>
                                        @endif
                                        <div class="small mt-1">Sent {{ \Illuminate\Support\Carbon::parse($submission->submitted_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }}@if($submission->is_late) · <span class="text-danger">late</span>@endif @if($submission->file_path) · <a href="{{ route('learn-my-file', [$course['id'], $current->id]) }}">{{ $submission->file_name ?: 'your file' }}</a>@endif</div>
                                        @if($submission->feedback)<div class="lp-feedback"><strong>Teacher's feedback:</strong> {{ $submission->feedback }}</div>@endif
                                    </div>
                                @endif
                                @if(!$submission || $submission->status !== 'graded')
                                <form method="POST" action="{{ route('learn-submit', [$course['id'], $current->id]) }}" enctype="multipart/form-data" class="mt-3">
                                    @csrf
                                    @if($errors->any())<div class="alert alert-danger py-2">{{ $errors->first() }}</div>@endif
                                    <label class="form-label fw-semibold" for="lp-ans">Your answer</label>
                                    <textarea class="form-control" id="lp-ans" name="answer" rows="6" maxlength="20000">{{ old('answer', $submission->answer ?? '') }}</textarea>
                                    <label class="form-label fw-semibold mt-3" for="lp-file">Attach a file (PDF, Word or photo, max 10 MB){{ $submission && $submission->file_path ? ' — leave empty to keep your file' : '' }}</label>
                                    <input type="file" class="form-control" id="lp-file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <button class="btn btn-lp mt-3" type="submit"><i class="bi bi-upload me-1"></i>{{ $submission ? 'Submit again' : 'Submit assignment' }}</button>
                                </form>
                                @endif
                            </div>
                        @elseif($current->type === 'quiz' && $quiz)
                            <div class="lp-quiz">
                                <p class="small text-muted">{{ count($quiz['questions']) }} question(s) · pass mark {{ $current->quiz_pass_pct ?? 60 }}%@if($quiz['tries']) · your best {{ $quiz['best'] }}% in {{ $quiz['tries'] }} attempt(s)@endif. You can try as many times as you like.</p>
                                @if($res)
                                    <div class="lp-score {{ $res['passed'] ? 'ok' : 'no' }}" role="status"><strong>{{ $res['score'] }}/{{ $res['total'] }} ({{ $res['pct'] }}%)</strong> — {{ $res['passed'] ? 'Passed! This lesson is complete.' : 'Not passed yet. Read the explanations and try again.' }}</div>
                                @endif
                                <form method="POST" action="{{ route('learn-quiz', [$course['id'], $current->id]) }}">
                                    @csrf
                                    @foreach($quiz['questions'] as $qi => $q)
                                        @php($r = $res['review'][$q['id']] ?? null)
                                        <fieldset class="lp-q {{ $r ? ($r['ok'] ? 'ok' : 'no') : '' }}">
                                            <legend><span>{{ $qi + 1 }}.</span> {{ $q['question'] }} @if($q['multi'])<small class="text-muted">(choose all that apply)</small>@endif</legend>
                                            @foreach($q['options'] as $oi => $o)
                                                @php($picked = $r ? in_array($oi, $r['mine'], true) : false)
                                                @php($right = $r ? in_array($oi, $r['correct'], true) : false)
                                                <label class="lp-opt {{ $r && $right ? 'right' : '' }} {{ $r && $picked && !$right ? 'wrong' : '' }}">
                                                    <input type="{{ $q['multi'] ? 'checkbox' : 'radio' }}" name="a[{{ $q['id'] }}][]" value="{{ $oi }}" {{ $picked ? 'checked' : '' }} {{ $q['multi'] ? '' : 'required' }}>
                                                    <span><strong>{{ $letters[$oi] ?? '' }}.</strong> {{ $o }}</span>
                                                </label>
                                            @endforeach
                                            @if($r && $r['explanation'])<p class="lp-expl"><i class="bi bi-lightbulb me-1"></i>{{ $r['explanation'] }}</p>@endif
                                        </fieldset>
                                    @endforeach
                                    <button class="btn btn-lp mt-2" type="submit"><i class="bi bi-send-check me-1"></i>{{ $res ? 'Try again' : 'Submit answers' }}</button>
                                </form>
                            </div>
                        @elseif($current->material_id)
                            <x-lms-material-style />
                            @if($translations)
                                {{-- Read this unit in your own language. Only versions the
                                     council has read and published appear here. --}}
                                <nav class="lp-langs" aria-label="Language">
                                    <a href="{{ route('learn-lesson', [$course['id'], $current->id]) }}" @if(!$lang) aria-current="page" @endif>English</a>
                                    @foreach($translations as $code => $row)
                                        <a href="{{ route('learn-lesson', [$course['id'], $current->id]) }}?lang={{ $code }}" @if($lang === $code) aria-current="page" @endif>{{ \App\Support\LmsTranslate::LANGS[$code] }}</a>
                                    @endforeach
                                </nav>
                            @endif
                            @if($translation)
                                <div class="lp-text lp-material" lang="{{ $lang }}">
                                    <p class="lp-trans-note"><i class="bi bi-translate me-1" aria-hidden="true"></i>Translated for the council and read by a person before it was published. Your exam is set from the English version — open the English tab to check a term.</p>
                                    {!! \App\Support\LmsMaterials::html($translation->body) !!}
                                </div>
                            @else
                            <x-lms-lecture :lesson="$current" :course-id="$course['id']" route="learn" />
                            <div class="lp-text lp-material">{!! \App\Support\LmsMaterials::html($current->body) !!}</div>
                            @endif
                        @else
                            <div class="lp-text">@foreach(preg_split("/\R{2,}/", trim((string) $current->body)) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
                        @endif
                    </div>
                    <div class="lp-actions">
                        @if($prev)<a href="{{ route('learn-lesson', [$course['id'], $prev->id]) }}" class="btn btn-outline-secondary"><i class="bi bi-chevron-left"></i> Previous</a>@else<span></span>@endif
                        <div class="d-flex gap-2 flex-wrap justify-content-end">
                            @if(in_array($current->type, ['quiz', 'assignment'], true))
                                @if($isDone)<span class="btn btn-outline-success disabled"><i class="bi bi-check2-circle me-1"></i>{{ $current->type === 'quiz' ? 'Quiz passed' : 'Submitted' }}</span>@endif
                                @if($next)<a href="{{ route('learn-lesson', [$course['id'], $next->id]) }}" class="btn {{ $isDone ? 'btn-lp' : 'btn-outline-secondary' }}">Next lesson <i class="bi bi-chevron-right"></i></a>@endif
                            @elseif($isDone)
                                <form method="POST" action="{{ route('learn-complete', [$course['id'], $current->id]) }}">@csrf<input type="hidden" name="undo" value="1"><button class="btn btn-outline-success" type="submit"><i class="bi bi-check2-circle me-1"></i>Completed — undo</button></form>
                                @if($next)<a href="{{ route('learn-lesson', [$course['id'], $next->id]) }}" class="btn btn-lp">Next lesson <i class="bi bi-chevron-right"></i></a>@endif
                            @else
                                <form method="POST" action="{{ route('learn-complete', [$course['id'], $current->id]) }}">@csrf
                                    @if($next)<input type="hidden" name="next" value="{{ $next->id }}">@endif
                                    <button class="btn btn-lp" type="submit"><i class="bi bi-check2 me-1"></i>{{ $next ? 'Mark complete & next' : 'Mark complete' }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>

                <aside class="lp-side" aria-label="Course contents">
                    <h2 class="lp-side-h">Course contents</h2>
                    @foreach($modules as $m)
                        @php($ls = $byModule[$m->id] ?? collect())
                        @continue($ls->isEmpty())
                        @php($mDone = $ls->filter(fn ($l) => isset($done[$l->id]))->count())
                        <details class="lp-mod" {{ $ls->contains('id', $current->id) ? 'open' : '' }}>
                            <summary><span>{{ $m->title }}</span><small>{{ $mDone }}/{{ $ls->count() }}</small></summary>
                            <ol>
                                @foreach($ls as $l)
                                    <li class="{{ $l->id === $current->id ? 'on' : '' }}">
                                        <a href="{{ route('learn-lesson', [$course['id'], $l->id]) }}" @if($l->id === $current->id) aria-current="page" @endif>
                                            <i class="bi {{ isset($done[$l->id]) ? 'bi-check-circle-fill text-success' : ($icons[$l->type] ?? 'bi-circle') }}" aria-hidden="true"></i>
                                            <span>{{ $l->title }}</span>
                                            @if(isset($done[$l->id]))<span class="visually-hidden">(completed)</span>@endif
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        </details>
                    @endforeach
                </aside>
            </div>
        </div>
    </main>
    @section('extracss')
    <style>
        #lms-player { background: {{ brand('soft', '#F9EFC8') }}; }
        #lms-player .lp-wrap { max-width: 1320px; margin: 0 auto; padding: 1.6rem 16px 2.5rem; }
        #lms-player .lp-top { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 18px; margin-bottom: 14px; }
        #lms-player .lp-back { color: {{ brand('primary', '#7a0202') }}; font-weight: 600; text-decoration: none; font-size: 14px; }
        #lms-player .lp-course { flex: 1 1 260px; margin: 0; font: 800 clamp(18px, 2.4vw, 26px)/1.2 Montserrat, sans-serif; color: {{ brand('primary', '#7a0202') }}; }
        #lms-player .lp-prog { display: flex; align-items: center; gap: 8px; }
        #lms-player .lp-bar, #lms-player .lp-bar span { height: 8px; border-radius: 8px; }
        #lms-player .lp-bar { width: 160px; background: #eadcb3; overflow: hidden; }
        #lms-player .lp-bar span { display: block; background: linear-gradient(90deg, #1B6F1B, #3fa34d); }
        #lms-player .lp-grid { display: grid; grid-template-columns: minmax(0, 1fr) 330px; gap: 18px; align-items: start; }
        #lms-player .lp-main, #lms-player .lp-side { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .08); }
        #lms-player .lp-main { padding: 18px; }
        #lms-player .lp-type { font: 700 12px Montserrat, sans-serif; color: {{ brand('primary', '#7a0202') }}; background: {{ brand('soft', '#F9EFC8') }}; padding: 4px 10px; border-radius: 20px; }
        #lms-player .lp-title { font: 800 clamp(17px, 2vw, 22px)/1.3 Montserrat, sans-serif; color: #2b1a1a; margin: 10px 0 14px; }
        #lms-player .lp-video, #lms-player .lp-pdf { position: relative; border-radius: 12px; overflow: hidden; background: #000; }
        #lms-player .lp-video { aspect-ratio: 16 / 9; }
        #lms-player .lp-pdf { height: min(78vh, 900px); background: #f4f4f4; }
        #lms-player .lp-video iframe, #lms-player .lp-pdf iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
        #lms-player .lp-text { font-size: 16px; line-height: 1.75; color: #2b1a1a; max-width: 75ch; }
        #lms-player .lp-langs { display: flex; flex-wrap: wrap; gap: 6px; margin: 0 0 14px; }
        #lms-player .lp-langs a { font-size: 13px; font-weight: 700; padding: 5px 14px; border-radius: 999px; text-decoration: none;
            border: 1px solid rgba({{ brand_rgb('primary', '122,2,2') }},.25); color: {{ brand('primary', '#7A0202') }}; }
        #lms-player .lp-langs a:hover, #lms-player .lp-langs a:focus-visible { background: rgba({{ brand_rgb('primary', '122,2,2') }},.07); }
        #lms-player .lp-langs a[aria-current="page"] { background: {{ brand('primary', '#7A0202') }}; color: #fff; border-color: transparent; }
        #lms-player .lp-trans-note { font-size: 13px; color: #6b5b5b; background: {{ brand('soft', '#F9EFC8') }}; border-radius: 8px; padding: 8px 12px; margin-bottom: 14px; }
        #lms-player .lp-link { display: flex; gap: 14px; align-items: center; padding: 18px; border: 1px dashed #d9c48f; border-radius: 12px; background: #fffdf6; }
        #lms-player .lp-link > i { font-size: 34px; color: {{ brand('primary', '#7a0202') }}; }
        #lms-player .lp-actions { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-top: 18px; padding-top: 14px; border-top: 1px solid #f0e3c4; }
        #lms-player .btn-lp { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        #lms-player .btn-lp:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        #lms-player .lp-side { padding: 14px; position: sticky; top: calc(var(--site-header-h, 0px) + 12px); max-height: calc(100vh - var(--site-header-h, 0px) - 24px); overflow: auto; }
        #lms-player .lp-side-h { font: 800 15px Montserrat, sans-serif; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 8px; }
        #lms-player .lp-mod { border-top: 1px solid #f0e3c4; padding: 6px 0; }
        #lms-player .lp-mod summary { display: flex; justify-content: space-between; gap: 8px; cursor: pointer; font: 700 13.5px Montserrat, sans-serif; color: #2b1a1a; padding: 6px 2px; list-style: none; }
        #lms-player .lp-mod summary::-webkit-details-marker { display: none; }
        #lms-player .lp-mod small { color: #7b6a5a; font-weight: 600; white-space: nowrap; }
        #lms-player .lp-mod ol { list-style: none; margin: 0; padding: 0 0 4px; }
        #lms-player .lp-mod li a { display: flex; gap: 8px; align-items: flex-start; padding: 7px 8px; border-radius: 8px; color: #4a3a2a; text-decoration: none; font-size: 13.5px; line-height: 1.35; }
        #lms-player .lp-mod li a:hover { background: #fbf4df; }
        #lms-player .lp-mod li.on a { background: {{ brand('primary', '#7a0202') }}; color: #fff; }
        #lms-player .lp-mod li.on a i { color: {{ brand('accent', '#FBD13A') }} !important; }
        #lms-player .lp-cert { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; background: linear-gradient(135deg, #fff7d6, #ffe9a8); border: 1px solid #f0cf6a; border-radius: 12px; padding: 12px 16px; margin-bottom: 14px; }
        #lms-player .lp-cert > i { font-size: 30px; color: #b8860b; }
        #lms-player .lp-score { border-radius: 10px; padding: 10px 14px; margin-bottom: 12px; font-size: 15px; }
        #lms-player .lp-score.ok { background: #e6f4e8; color: #1B6F1B; } #lms-player .lp-score.no { background: #fdecec; color: #8a1010; }
        #lms-player .lp-q { border: 1px solid #f0e3c4; border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; }
        #lms-player .lp-q.ok { border-color: #8fc79a; } #lms-player .lp-q.no { border-color: #e7a3a3; }
        #lms-player .lp-q legend { float: none; width: auto; font: 700 15px/1.45 Montserrat, sans-serif; color: #2b1a1a; margin-bottom: 8px; }
        #lms-player .lp-q legend span { color: {{ brand('primary', '#7a0202') }}; }
        #lms-player .lp-opt { display: flex; gap: 10px; align-items: flex-start; border: 1.5px solid #e6d8c0; border-radius: 10px; padding: 9px 12px; margin-bottom: 8px; cursor: pointer; background: #fffdf8; }
        #lms-player .lp-opt input { margin-top: 4px; accent-color: {{ brand('primary', '#7a0202') }}; }
        #lms-player .lp-opt.right { border-color: #1B6F1B; background: #eef8ef; } #lms-player .lp-opt.wrong { border-color: #b00020; background: #fdf0f0; }
        #lms-player .lp-assign-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; font-size: 13.5px; font-weight: 600; color: #5b4a3a; margin-bottom: 10px; }
        #lms-player .lp-sub { border-radius: 12px; padding: 12px 14px; margin-top: 14px; }
        #lms-player .lp-sub-submitted { background: #fff7e0; } #lms-player .lp-sub-graded { background: #e6f4e8; color: #1B6F1B; } #lms-player .lp-sub-returned { background: #fdecec; color: #8a1010; }
        #lms-player .lp-feedback { margin-top: 8px; font-size: 14px; color: #2b1a1a; background: rgba(255,255,255,.7); border-radius: 8px; padding: 8px 10px; white-space: pre-line; }
        #lms-player .lp-expl { font-size: 13.5px; background: #fbf4df; border-radius: 8px; padding: 8px 10px; margin: 4px 0 0; }
        @media (max-width: 991.98px) {
            #lms-player .lp-grid { grid-template-columns: 1fr; }
            #lms-player .lp-side { position: static; max-height: none; }
            #lms-player .lp-pdf { height: 70vh; }
        }
        @media (max-width: 575.98px) { #lms-player .lp-main { padding: 12px; } #lms-player .lp-actions .btn { width: 100%; } #lms-player .lp-actions form { width: 100%; } }
    </style>
    @endsection
</x-DefaultLayout>
