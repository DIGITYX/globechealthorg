<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $exam->title }} | Online Exam</title>
    <link rel="icon" href="{{ brand_asset('assets/images/logo-icon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: Montserrat, sans-serif; background: {{ brand('soft', '#F9EFC8') }}; color: #2b1a1a; }
        .ex-top { position: sticky; top: 0; z-index: 10; background: {{ brand('primary', '#7A0202') }}; color: #fff; }
        .ex-top .title { font-weight: 700; font-size: 15px; }
        .ex-timer { background: {{ brand('accent', '#FBD13A') }}; color: {{ brand('primary', '#7A0202') }}; font-weight: 800; font-size: 20px; border-radius: 10px; padding: 4px 14px; font-variant-numeric: tabular-nums; min-width: 110px; text-align: center; }
        .ex-timer.low { background: #fff; color: #b00020; animation: blink 1s steps(2) infinite; }
        @keyframes blink { 50% { opacity: .55; } }
        @media (prefers-reduced-motion: reduce) { .ex-timer.low { animation: none; } }
        .ex-card { background: #fff; border-radius: 14px; box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122,2,2') }},.08); padding: 22px; }
        .q-head { color: {{ brand('primary', '#7A0202') }}; font-weight: 800; }
        .q-body { font-size: 17px; line-height: 1.6; white-space: pre-line; }
        .opt { display: flex; gap: 12px; align-items: flex-start; border: 1.5px solid #e6d8c0; border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; cursor: pointer; background: #fffdf8; }
        .opt:hover { border-color: {{ brand('primary', '#7A0202') }}; }
        .opt input { margin-top: 4px; transform: scale(1.25); accent-color: {{ brand('primary', '#7A0202') }}; }
        .opt.picked { border-color: {{ brand('primary', '#7A0202') }}; background: #fff4ef; }
        .palette { display: grid; grid-template-columns: repeat(auto-fill, minmax(40px, 1fr)); gap: 6px; }
        .palette button { height: 40px; border-radius: 8px; border: 1.5px solid #d9c9b0; background: #fff; font-weight: 700; color: #6b5b5b; }
        .palette button.answered { background: #1B6F1B; border-color: #1B6F1B; color: #fff; }
        .palette button.flagged { background: {{ brand('orange', '#F39A2B') }}; border-color: {{ brand('orange', '#F39A2B') }}; color: #3d1a00; }
        .palette button.current { outline: 3px solid {{ brand('primary', '#7A0202') }}; outline-offset: 1px; }
        .legend span { display: inline-flex; align-items: center; gap: 6px; margin-right: 12px; font-size: 12.5px; }
        .legend i { width: 14px; height: 14px; border-radius: 4px; display: inline-block; }
        .btn-brand { background: {{ brand('primary', '#7A0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
        .btn-brand:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
        .save-state { font-size: 12.5px; }
        :focus-visible { outline: 3px solid {{ brand('primary', '#7A0202') }}; outline-offset: 2px; }
        .cam-box { position: fixed; right: 12px; bottom: 12px; z-index: 20; width: 132px; background: #2b1a1a; border-radius: 10px; padding: 4px; box-shadow: 0 6px 18px rgba(0,0,0,.25); }
        .cam-box video { width: 124px; height: 93px; object-fit: cover; border-radius: 7px; display: block; transform: scaleX(-1); background: #000; }
        .cam-box .cam-state { color: #fff; font-size: 11px; text-align: center; padding-top: 3px; }
        .cam-box.bad { outline: 3px solid #b00020; }
        @media (max-width: 575.98px) { .cam-box { width: 96px; } .cam-box video { width: 88px; height: 66px; } }
    </style>
</head>
<body>
    <header class="ex-top">
        <div class="container-xl d-flex flex-wrap align-items-center gap-2 py-2 px-3">
            <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" width="36" height="33" style="background:#fff;border-radius:50%;padding:2px">
            <div class="me-auto"><div class="title">{{ $exam->title }}</div><div class="small opacity-75">{{ $student['name'] }} · {{ $student['enrollment_no'] }}</div></div>
            <span class="save-state" id="save-state" aria-live="polite">Loading…</span>
            <div class="ex-timer" id="timer" role="timer" aria-live="off" aria-label="Time left">--:--</div>
        </div>
    </header>

    <main class="container-xl px-3 py-3">
        <div id="net-alert" class="alert alert-warning d-none" role="alert"><i class="bi bi-wifi-off me-1"></i>No connection. Keep this page open; answers will save when the connection is back.</div>
        <div id="warn-box" aria-live="assertive"></div>
        @if($exam->require_webcam)
        <div id="cam-alert" class="alert alert-danger d-none" role="alert"></div>
        @endif
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="ex-card" id="q-card" aria-live="polite">
                    <p class="text-muted mb-0">Loading your paper…</p>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button class="btn btn-outline-secondary" id="prev" type="button"><i class="bi bi-chevron-left"></i> Previous</button>
                    <button class="btn btn-outline-warning text-dark" id="flag" type="button"><i class="bi bi-flag me-1"></i><span>Mark for review</span></button>
                    <button class="btn btn-outline-secondary ms-auto" id="next" type="button">Next <i class="bi bi-chevron-right"></i></button>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ex-card">
                    <h2 class="h6 fw-bold mb-2" style="color:{{ brand('primary', '#7A0202') }}">Questions</h2>
                    <div class="palette mb-3" id="palette" role="navigation" aria-label="Question palette"></div>
                    <div class="legend mb-3"><span><i style="background:#1B6F1B"></i>Answered</span><span><i style="background:{{ brand('orange', '#F39A2B') }}"></i>For review</span><span><i style="border:1.5px solid #d9c9b0"></i>Not answered</span></div>
                    <p class="small mb-3" id="counts"></p>
                    <button class="btn btn-brand w-100" id="submit" type="button"><i class="bi bi-send-check me-1"></i>Submit exam</button>
                    <p class="small text-muted mt-2 mb-0">The exam submits itself when the time ends. Leaving this tab is recorded for the exam office.</p>
                </div>
            </div>
        </div>
    </main>

    @if($exam->require_webcam)
    <div class="cam-box" id="cam-box" aria-label="Your camera"><video id="cam-video" muted playsinline autoplay></video><div class="cam-state" id="cam-state">Starting camera…</div></div>
    @endif
    <x-copy-guard />
    <script>
    (function () {
        var base = @json(url('online-exam/attempt/' . $attempt->id));
        var csrf = document.querySelector('meta[name="csrf-token"]').content;
        var Q = [], cur = 0, remaining = 0, timerAt = 0, ended = false, pending = {};
        var $ = function (id) { return document.getElementById(id); };
        var esc = function (s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; };

        function post(path, body) {
            return fetch(base + path, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(body || {}) })
                .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; return j; }); });
        }
        function endExam(msg, to) { if (ended) return; ended = true; alertBox(msg || 'Your exam has been submitted.'); setTimeout(function () { window.location.href = to || @json(route('online-exam-results')); }, 1500); }
        function alertBox(msg) { $('q-card').insertAdjacentHTML('afterbegin', '<div class="alert alert-info">' + esc(msg) + '</div>'); }
        function state(t) { $('save-state').textContent = t; }

        function answered(q) {
            if (!q.answer) return false;
            if (Array.isArray(q.answer)) return q.answer.length > 0;
            return !!(q.answer.text && q.answer.text.trim());
        }
        function render() {
            var q = Q[cur]; if (!q) return;
            var h = '<div class="d-flex justify-content-between mb-2"><span class="q-head">Question ' + q.n + ' of ' + Q.length + '</span><span class="small text-muted">' + q.marks + ' mark' + (q.marks == 1 ? '' : 's') + (q.type === 'mcq_multi' ? ' · choose all correct' : '') + '</span></div>';
            h += '<div class="q-body mb-3">' + esc(q.body) + '</div>';
            if (q.options) {
                var multi = q.type === 'mcq_multi', picked = Array.isArray(q.answer) ? q.answer : [];
                q.options.forEach(function (o, i) {
                    var on = picked.indexOf(o.id) !== -1;
                    h += '<label class="opt' + (on ? ' picked' : '') + '"><input type="' + (multi ? 'checkbox' : 'radio') + '" name="ans" value="' + o.id + '"' + (on ? ' checked' : '') + '><span><strong>' + String.fromCharCode(65 + i) + '.</strong> ' + esc(o.label) + '</span></label>';
                });
                if (!multi) h += '<button type="button" class="btn btn-sm btn-link px-0" id="clear">Clear answer</button>';
            } else {
                var txt = q.answer && q.answer.text ? q.answer.text : '';
                h += '<label class="form-label fw-semibold" for="written">Your answer</label><textarea class="form-control" id="written" rows="10" maxlength="20000">' + esc(txt) + '</textarea><div class="small text-muted mt-1"><span id="wc">0</span> words</div>';
            }
            $('q-card').innerHTML = h;
            $('flag').querySelector('span').textContent = q.flagged ? 'Remove review mark' : 'Mark for review';
            $('prev').disabled = cur === 0; $('next').disabled = cur === Q.length - 1;
            var inputs = $('q-card').querySelectorAll('input[name=ans]');
            inputs.forEach(function (el) { el.addEventListener('change', function () {
                var vals = []; inputs.forEach(function (x) { if (x.checked) vals.push(parseInt(x.value, 10)); x.closest('.opt').classList.toggle('picked', x.checked); });
                q.answer = vals; queueSave(q, 0);
            }); });
            if ($('clear')) $('clear').addEventListener('click', function () { inputs.forEach(function (x) { x.checked = false; x.closest('.opt').classList.remove('picked'); }); q.answer = []; queueSave(q, 0); });
            var ta = $('written');
            if (ta) {
                var wc = function () { $('wc').textContent = (ta.value.trim().match(/\S+/g) || []).length; };
                wc(); ta.addEventListener('input', function () { wc(); q.answer = { text: ta.value }; queueSave(q, 1200); });
            }
            palette();
        }
        function palette() {
            var p = $('palette'); p.innerHTML = '';
            var a = 0, f = 0;
            Q.forEach(function (q, i) {
                var b = document.createElement('button'); b.type = 'button'; b.textContent = q.n;
                if (answered(q)) { b.classList.add('answered'); a++; }
                if (q.flagged) { b.classList.add('flagged'); f++; }
                if (i === cur) { b.classList.add('current'); b.setAttribute('aria-current', 'true'); }
                b.setAttribute('aria-label', 'Question ' + q.n + (answered(q) ? ', answered' : ', not answered') + (q.flagged ? ', marked for review' : ''));
                b.addEventListener('click', function () { flush(); cur = i; render(); });
                p.appendChild(b);
            });
            $('counts').textContent = a + ' answered · ' + (Q.length - a) + ' not answered · ' + f + ' marked for review';
        }
        function queueSave(q, delay) {
            state('Saving…');
            clearTimeout(pending[q.id]);
            pending[q.id] = setTimeout(function () { delete pending[q.id]; saveNow(q); }, delay);
            palette();
        }
        function flush() { Object.keys(pending).forEach(function (id) { clearTimeout(pending[id]); delete pending[id]; var q = Q.find(function (x) { return String(x.id) === id; }); if (q) saveNow(q); }); }
        function saveNow(q) {
            if (ended) return;
            q.rev = (q.rev || 0) + 1;
            post('/save', { question_id: q.id, answer: q.answer, flagged: !!q.flagged, rev: q.rev }).then(function (r) {
                if (r._status === 409) { endExam(r.message, r.redirect); return; }
                if (r.ok) { state('All answers saved'); if (r.remaining_s != null) sync(r.remaining_s); }
                else state('Not saved — retrying…');
            }).catch(function () { state('Offline — will retry'); setTimeout(function () { saveNow(q); }, 4000); });
        }
        function sync(s) { remaining = s; timerAt = Date.now(); }
        function tick() {
            if (ended) return;
            var left = Math.max(0, remaining - Math.floor((Date.now() - timerAt) / 1000));
            var m = Math.floor(left / 60), s = left % 60, hh = Math.floor(m / 60);
            $('timer').textContent = (hh ? hh + ':' + String(m % 60).padStart(2, '0') : String(m).padStart(2, '0')) + ':' + String(s).padStart(2, '0');
            $('timer').classList.toggle('low', left <= 300);
            if (left <= 0) { flush(); setTimeout(submit, 800); }
        }
        function submit() {
            if (ended) return;
            flush();
            post('/submit').then(function (r) { endExam('Your exam has been submitted.', r.redirect); }).catch(function () { alertBox('Could not submit. Check the connection; the server submits your saved answers when time ends.'); });
        }
        $('prev').addEventListener('click', function () { if (cur > 0) { flush(); cur--; render(); } });
        $('next').addEventListener('click', function () { if (cur < Q.length - 1) { flush(); cur++; render(); } });
        $('flag').addEventListener('click', function () { var q = Q[cur]; q.flagged = !q.flagged; queueSave(q, 0); render(); });
        $('submit').addEventListener('click', function () {
            var blank = Q.filter(function (q) { return !answered(q); }).length;
            if (confirm((blank ? blank + ' question(s) are not answered. ' : '') + 'Submit the exam now? You cannot change answers after this.')) submit();
        });

        // Events for the exam office (evidence for a person to review; nothing is decided automatically).
        var hiddenAt = 0;
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) { hiddenAt = Date.now(); }
            else if (hiddenAt) { post('/event', { type: 'tab_hidden', seconds: Math.round((Date.now() - hiddenAt) / 1000) }); hiddenAt = 0; P.afterTab(); }
        });
        window.addEventListener('offline', function () { $('net-alert').classList.remove('d-none'); });
        window.addEventListener('online', function () { $('net-alert').classList.add('d-none'); post('/event', { type: 'offline' }); });

        function showWarnings(list) {
            (list || []).forEach(function (m) {
                $('warn-box').insertAdjacentHTML('beforeend', '<div class="alert alert-danger alert-dismissible" role="alert"><i class="bi bi-exclamation-triangle-fill me-1"></i><strong>Message from the invigilator:</strong> ' + esc(m) + '<button type="button" class="btn-close" aria-label="Close" onclick="this.parentNode.remove()"></button></div>');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Webcam (only when the exam needs it). Nothing is decided automatically: the page
        // reports camera state and face count, and sends a photo only at the start and
        // when there is a signal. A person reviews them.
        var P = (function (on) {
            var cam = on ? 'off' : null, faces = null, video = $('cam-video'), detector = null, stream = null;
            var lastUp = {}, noFace = 0, pendingTab = false, started = false;
            var canvas = document.createElement('canvas'); canvas.width = 320; canvas.height = 240;
            function setState(t, bad) { if (!$('cam-state')) return; $('cam-state').textContent = t; $('cam-box').classList.toggle('bad', !!bad); }
            function camAlert(html) { var a = $('cam-alert'); if (!a) return; if (html) { a.innerHTML = html; a.classList.remove('d-none'); } else a.classList.add('d-none'); }
            function frame() { if (!video || !video.videoWidth) return null; canvas.getContext('2d').drawImage(video, 0, 0, 320, 240); return canvas; }
            function upload(reason) {
                var now = Date.now(); if (lastUp[reason] && now - lastUp[reason] < 120000) return; // one photo per signal every 2 min
                var c = frame(); if (!c) return; lastUp[reason] = now;
                c.toBlob(function (b) {
                    if (!b) return;
                    var fd = new FormData(); fd.append('photo', b, 'snap.jpg'); fd.append('reason', reason); if (faces != null) fd.append('faces', faces);
                    fetch(base + '/snap', { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: fd }).catch(function () {});
                }, 'image/jpeg', 0.6);
            }
            function check() {
                if (cam !== 'on' || ended) return;
                if (!detector) { if (pendingTab) { pendingTab = false; upload('after_tab'); } return; }
                var c = frame(); if (!c) return;
                try { faces = detector.detect(c).detections.length; } catch (e) { return; }
                if (faces === 0) { noFace++; setState('Face not visible', true); if (noFace >= 2) upload('no_face'); }
                else { noFace = 0; setState(faces > 1 ? faces + ' faces seen' : 'Camera on', faces > 1); if (faces > 1) upload('multi_face'); }
                if (pendingTab) { pendingTab = false; upload('after_tab'); }
            }
            function loadDetector() {
                import('https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/vision_bundle.mjs').then(function (m) {
                    return m.FilesetResolver.forVisionTasks('https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14/wasm').then(function (fs) {
                        return m.FaceDetector.createFromOptions(fs, { baseOptions: { modelAssetPath: @json(asset('assets/models/blaze_face_short_range.tflite')), delegate: 'CPU' }, runningMode: 'IMAGE', minDetectionConfidence: 0.5 });
                    });
                }).then(function (d) { detector = d; check(); }).catch(function () { /* face count unavailable on this device: camera state is still reported */ });
            }
            function begin() {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) { cam = 'none'; setState('No camera support', true); camAlert('<strong>Camera not available.</strong> This exam needs a webcam. Use an up-to-date Chrome, Edge or Firefox on a device with a camera.'); post('/event', { type: 'camera_denied', reason: 'unsupported' }); return; }
                navigator.mediaDevices.getUserMedia({ video: { width: { ideal: 320 }, height: { ideal: 240 }, facingMode: 'user' }, audio: false }).then(function (st) {
                    var wasOff = started && cam !== 'on';
                    stream = st; video.srcObject = st; cam = 'on'; started = true; camAlert(''); setState('Camera on');
                    st.getVideoTracks().forEach(function (t) { t.addEventListener('ended', function () { cam = 'off'; setState('Camera off', true); camAlert('<strong>Your camera stopped.</strong> Turn it back on, then <button type="button" class="btn btn-sm btn-light" id="cam-retry">try again</button>.'); bindRetry(); post('/event', { type: 'camera_off' }); }); });
                    video.onloadeddata = function () { setTimeout(function () { upload(wasOff ? 'camera_back' : 'start'); }, 1500); };
                    if (!detector) loadDetector();
                }).catch(function (e) {
                    var denied = e && (e.name === 'NotAllowedError' || e.name === 'SecurityError');
                    cam = denied ? 'denied' : 'none'; setState(denied ? 'Camera blocked' : 'No camera found', true);
                    camAlert('<strong>' + (denied ? 'Camera permission is blocked.' : 'No camera was found.') + '</strong> This exam needs your webcam. ' + (denied ? 'Allow the camera for this site (lock icon in the address bar), then ' : 'Connect a camera, then ') + '<button type="button" class="btn btn-sm btn-light" id="cam-retry">try again</button>. You can keep answering meanwhile; the exam office will see that the camera was off.');
                    bindRetry(); post('/event', { type: 'camera_denied', reason: e && e.name ? String(e.name).slice(0, 40) : 'error' });
                });
            }
            function bindRetry() { var b = $('cam-retry'); if (b) b.addEventListener('click', begin); }
            return {
                start: function () { if (!on) return; begin(); setInterval(check, 30000); setTimeout(check, 8000); },
                state: function () { return on ? { cam: cam, faces: cam === 'on' ? faces : null } : {}; },
                afterTab: function () { if (on) pendingTab = true; }
            };
        })(@json((bool) $exam->require_webcam));

        fetch(base + '/paper', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json().then(function (j) { j._status = r.status; return j; }); })
            .then(function (d) {
                if (d._status === 409 || !d.questions) { endExam(d.message, d.redirect); return; }
                Q = d.questions; sync(d.remaining_s); state('All answers saved'); render();
                setInterval(tick, 1000); tick();
                var beat = function () { post('/ping', P.state()).then(function (r) { if (r._status === 409) { endExam(r.message, r.redirect); return; } if (r.remaining_s != null) sync(r.remaining_s); showWarnings(r.warnings); }).catch(function () {}); };
                setInterval(beat, 30000); setTimeout(beat, 5000);
                P.start();
            }).catch(function () { $('q-card').innerHTML = '<div class="alert alert-danger">Could not load your paper. Check the connection and reload this page.</div>'; });
        window.addEventListener('beforeunload', function (e) { if (!ended && Object.keys(pending).length) { flush(); e.preventDefault(); e.returnValue = ''; } });
    })();
    </script>
</body>
</html>
