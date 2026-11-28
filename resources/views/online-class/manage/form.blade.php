<x-panel-page :title="$class ? 'Edit class — ' . $class->title : 'Schedule an online class'" :back="$class ? route('class-show', $class->id) : route('class-manage')" back-label="Back">
    @php
        $local = $class ? \Illuminate\Support\Carbon::parse($class->starts_at, 'UTC')->tz($tz)->format('Y-m-d\TH:i') : '';
    @endphp
    <form method="POST" action="{{ $class ? route('class-update', $class->id) : route('class-store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="pp-card">
                    <div class="row g-2">
                        <div class="col-md-8"><label class="form-label fw-semibold" for="c-title">Class title</label><input class="form-control" id="c-title" name="title" value="{{ old('title', $class->title ?? '') }}" required maxlength="255" placeholder="e.g. Vital signs — practical demo"></div>
                        <div class="col-md-4"><label class="form-label fw-semibold" for="c-subj">Subject</label><input class="form-control" id="c-subj" name="subject" value="{{ old('subject', $class->subject ?? '') }}" maxlength="120"></div>
                        <div class="col-md-6"><label class="form-label fw-semibold" for="c-course">Course</label><select class="form-select" id="c-course" name="course_name" required><option value="">Choose course</option>@foreach($courses as $c)<option value="{{ $c }}" {{ old('course_name', $class->course_name ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold" for="c-teacher">Teacher</label><select class="form-select" id="c-teacher" name="teacher_id"><option value="">Not assigned</option>@foreach($teachers as $t)<option value="{{ $t->id }}" {{ (string) old('teacher_id', $class->teacher_id ?? '') === (string) $t->id ? 'selected' : '' }}>{{ $t->name }}{{ $t->institute_name ? ' — ' . $t->institute_name : '' }}</option>@endforeach</select>@if($teachers->isEmpty())<small class="text-muted">No teacher accounts yet: add one in Online Exam → Staff &amp; Roles (role Teacher).</small>@endif</div>
                        <div class="col-md-4"><label class="form-label small fw-semibold" for="c-sess">Only session</label><select class="form-select" id="c-sess" name="session"><option value="">Any</option>@foreach($sessions as $s)<option {{ old('session', $class->session ?? '') === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold" for="c-batch">Only batch month</label><select class="form-select" id="c-batch" name="batch_month"><option value="">Any</option>@foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)<option {{ old('batch_month', $class->batch_month ?? '') === $m ? 'selected' : '' }}>{{ $m }}</option>@endforeach</select></div>
                        <div class="col-md-4"><label class="form-label small fw-semibold" for="c-inst">Only centre</label><select class="form-select" id="c-inst" name="institute_name"><option value="">All centres</option>@foreach($institutes as $i)<option {{ old('institute_name', $class->institute_name ?? '') === $i ? 'selected' : '' }}>{{ $i }}</option>@endforeach</select></div>
                        <div class="col-12"><label class="form-label fw-semibold" for="c-desc">What the class covers (shown to students)</label><textarea class="form-control" id="c-desc" name="description" rows="3" maxlength="3000">{{ old('description', $class->description ?? '') }}</textarea></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="pp-card">
                    <div class="mb-2"><label class="form-label small fw-semibold" for="c-start">Starts (India time)</label><input type="datetime-local" class="form-control" id="c-start" name="starts_local" value="{{ old('starts_local', $local) }}" required></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="c-dur">Duration (minutes)</label><input type="number" class="form-control" id="c-dur" name="duration_min" min="10" max="480" value="{{ old('duration_min', $class->duration_min ?? 60) }}" required></div>
                    @unless($class)<div class="mb-2"><label class="form-label small fw-semibold" for="c-rep">Repeat weekly for</label><select class="form-select" id="c-rep" name="repeat_weeks">@foreach([1, 2, 4, 6, 8, 12, 16, 24] as $w)<option value="{{ $w }}">{{ $w === 1 ? 'Once (no repeat)' : $w . ' weeks' }}</option>@endforeach</select></div>@endunless
                    <div class="mb-3"><label class="form-label small fw-semibold" for="c-meet">Class link (optional)</label><input type="url" class="form-control" id="c-meet" name="meet_url" value="{{ old('meet_url', ($class->link_source ?? '') === 'jitsi' ? '' : ($class->meet_url ?? '')) }}" placeholder="Leave empty for a free Jitsi room" aria-describedby="c-meet-h"><small id="c-meet-h" class="text-muted">Empty = a free, private <strong>Jitsi Meet</strong> room is made automatically (no time limit, students need no account). Or paste a Google Meet link. Students never see the link itself.</small></div>
                    <button class="btn btn-brand w-100" type="submit">{{ $class ? 'Save changes' : 'Schedule' }}</button>
                </div>
            </div>
        </div>
    </form>
</x-panel-page>
