<x-panel-page :title="$question ? 'Edit question #' . $question->id . ($question->version > 1 ? ' (version ' . $question->version . ')' : '') : 'New question'" :back="route('exam-questions')" back-label="Question bank">
    @php
        $type = old('type', $question->type ?? 'mcq_single');
        $optVals = old('options', $options->pluck('label')->all());
        $correct = array_map('intval', old('correct', $options->values()->filter(fn ($o) => $o->is_correct)->keys()->all()));
        if ($type === 'true_false' && !old('correct') && $options->count()) {
            $correct = $options->values()->filter(fn ($o) => $o->is_correct)->keys()->map(fn ($k) => (int) $k)->all();
        }
        $optVals = array_pad($optVals, 4, '');
    @endphp
    @if($question && $question->status === 'rejected' && $question->review_note)
        <div class="alert alert-warning"><strong>Returned by the reviewer:</strong> {{ $question->review_note }}</div>
    @endif
    <form method="POST" action="{{ $question ? route('exam-questions-update', $question->id) : route('exam-questions-store') }}" id="q-form">
        @csrf
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="pp-card">
                    <div class="mb-3"><label class="form-label fw-semibold" for="q-type">Question type</label>
                        <select class="form-select" id="q-type" name="type">@foreach($types as $k => $l)<option value="{{ $k }}" {{ $type === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="form-label fw-semibold" for="q-body">Question</label>
                        <textarea class="form-control" id="q-body" name="body" rows="5" required maxlength="5000">{{ old('body', $question->body ?? '') }}</textarea></div>

                    <div id="opt-mcq" class="mb-3">
                        <label class="form-label fw-semibold">Answer options <small class="text-muted fw-normal">— tick the correct one(s)</small></label>
                        <div id="opt-list">
                            @foreach($optVals as $i => $val)
                            <div class="input-group mb-2 opt-row">
                                <span class="input-group-text"><input class="form-check-input mt-0 opt-correct" type="checkbox" name="correct[]" value="{{ $i }}" aria-label="Option {{ chr(65 + $i) }} is correct" {{ in_array($i, $correct, true) ? 'checked' : '' }}></span>
                                <span class="input-group-text">{{ chr(65 + $i) }}</span>
                                <input class="form-control" name="options[{{ $i }}]" value="{{ $val }}" maxlength="1000" aria-label="Option {{ chr(65 + $i) }}">
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="opt-add"><i class="bi bi-plus"></i> Add option</button>
                        <small class="text-muted ms-2">Up to 8. Correct answers are stored on the server only.</small>
                    </div>

                    <div id="opt-tf" class="mb-3">
                        <label class="form-label fw-semibold">Correct answer</label>
                        <div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" id="tf-true" name="correct[]" value="0" {{ $type === 'true_false' && in_array(0, $correct, true) ? 'checked' : '' }}><label class="form-check-label" for="tf-true">True</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="radio" id="tf-false" name="correct[]" value="1" {{ $type === 'true_false' && in_array(1, $correct, true) ? 'checked' : '' }}><label class="form-check-label" for="tf-false">False</label></div>
                        </div>
                    </div>

                    <div id="opt-written" class="alert alert-light border small mb-3">Students type their answer (and may upload a scan). An examiner marks it; nothing is auto-scored.</div>

                    <div class="mb-0"><label class="form-label fw-semibold" for="q-exp">Explanation / model answer <small class="text-muted fw-normal">(optional; shown to examiners, and to students only after results)</small></label>
                        <textarea class="form-control" id="q-exp" name="explanation" rows="3" maxlength="3000">{{ old('explanation', $question->explanation ?? '') }}</textarea></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pp-card">
                    <div class="mb-2"><label class="form-label small fw-semibold" for="q-course">Course</label>
                        <select class="form-select" id="q-course" name="course_name"><option value="">Any course</option>@foreach($courses as $c)<option value="{{ $c }}" {{ old('course_name', $question->course_name ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="q-subject">Subject / paper</label><input class="form-control" id="q-subject" name="subject" value="{{ old('subject', $question->subject ?? '') }}" maxlength="120" placeholder="e.g. Anatomy"></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="q-topic">Topic</label><input class="form-control" id="q-topic" name="topic" value="{{ old('topic', $question->topic ?? '') }}" maxlength="120" placeholder="e.g. Skeletal system"></div>
                    <div class="row g-2 mb-3">
                        <div class="col-7"><label class="form-label small fw-semibold" for="q-diff">Difficulty</label><select class="form-select" id="q-diff" name="difficulty">@foreach($difficulty as $k => $l)<option value="{{ $k }}" {{ old('difficulty', $question->difficulty ?? 'medium') === $k ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select></div>
                        <div class="col-5"><label class="form-label small fw-semibold" for="q-marks">Marks</label><input type="number" step="0.25" min="0.25" max="100" class="form-control" id="q-marks" name="marks" value="{{ old('marks', isset($question) ? (float) $question->marks : 1) }}" required></div>
                    </div>
                    <button class="btn btn-brand w-100 mb-2" type="submit" name="submit" value="1"><i class="bi bi-send me-1"></i>Send for approval</button>
                    <button class="btn btn-outline-secondary w-100" type="submit" name="submit" value="0">Save as draft</button>
                    <p class="small text-muted mt-3 mb-0">Someone other than you must approve this question before it can appear in an exam.</p>
                </div>
            </div>
        </div>
    </form>
    <script>
    (function () {
        var type = document.getElementById('q-type');
        var mcq = document.getElementById('opt-mcq'), tf = document.getElementById('opt-tf'), written = document.getElementById('opt-written');
        function sync() {
            var t = type.value;
            mcq.style.display = (t === 'mcq_single' || t === 'mcq_multi') ? '' : 'none';
            tf.style.display = t === 'true_false' ? '' : 'none';
            written.style.display = (t === 'short' || t === 'long') ? '' : 'none';
            mcq.querySelectorAll('input').forEach(function (i) { i.disabled = mcq.style.display === 'none'; });
            tf.querySelectorAll('input').forEach(function (i) { i.disabled = tf.style.display === 'none'; });
        }
        // One correct answer for single-answer MCQ.
        document.getElementById('opt-list').addEventListener('change', function (e) {
            if (type.value === 'mcq_single' && e.target.classList.contains('opt-correct') && e.target.checked) {
                document.querySelectorAll('.opt-correct').forEach(function (c) { if (c !== e.target) c.checked = false; });
            }
        });
        document.getElementById('opt-add').addEventListener('click', function () {
            var list = document.getElementById('opt-list'), n = list.querySelectorAll('.opt-row').length;
            if (n >= 8) return;
            var letter = String.fromCharCode(65 + n);
            var row = document.createElement('div');
            row.className = 'input-group mb-2 opt-row';
            row.innerHTML = '<span class="input-group-text"><input class="form-check-input mt-0 opt-correct" type="checkbox" name="correct[]" value="' + n + '" aria-label="Option ' + letter + ' is correct"></span><span class="input-group-text">' + letter + '</span><input class="form-control" name="options[' + n + ']" maxlength="1000" aria-label="Option ' + letter + '">';
            list.appendChild(row);
        });
        type.addEventListener('change', sync);
        sync();
    })();
    </script>
</x-panel-page>
