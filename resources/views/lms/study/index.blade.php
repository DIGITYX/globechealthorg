<x-panel-page title="Study material" :back="$actor['type'] === 'admin' ? route('admindashboard') : route('center-dashboard')" back-label="{{ $actor['type'] === 'admin' ? 'Admin panel' : 'Centre dashboard' }}">
    <div class="pp-card">
        <p class="small text-muted">
            @if($actor['type'] === 'admin')
                Every published learning course. Students see only the course they are admitted to (My Learning); study centres see only the courses their students are in. The material is never public.
            @else
                The study material of the courses your admitted students are in. Your students study the same material in their student portal (My Learning).
            @endif
        </p>
        @if($courses->isEmpty())
            <p class="mb-0">No course to show yet. Study material appears here once a student of your centre is admitted to a course.</p>
        @else
            @if($courses->count() > 8)
                <label class="visually-hidden" for="sm-filter">Find a course</label>
                <input type="search" id="sm-filter" class="form-control form-control-sm mb-2" placeholder="Find a course…" style="max-width:320px">
            @endif
            <div class="list-group" id="sm-list">
                @foreach($courses as $c)
                    @php($n = $counts[$c->id] ?? null)
                    <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-2" href="{{ route('study-material-course', $c->id) }}" data-title="{{ mb_strtolower($c->title . ' ' . $c->course_name) }}">
                        <span><strong>{{ $c->title }}</strong>@if($c->course_name !== $c->title)<br><small class="text-muted">{{ $c->course_name }}</small>@endif</span>
                        <span class="text-nowrap small">
                            {{ (int) ($n->lessons ?? 0) }} lessons
                            @if((int) ($n->material ?? 0) > 0)<span class="badge text-bg-success ms-1">{{ (int) $n->material }} full study notes</span>@endif
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    @if($languages)
        {{-- Regional languages. The count that matters is "checked": a translation
             nobody has read is not shown to a student, however many are made. --}}
        <div class="pp-card mt-3">
            <h2>Regional languages</h2>
            <p class="small text-muted">
                The study notes are translated on this server, offline and free. <strong>Nothing reaches a student until somebody who reads
                the language has read the unit and published it</strong> — open a unit, pick the language at the top of it, read it, then press
                "Publish for students". Machine translation of medical notes is a draft, not a finished book.
            </p>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>Language</th><th class="text-end">Translated</th><th class="text-end">Checked &amp; published</th><th class="text-end">Still to check</th><th class="text-end">Units with a term to fix</th></tr></thead>
                    <tbody>
                        @foreach($languages as $code => $l)
                            <tr>
                                <td>{{ $l['label'] }}</td>
                                <td class="text-end">{{ number_format($l['ready']) }} <span class="text-muted">/ {{ number_format($l['units']) }}</span></td>
                                <td class="text-end">{{ number_format($l['published']) }}</td>
                                <td class="text-end">{{ number_format(max(0, $l['ready'] - $l['published'])) }}</td>
                                <td class="text-end">{{ number_format($l['terms_lost']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    <script>
        (function () {
            var f = document.getElementById('sm-filter');
            if (!f) return;
            f.addEventListener('input', function () {
                var q = f.value.trim().toLowerCase();
                document.querySelectorAll('#sm-list > a').forEach(function (a) { a.style.display = !q || a.dataset.title.indexOf(q) !== -1 ? '' : 'none'; });
            });
        })();
    </script>
</x-panel-page>
