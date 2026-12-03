<x-panel-page title="LMS — Learning courses" :back="\App\Support\ExamActor::homeUrl($actor)" back-label="{{ $actor['type'] === 'staff' ? 'Staff portal' : 'Admin panel' }}">
    @if($actor['manager'])
    <div class="pp-card mb-3">
        <h2>Create a learning course</h2>
        <form method="POST" action="{{ route('lms-store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-9">
                <label class="form-label small" for="lms-course">Course (from the course master)</label>
                <select class="form-select" id="lms-course" name="course_name" required>
                    <option value="">Choose a course…</option>
                    @foreach($choices as $c)<option value="{{ $c }}">{{ $c }}{{ isset($withSyllabus[$c]) ? ' — syllabus ready' : '' }}</option>@endforeach
                </select>
                <div class="form-text">Modules are created from the course's syllabus subjects, each with a "Syllabus guide" lesson (courses marked "syllabus ready"); otherwise one "Introduction" module is made.</div>
            </div>
            <div class="col-md-3"><button class="btn btn-brand w-100" type="submit"><i class="bi bi-plus-lg me-1"></i>Create</button></div>
        </form>
        @if($buildable > 0)
        <form method="POST" action="{{ route('lms-store-all') }}" class="mt-3 pt-3 border-top d-flex flex-wrap gap-2 align-items-center" onsubmit="return confirm('Create {{ $buildable }} draft learning courses from their syllabus?')">
            @csrf
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-collection me-1"></i>Create all from syllabus ({{ $buildable }})</button>
            <span class="form-text m-0">Makes a draft learning course for every course with a syllabus: one module per subject, each with a "Syllabus guide" reading lesson. Nothing is shown to students until you publish.</span>
        </form>
        @endif
    </div>
    @endif
    <div class="pp-card">
        @if($courses->isEmpty())
            <p class="text-muted mb-0">No learning course yet.@if($actor['manager']) Create one above.@endif</p>
        @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Learning course</th><th class="text-end">Modules</th><th class="text-end">Lessons</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach($courses as $c)
                    <tr>
                        <td><strong>{{ $c->title }}</strong>@if($c->title !== $c->course_name)<br><small class="text-muted">{{ $c->course_name }}</small>@endif</td>
                        <td class="text-end">{{ $c->modules }}</td>
                        <td class="text-end">{{ $c->lessons }}</td>
                        <td><span class="badge {{ $c->status === 'published' ? 'text-bg-success' : 'text-bg-light border' }}">{{ ucfirst($c->status) }}</span></td>
                        <td class="text-end"><a href="{{ route('lms-course', $c->id) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Students see a published learning course in <strong>My Learning</strong> when it matches the course they are enrolled in.</p>
</x-panel-page>
