{{-- Add / edit one LMS lesson. Fields for the other types are hidden by the small script below (all show without JS). --}}
@props(['action', 'types', 'lesson' => null, 'uid'])
@php
    $type = old('type', $lesson->type ?? 'video');
    $yt = $lesson && $lesson->youtube_id ? 'https://www.youtube.com/watch?v=' . $lesson->youtube_id : '';
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="row g-2 lms-lf">
    @csrf
    <div class="col-md-6"><label class="form-label small" for="t-{{ $uid }}">Lesson title</label><input class="form-control form-control-sm" id="t-{{ $uid }}" name="title" required maxlength="255" value="{{ $lesson->title ?? '' }}"></div>
    <div class="col-md-3"><label class="form-label small" for="y-{{ $uid }}">Type</label>
        <select class="form-select form-select-sm lms-type" id="y-{{ $uid }}" name="type">@foreach($types as $k => $v)<option value="{{ $k }}" {{ $type === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label small" for="d-{{ $uid }}">Minutes (optional)</label><input type="number" min="1" max="600" class="form-control form-control-sm" id="d-{{ $uid }}" name="duration_min" value="{{ $lesson->duration_min ?? '' }}"></div>
    <div class="col-12" data-show="video"><label class="form-label small" for="v-{{ $uid }}">YouTube link</label><input class="form-control form-control-sm" id="v-{{ $uid }}" name="youtube" value="{{ $yt }}" placeholder="https://www.youtube.com/watch?v=…  (our channel's videos work best)"></div>
    <div class="col-12" data-show="pdf"><label class="form-label small" for="p-{{ $uid }}">PDF (max 15 MB){{ $lesson && $lesson->file_path ? ' — leave empty to keep the current file' : '' }}</label><input type="file" accept="application/pdf" class="form-control form-control-sm" id="p-{{ $uid }}" name="pdf"></div>
    <div class="col-12" data-show="link"><label class="form-label small" for="u-{{ $uid }}">Web link</label><input type="url" class="form-control form-control-sm" id="u-{{ $uid }}" name="url" value="{{ $lesson->url ?? '' }}" placeholder="https://"></div>
    <div class="col-md-4" data-show="quiz"><label class="form-label small" for="q-{{ $uid }}">Pass mark (%)</label><input type="number" min="1" max="100" class="form-control form-control-sm" id="q-{{ $uid }}" name="quiz_pass_pct" value="{{ $lesson->quiz_pass_pct ?? 60 }}"><div class="form-text">Add the questions after saving the lesson.</div></div>
    <div class="col-md-5" data-show="assignment"><label class="form-label small" for="due-{{ $uid }}">Due (India time, optional)</label><input type="datetime-local" class="form-control form-control-sm" id="due-{{ $uid }}" name="due_local" value="{{ $lesson && $lesson->due_at ? \Illuminate\Support\Carbon::parse($lesson->due_at, 'UTC')->tz('Asia/Kolkata')->format('Y-m-d\TH:i') : '' }}"></div>
    <div class="col-md-3" data-show="assignment"><label class="form-label small" for="mm-{{ $uid }}">Full marks</label><input type="number" min="1" max="1000" class="form-control form-control-sm" id="mm-{{ $uid }}" name="max_marks" value="{{ $lesson->max_marks ?? 10 }}"></div>
    <div class="col-12" data-show="text assignment"><label class="form-label small" for="b-{{ $uid }}">Reading text, or the assignment instructions (blank lines start new paragraphs)</label><textarea class="form-control form-control-sm" id="b-{{ $uid }}" name="body" rows="6" maxlength="60000">{{ $lesson->body ?? '' }}</textarea></div>
    <div class="col-12 d-flex flex-wrap gap-3 align-items-center">
        <input type="hidden" name="is_published" value="0">
        <div class="form-check"><input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub-{{ $uid }}" {{ ($lesson->is_published ?? true) ? 'checked' : '' }}><label class="form-check-label small" for="pub-{{ $uid }}">Visible to students</label></div>
        <button class="btn btn-sm btn-brand" type="submit">{{ $lesson ? 'Save lesson' : 'Add lesson' }}</button>
    </div>
</form>
