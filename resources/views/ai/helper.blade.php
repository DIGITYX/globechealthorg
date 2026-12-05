<x-panel-page title="AI helper (drafts)" :back="$actor['type'] === 'admin' ? route('admindashboard') : route('staff-dashboard')" :back-label="$actor['type'] === 'admin' ? 'Admin panel' : 'Staff portal'">
    <div class="pp-card mb-3 small">
        <i class="bi bi-stars me-1"></i>A small AI that runs on <strong>our own server</strong> — free, and nothing you type leaves the server.
        It writes <strong>drafts only</strong>: read and correct everything before you use it. It can make mistakes, so check facts, fees and dates.
        It does not write NIOS material.
        @unless($up)<div class="alert alert-warning py-2 mt-2 mb-0">The AI is not running on the server right now. Please try later.</div>@endunless
    </div>
    <ul class="nav nav-pills mb-3 gap-1" role="tablist">
        @foreach(['mcq' => ['ui-checks', 'MCQ questions'], 'notice' => ['megaphone', 'Notice'], 'reply' => ['reply', 'Reply to a message'], 'simplify' => ['translate', 'Simplify / translate']] as $k => [$icon, $label])
            <li class="nav-item"><button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#ai-{{ $k }}" type="button" role="tab"><i class="bi bi-{{ $icon }} me-1"></i>{{ $label }}</button></li>
        @endforeach
    </ul>
    @php($langs = ['english' => 'English', 'bengali' => 'Bengali', 'hindi' => 'Hindi'])
    <div class="tab-content">
        <div class="tab-pane fade show active" id="ai-mcq" role="tabpanel">
            <div class="pp-card mb-3 ai-tool" data-kind="mcq">
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small mb-0" for="m-course">Course</label><select class="form-select form-select-sm" id="m-course" name="course"><option value="">General</option>@foreach($courses as $c)<option>{{ $c }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small mb-0" for="m-topic">Topic</label><input class="form-control form-control-sm" id="m-topic" name="topic" maxlength="200" placeholder="e.g. Hand hygiene, Vital signs"></div>
                    <div class="col-md-2"><label class="form-label small mb-0" for="m-diff">Level</label><select class="form-select form-select-sm" id="m-diff" name="difficulty"><option value="easy">Easy</option><option value="medium" selected>Medium</option><option value="hard">Hard</option></select></div>
                    <div class="col-md-2"><label class="form-label small mb-0" for="m-count">How many</label><select class="form-select form-select-sm" id="m-count" name="count">@foreach([3, 5, 8] as $n)<option @selected($n === 5)>{{ $n }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small mb-0" for="m-src">Study material to use (optional — paste a page of notes; the questions will come only from it)</label><textarea class="form-control form-control-sm" id="m-src" name="source" rows="3" maxlength="6000"></textarea></div>
                    <div class="col-12"><button type="button" class="btn btn-sm btn-brand ai-go" @disabled(!$up)><i class="bi bi-stars me-1"></i>Write questions</button> <span class="small text-muted ai-status"></span></div>
                </div>
                <div class="ai-mcq-out mt-3"></div>
                @if($canSave)
                    <div class="ai-mcq-save mt-2" hidden><button type="button" class="btn btn-sm btn-success" id="ai-save-q" data-url="{{ route('ai-save-questions') }}"><i class="bi bi-save me-1"></i>Save ticked questions to the question bank (as drafts)</button> <span class="small ai-save-msg"></span></div>
                @else
                    <p class="small text-muted mt-2 mb-0">Copy the questions you like. (Only the admin or the Exam Controller can save them to the question bank.)</p>
                @endif
            </div>
        </div>
        <div class="tab-pane fade" id="ai-notice" role="tabpanel">
            <div class="pp-card mb-3 ai-tool" data-kind="notice">
                <div class="row g-2">
                    <div class="col-md-5"><label class="form-label small mb-0" for="n-aud">For whom</label><input class="form-control form-control-sm" id="n-aud" name="audience" maxlength="150" value="All students" ></div>
                    <div class="col-md-4"><label class="form-label small mb-0" for="n-lang">Language</label><select class="form-select form-select-sm" id="n-lang" name="language">@foreach($langs as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small mb-0" for="n-topic">What is it about</label><input class="form-control form-control-sm" id="n-topic" name="topic" maxlength="500" placeholder="e.g. Practical exams start next week"></div>
                    <div class="col-12"><label class="form-label small mb-0" for="n-pts">Facts it must include (dates, place, what to bring)</label><textarea class="form-control form-control-sm" id="n-pts" name="points" rows="3" maxlength="1500"></textarea></div>
                    <div class="col-12"><button type="button" class="btn btn-sm btn-brand ai-go" @disabled(!$up)><i class="bi bi-stars me-1"></i>Write notice</button> <span class="small text-muted ai-status"></span></div>
                </div>
                @include('ai._text-out')
            </div>
        </div>
        <div class="tab-pane fade" id="ai-reply" role="tabpanel">
            <div class="pp-card mb-3 ai-tool" data-kind="reply">
                <div class="row g-2">
                    <div class="col-12"><label class="form-label small mb-0" for="r-msg">The message you got</label><textarea class="form-control form-control-sm" id="r-msg" name="message" rows="4" maxlength="3000"></textarea></div>
                    <div class="col-md-8"><label class="form-label small mb-0" for="r-pts">What your reply should say (optional)</label><input class="form-control form-control-sm" id="r-pts" name="points" maxlength="1000"></div>
                    <div class="col-md-4"><label class="form-label small mb-0" for="r-lang">Language</label><select class="form-select form-select-sm" id="r-lang" name="language">@foreach($langs as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                    <div class="col-12"><button type="button" class="btn btn-sm btn-brand ai-go" @disabled(!$up)><i class="bi bi-stars me-1"></i>Write reply</button> <span class="small text-muted ai-status"></span></div>
                </div>
                @include('ai._text-out')
            </div>
        </div>
        <div class="tab-pane fade" id="ai-simplify" role="tabpanel">
            <div class="pp-card mb-3 ai-tool" data-kind="simplify">
                <div class="row g-2">
                    <div class="col-12"><label class="form-label small mb-0" for="s-text">Text</label><textarea class="form-control form-control-sm" id="s-text" name="text" rows="5" maxlength="4000"></textarea></div>
                    <div class="col-md-4"><label class="form-label small mb-0" for="s-lang">Write it in</label><select class="form-select form-select-sm" id="s-lang" name="language">@foreach($langs as $k => $v)<option value="{{ $k }}">{{ $v }} (easy words)</option>@endforeach</select></div>
                    <div class="col-12"><button type="button" class="btn btn-sm btn-brand ai-go" @disabled(!$up)><i class="bi bi-stars me-1"></i>Rewrite</button> <span class="small text-muted ai-status"></span></div>
                </div>
                @include('ai._text-out')
            </div>
        </div>
    </div>
    @if($recent->isNotEmpty())
        <div class="pp-card">
            <h2>Your recent drafts</h2>
            @foreach($recent as $r)
                <details class="small border-top py-1"><summary>{{ ['notice' => 'Notice', 'reply' => 'Reply', 'simplify' => 'Rewrite'][$r->kind] }} · {{ \Illuminate\Support\Carbon::parse($r->created_at, 'UTC')->tz('Asia/Kolkata')->format('d M, h:i A') }} · {{ \Illuminate\Support\Str::limit(collect(json_decode($r->input, true))->first(), 60) }}</summary>
                    <div style="white-space:pre-line" class="mt-1">{{ $r->output }}</div></details>
            @endforeach
        </div>
    @endif
    <input type="hidden" id="ai-csrf" value="{{ csrf_token() }}"><input type="hidden" id="ai-run-url" value="{{ route('ai-run') }}">
    <script>
    (function () {
        var token = document.getElementById('ai-csrf').value, runUrl = document.getElementById('ai-run-url').value, lastMcq = null;
        function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }
        function poll(url, tool, done) {
            fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) {
                if (j.status === 'done') return done(j);
                if (j.status === 'failed') { finish(tool, j.error || 'The AI could not answer.'); return; }
                setTimeout(function () { poll(url, tool, done); }, 2000);
            }).catch(function () { finish(tool, 'Network problem.'); });
        }
        function finish(tool, msg) { tool.querySelector('.ai-go').disabled = false; tool.querySelector('.ai-status').textContent = msg || ''; }
        document.querySelectorAll('.ai-tool').forEach(function (tool) {
            tool.querySelector('.ai-go').addEventListener('click', function () {
                var fd = new FormData(); fd.append('kind', tool.dataset.kind);
                tool.querySelectorAll('[name]').forEach(function (el) { fd.append(el.name, el.value); });
                this.disabled = true; tool.querySelector('.ai-status').textContent = 'Writing… this takes up to a minute.';
                fetch(runUrl, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' }, credentials: 'same-origin' })
                    .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
                    .then(function (x) {
                        if (!x.ok) { var m = x.j.message || 'Could not start.'; if (x.j.errors) m = Object.values(x.j.errors)[0][0]; finish(tool, m); return; }
                        poll(x.j.poll, tool, function (j) {
                            finish(tool, 'Done in ' + j.seconds + ' s. Check it before you use it.');
                            if (tool.dataset.kind === 'mcq') showMcq(tool, j.questions || []); else { var o = tool.querySelector('.ai-text'); o.value = j.text || ''; tool.querySelector('.ai-text-wrap').hidden = false; }
                        });
                    }).catch(function () { finish(tool, 'Network problem.'); });
            });
        });
        document.addEventListener('click', function (e) {
            var c = e.target.closest('.ai-copy'); if (!c) return;
            var t = c.closest('.ai-tool').querySelector('.ai-text'); t.select(); navigator.clipboard ? navigator.clipboard.writeText(t.value) : document.execCommand('copy'); c.textContent = 'Copied';
            setTimeout(function () { c.textContent = 'Copy'; }, 1500);
        });
        function showMcq(tool, qs) {
            var out = tool.querySelector('.ai-mcq-out'), save = tool.querySelector('.ai-mcq-save');
            if (!qs.length) { out.innerHTML = '<div class="alert alert-warning py-2 small">The AI did not give usable questions this time. Try again, or give a clearer topic.</div>'; if (save) save.hidden = true; return; }
            lastMcq = { course: tool.querySelector('[name=course]').value, topic: tool.querySelector('[name=topic]').value, difficulty: tool.querySelector('[name=difficulty]').value };
            out.innerHTML = qs.map(function (q, i) {
                return '<div class="border rounded p-2 mb-2 ai-q"><label class="small fw-semibold"><input type="checkbox" class="form-check-input me-1 ai-pick" checked> Question ' + (i + 1) + '</label>'
                    + '<textarea class="form-control form-control-sm mb-1 ai-qt" rows="2">' + esc(q.question) + '</textarea>'
                    + q.options.map(function (o, k) { return '<div class="input-group input-group-sm mb-1"><span class="input-group-text"><input type="radio" class="form-check-input mt-0" name="ans' + i + '" value="' + k + '"' + (k === q.answer ? ' checked' : '') + ' title="Correct answer"></span><input class="form-control ai-opt" value="' + esc(o) + '"></div>'; }).join('')
                    + '<input class="form-control form-control-sm ai-exp" placeholder="Explanation (shown after results)" value="' + esc(q.explanation) + '"><div class="small text-muted">The ticked circle is the correct answer — check it.</div></div>';
            }).join('');
            if (save) { save.hidden = false; save.querySelector('.ai-save-msg').textContent = ''; }
        }
        var sb = document.getElementById('ai-save-q');
        if (sb) sb.addEventListener('click', function () {
            var tool = sb.closest('.ai-tool'), qs = [];
            tool.querySelectorAll('.ai-q').forEach(function (b, i) {
                if (!b.querySelector('.ai-pick').checked) return;
                var a = b.querySelector('input[type=radio]:checked');
                qs.push({ question: b.querySelector('.ai-qt').value, options: Array.prototype.map.call(b.querySelectorAll('.ai-opt'), function (x) { return x.value; }), answer: a ? +a.value : -1, explanation: b.querySelector('.ai-exp').value });
            });
            var msg = tool.querySelector('.ai-save-msg');
            if (!qs.length) { msg.textContent = 'Tick at least one question.'; return; }
            sb.disabled = true;
            fetch(sb.dataset.url, { method: 'POST', body: JSON.stringify(Object.assign({}, lastMcq, { questions: qs })), headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json', Accept: 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json(); }).then(function (j) {
                    sb.disabled = false;
                    msg.innerHTML = j.saved ? esc(j.message) + ' <a href="' + j.bank + '">Open the question bank</a>' : esc(j.message || 'Could not save — check every question has 4 options and a correct answer.');
                }).catch(function () { sb.disabled = false; msg.textContent = 'Network problem.'; });
        });
    })();
    </script>
</x-panel-page>
