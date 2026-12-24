@props(['lesson', 'courseId', 'route' => 'learn'])
{{-- AI lecture (video + audio) and notes PDF for a study-material lesson. $route: 'learn' (students) or 'study-material' (admin / centre). --}}
@php
    $mat = $lesson->material_id ? \Illuminate\Support\Facades\DB::table('lms_materials')->where('id', $lesson->material_id)->first() : null;
    $files = \App\Support\LmsMedia::files($mat);
    $u = fn ($kind) => route($route . '-lecture', [$courseId, $lesson->id, $kind]);
    $pdf = route($route === 'learn' ? 'learn-notes-pdf' : 'study-material-pdf', [$courseId, $lesson->id]);
    $mins = $mat && $mat->audio_sec ? max(1, (int) round($mat->audio_sec / 60)) : null;
@endphp
@if($mat)
<section class="lm-lecture" aria-label="Lecture and downloads">
    @if(isset($files['video']))
        <div class="lm-lec-tabs" role="tablist">
            <button type="button" role="tab" class="active" aria-selected="true" data-lec="video"><i class="bi bi-play-btn me-1" aria-hidden="true"></i>Watch lecture</button>
            <button type="button" role="tab" aria-selected="false" data-lec="audio"><i class="bi bi-headphones me-1" aria-hidden="true"></i>Listen (audio)</button>
            <a href="{{ $pdf }}" target="_blank" rel="noopener" class="lm-lec-pdf"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Notes PDF</a>
        </div>
        <div class="lm-lec-pane" data-pane="video">
            <video controls preload="none" playsinline controlsList="nodownload" oncontextmenu="return false" poster="{{ $u('poster') }}" style="width:100%;border-radius:10px;background:#000;aspect-ratio:16/9">
                <source src="{{ $u('video') }}" type="video/mp4">
            </video>
        </div>
        <div class="lm-lec-pane" data-pane="audio" hidden>
            <audio controls preload="none" controlsList="nodownload" oncontextmenu="return false" style="width:100%"><source src="{{ $u('audio') }}" type="audio/mpeg"></audio>
            <div class="small text-muted mt-1">Tip: listen while travelling or revising. Speed can be changed in the player menu.</div>
        </div>
        <div class="small text-muted mt-2"><i class="bi bi-robot me-1" aria-hidden="true"></i>AI-narrated lecture{{ $mins ? ' · about ' . $mins . ' min' : '' }}. It reads these notes aloud; the written notes below are the full reference.</div>
    @else
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <span class="small text-muted"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>The AI video and audio lecture for this unit is being prepared and will appear here automatically.</span>
            <a href="{{ $pdf }}" target="_blank" rel="noopener" class="lm-lec-pdf"><i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i>Notes PDF</a>
        </div>
    @endif
</section>
@once
<style>
    .lm-lecture { border: 1px solid #ecdede; border-radius: 12px; padding: 12px; margin: 0 0 18px; background: #fffdfb; }
    .lm-lec-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .lm-lec-tabs button, .lm-lec-pdf { border: 1px solid #e0caca; background: #fff; color: #5a0101; border-radius: 999px; padding: 5px 14px; font-size: 14px; font-weight: 600; text-decoration: none; }
    .lm-lec-tabs button.active { background: {{ brand('primary', '#7A0202') }}; border-color: {{ brand('primary', '#7A0202') }}; color: #fff; }
    .lm-lec-pdf { margin-left: auto; }
    .lm-lec-tabs button:focus-visible, .lm-lec-pdf:focus-visible { outline: 3px solid {{ brand('accent', '#FBD13A') }}; outline-offset: 2px; }
    .lm-body .lm-india { background: #e8f5e9; border-left: 5px solid #2e7d32; border-radius: 6px; padding: .75em 1em; margin: 1em 0; }
    .lm-body .lm-india-tag { color: #2e7d32; margin-right: .25em; }
</style>
<script>
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.lm-lec-tabs button[data-lec]');
        if (!b) return;
        var box = b.closest('.lm-lecture');
        box.querySelectorAll('.lm-lec-tabs button').forEach(function (x) { var on = x === b; x.classList.toggle('active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); });
        box.querySelectorAll('.lm-lec-pane').forEach(function (p) {
            var show = p.dataset.pane === b.dataset.lec;
            p.hidden = !show;
            if (!show) p.querySelectorAll('video,audio').forEach(function (m) { m.pause(); });
        });
    });
</script>
@endonce
@endif
