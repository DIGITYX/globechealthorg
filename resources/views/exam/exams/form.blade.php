<x-panel-page :title="$exam ? 'Edit exam — ' . $exam->title : 'New online exam'" :back="$exam ? route('exam-exams-show', $exam->id) : route('exam-exams')" back-label="Back">
    @php
        $local = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v, 'UTC')->tz($tz)->format('Y-m-d\TH:i') : '';
    @endphp
    <form method="POST" action="{{ $exam ? route('exam-exams-update', $exam->id) : route('exam-exams-store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="pp-card">
                    <div class="mb-3"><label class="form-label fw-semibold" for="e-title">Exam title</label><input class="form-control" id="e-title" name="title" value="{{ old('title', $exam->title ?? '') }}" required maxlength="255" placeholder="e.g. DMLT 1st Semester — Online Theory Exam"></div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-7"><label class="form-label fw-semibold" for="e-course">Course</label><select class="form-select" id="e-course" name="course_name" required><option value="">Choose course</option>@foreach($courses as $c)<option value="{{ $c }}" {{ old('course_name', $exam->course_name ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
                        <div class="col-md-5"><label class="form-label fw-semibold" for="e-session">Session (optional)</label><select class="form-select" id="e-session" name="session"><option value="">Any session</option>@foreach($sessions as $s)<option value="{{ $s }}" {{ old('session', $exam->session ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach</select></div>
                    </div>
                    <div class="mb-0"><label class="form-label fw-semibold" for="e-ins">Instructions for students</label><textarea class="form-control" id="e-ins" name="instructions" rows="6" maxlength="5000" placeholder="Rules, allowed materials, what to do if the connection drops…">{{ old('instructions', $exam->instructions ?? '') }}</textarea></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pp-card">
                    <p class="small text-muted mb-2">Times are India time (IST).</p>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="e-start">Window opens</label><input type="datetime-local" class="form-control" id="e-start" name="start_local" value="{{ old('start_local', $local($exam->start_at ?? null)) }}" required></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="e-end">Window closes</label><input type="datetime-local" class="form-control" id="e-end" name="end_local" value="{{ old('end_local', $local($exam->end_at ?? null)) }}" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label small fw-semibold" for="e-dur">Duration (min)</label><input type="number" class="form-control" id="e-dur" name="duration_min" min="5" max="600" value="{{ old('duration_min', $exam->duration_min ?? 60) }}" required></div>
                        <div class="col-6"><label class="form-label small fw-semibold" for="e-late">Late entry (min)</label><input type="number" class="form-control" id="e-late" name="late_entry_min" min="0" max="120" value="{{ old('late_entry_min', $exam->late_entry_min ?? 10) }}" required></div>
                        <div class="col-6"><label class="form-label small fw-semibold" for="e-pass">Pass marks</label><input type="number" step="0.5" class="form-control" id="e-pass" name="pass_marks" min="0" value="{{ old('pass_marks', isset($exam) ? (float) $exam->pass_marks : 0) }}" required></div>
                        <div class="col-6"><label class="form-label small fw-semibold" for="e-neg">Negative mark</label><input type="number" step="0.05" class="form-control" id="e-neg" name="negative_marking" min="0" max="1" value="{{ old('negative_marking', isset($exam) ? (float) $exam->negative_marking : 0) }}" required aria-describedby="e-neg-h"><small id="e-neg-h" class="text-muted">0.25 = a quarter of the question's marks</small></div>
                        <div class="col-12"><label class="form-label small fw-semibold" for="e-ov">Max paper overlap between students (%)</label><input type="number" class="form-control" id="e-ov" name="max_overlap_pct" min="0" max="100" value="{{ old('max_overlap_pct', $exam->max_overlap_pct ?? 30) }}" required></div>
                    </div>
                    <div class="form-check mb-1"><input class="form-check-input" type="checkbox" id="e-shuf" name="shuffle_options" value="1" {{ old('shuffle_options', $exam->shuffle_options ?? true) ? 'checked' : '' }}><label class="form-check-label small" for="e-shuf">Shuffle answer options for each student</label></div>
                    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="e-cam" name="require_webcam" value="1" {{ old('require_webcam', $exam->require_webcam ?? true) ? 'checked' : '' }}><label class="form-check-label small" for="e-cam">Webcam check (events for human review only)</label></div>
                    <button class="btn btn-brand w-100" type="submit">Save exam</button>
                </div>
            </div>
        </div>
    </form>
</x-panel-page>
