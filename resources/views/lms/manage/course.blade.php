<x-panel-page :title="'LMS — ' . $course->title" :back="route('lms-manage')" back-label="All learning courses">
    @php
        $icons = ['video' => 'bi-play-btn-fill text-danger', 'pdf' => 'bi-file-earmark-pdf-fill text-danger', 'text' => 'bi-file-text-fill text-primary', 'link' => 'bi-link-45deg text-success'];
        $total = $lessons->flatten()->count();
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
            <div class="small text-muted">{{ $course->course_name }} · {{ $modules->count() }} module(s) · {{ $total }} lesson(s) · {{ $learners }} student(s) started</div>
            <span class="badge {{ $course->status === 'published' ? 'text-bg-success' : 'text-bg-light border' }} align-self-start">{{ ucfirst($course->status) }}</span>
        </div>
        @if($actor['manager'])
        <form method="POST" action="{{ route('lms-update', $course->id) }}" class="row g-2">
            @csrf
            <div class="col-md-8"><label class="form-label small" for="c-title">Title shown to students</label><input class="form-control form-control-sm" id="c-title" name="title" value="{{ $course->title }}" required maxlength="255"></div>
            <div class="col-md-4"><label class="form-label small" for="c-status">Status</label>
                <select class="form-select form-select-sm" id="c-status" name="status"><option value="draft" {{ $course->status === 'draft' ? 'selected' : '' }}>Draft (hidden)</option><option value="published" {{ $course->status === 'published' ? 'selected' : '' }}>Published</option></select></div>
            <div class="col-12"><label class="form-label small" for="c-sum">About this course</label><textarea class="form-control form-control-sm" id="c-sum" name="summary" rows="2" maxlength="5000">{{ $course->summary }}</textarea></div>
            <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Save course</button></div>
        </form>
        @endif
    </div>

    @foreach($modules as $m)
        <div class="pp-card mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge text-bg-light border">Module {{ $loop->iteration }}</span>
                <h2 class="mb-0 me-auto" style="font-size:16px">{{ $m->title }}@if($m->term) <small class="text-muted fw-normal">· {{ $m->term }}</small>@endif</h2>
                <form method="POST" action="{{ route('lms-module-move', [$course->id, $m->id]) }}" class="d-inline">@csrf<input type="hidden" name="dir" value="up"><button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Move module up" {{ $loop->first ? 'disabled' : '' }}><i class="bi bi-arrow-up"></i></button></form>
                <form method="POST" action="{{ route('lms-module-move', [$course->id, $m->id]) }}" class="d-inline">@csrf<input type="hidden" name="dir" value="down"><button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Move module down" {{ $loop->last ? 'disabled' : '' }}><i class="bi bi-arrow-down"></i></button></form>
                @if($actor['manager'])<form method="POST" action="{{ route('lms-module-delete', [$course->id, $m->id]) }}" class="d-inline" onsubmit="return confirm('Remove this module and all its lessons?');">@csrf<button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Remove module"><i class="bi bi-trash"></i></button></form>@endif
            </div>
            <details class="mb-2"><summary class="small text-muted">Rename module</summary>
                <form method="POST" action="{{ route('lms-module-update', [$course->id, $m->id]) }}" class="d-flex gap-2 mt-2">@csrf<label class="visually-hidden" for="mt-{{ $m->id }}">Module title</label><input class="form-control form-control-sm" id="mt-{{ $m->id }}" name="title" value="{{ $m->title }}" required maxlength="255"><button class="btn btn-sm btn-outline-secondary" type="submit">Save</button></form>
            </details>

            @php($list = $lessons[$m->id] ?? collect())
            @if($list->isEmpty())
                <p class="small text-muted">No lesson yet.</p>
            @else
            <ul class="list-group mb-2">
                @foreach($list as $l)
                    <li class="list-group-item">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <i class="bi {{ $icons[$l->type] ?? 'bi-file' }}" aria-hidden="true"></i>
                            <span class="me-auto small"><strong>{{ $l->title }}</strong> <span class="text-muted">· {{ $types[$l->type] ?? $l->type }}@if($l->duration_min) · {{ $l->duration_min }} min @endif</span>@unless($l->is_published) <span class="badge text-bg-warning">Hidden</span>@endunless</span>
                            @if($l->type === 'pdf' && $l->file_path)<a class="btn btn-sm btn-link p-0 small" href="{{ route('lms-lesson-file', [$course->id, $l->id]) }}" target="_blank" rel="noopener">View PDF</a>@endif
                            <form method="POST" action="{{ route('lms-lesson-move', [$course->id, $l->id]) }}" class="d-inline">@csrf<input type="hidden" name="dir" value="up"><button class="btn btn-sm btn-outline-secondary py-0" type="submit" aria-label="Move lesson up" {{ $loop->first ? 'disabled' : '' }}><i class="bi bi-arrow-up"></i></button></form>
                            <form method="POST" action="{{ route('lms-lesson-move', [$course->id, $l->id]) }}" class="d-inline">@csrf<input type="hidden" name="dir" value="down"><button class="btn btn-sm btn-outline-secondary py-0" type="submit" aria-label="Move lesson down" {{ $loop->last ? 'disabled' : '' }}><i class="bi bi-arrow-down"></i></button></form>
                            <form method="POST" action="{{ route('lms-lesson-delete', [$course->id, $l->id]) }}" class="d-inline" onsubmit="return confirm('Remove this lesson?');">@csrf<button class="btn btn-sm btn-outline-danger py-0" type="submit" aria-label="Remove lesson"><i class="bi bi-trash"></i></button></form>
                        </div>
                        <details class="mt-1"><summary class="small text-muted">Edit</summary>
                            <div class="mt-2"><x-lms-lesson-form :action="route('lms-lesson-update', [$course->id, $l->id])" :types="$types" :lesson="$l" :uid="'e' . $l->id" /></div>
                        </details>
                    </li>
                @endforeach
            </ul>
            @endif
            <details {{ $list->isEmpty() ? 'open' : '' }}><summary class="small fw-semibold" style="color:#7a0202"><i class="bi bi-plus-circle me-1"></i>Add a lesson to this module</summary>
                <div class="mt-2"><x-lms-lesson-form :action="route('lms-lesson-store', [$course->id, $m->id])" :types="$types" :uid="'n' . $m->id" /></div>
            </details>
        </div>
    @endforeach

    <div class="pp-card">
        <h2>Add a module</h2>
        <form method="POST" action="{{ route('lms-module-store', $course->id) }}" class="d-flex gap-2">@csrf<label class="visually-hidden" for="new-mod">Module title</label><input class="form-control form-control-sm" id="new-mod" name="title" required maxlength="255" placeholder="e.g. Practical sessions"><button class="btn btn-sm btn-brand" type="submit">Add</button></form>
    </div>
    <script>
    (function () {
        function sync(form) { var t = form.querySelector('.lms-type').value; form.querySelectorAll('[data-show]').forEach(function (el) { el.style.display = el.getAttribute('data-show') === t ? '' : 'none'; }); }
        document.querySelectorAll('.lms-lf').forEach(sync);
        if (!window.__lmsLf) { window.__lmsLf = 1; document.addEventListener('change', function (e) { if (e.target.classList && e.target.classList.contains('lms-type')) sync(e.target.closest('.lms-lf')); }); }
    })();
    </script>
</x-panel-page>
