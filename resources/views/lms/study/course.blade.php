<x-panel-page :title="$course->title" :back="route('study-material')" back-label="Study material">
    <x-lms-material-style />
    <style>
        .sm-wrap { display: grid; grid-template-columns: 300px 1fr; gap: 16px; align-items: start; }
        .sm-nav { position: sticky; top: 12px; max-height: calc(100vh - 40px); overflow: auto; }
        .sm-nav .sm-mod { font-weight: 700; font-size: 14px; margin: 10px 0 4px; color: {{ brand('primary', '#7A0202') }}; }
        .sm-nav a { display: block; font-size: 14px; padding: 4px 8px; border-radius: 6px; color: #2b1a1a; text-decoration: none; }
        .sm-nav a:hover, .sm-nav a:focus-visible { background: {{ brand('primary', '#7A0202') }}12; }
        .sm-nav a[aria-current="page"] { background: {{ brand('primary', '#7A0202') }}; color: #fff; }
        .sm-plain { font-size: 16px; line-height: 1.75; max-width: 80ch; }
        .sm-body { user-select: none; -webkit-user-select: none; }
        @media (max-width: 991.98px) { .sm-wrap { grid-template-columns: 1fr; } .sm-nav { position: static; max-height: 300px; } }
    </style>
    <div class="sm-wrap">
        <nav class="pp-card sm-nav" aria-label="Lessons">
            @foreach($modules as $m)
                @if(($byModule[$m->id] ?? collect())->isNotEmpty())
                    <div class="sm-mod">{{ $m->title }}</div>
                    @foreach($byModule[$m->id] as $l)
                        <a href="{{ route('study-material-lesson', [$course->id, $l->id]) }}" @if($l->id === $current->id) aria-current="page" @endif>
                            @if($l->material_id)<i class="bi bi-journal-text me-1" aria-hidden="true"></i>@elseif($l->type === 'video')<i class="bi bi-play-circle me-1" aria-hidden="true"></i>@else<i class="bi bi-file-text me-1" aria-hidden="true"></i>@endif{{ $l->title }}
                        </a>
                    @endforeach
                @endif
            @endforeach
        </nav>
        <article class="pp-card sm-body" aria-labelledby="sm-title">
            <h2 id="sm-title" class="h4 mb-1">{{ $current->title }}</h2>
            <p class="small text-muted">{{ $modules->firstWhere('id', $current->lms_module_id)->title ?? '' }}@if($current->duration_min) · about {{ $current->duration_min }} min read @endif</p>
            @if($current->type === 'video' && $current->youtube_id)
                <div class="ratio ratio-16x9 mb-3"><iframe src="https://www.youtube-nocookie.com/embed/{{ $current->youtube_id }}" title="{{ $current->title }}" allowfullscreen loading="lazy"></iframe></div>
            @endif
            @if($current->type === 'link' && $current->url)
                <p><a href="{{ $current->url }}" target="_blank" rel="noopener">Open the link <i class="bi bi-box-arrow-up-right"></i></a></p>
            @endif
            @if($current->material_id)
                <x-lms-lecture :lesson="$current" :course-id="$course->id" route="study-material" />
                {!! \App\Support\LmsMaterials::html($current->body) !!}
            @elseif(trim((string) $current->body) !== '')
                <div class="sm-plain">@foreach(preg_split("/\R{2,}/", trim((string) $current->body)) as $para)<p>{!! nl2br(e($para)) !!}</p>@endforeach</div>
            @endif
            <div class="d-flex justify-content-between mt-4 gap-2">
                @if($prev)<a class="btn btn-outline-secondary btn-sm" href="{{ route('study-material-lesson', [$course->id, $prev->id]) }}"><i class="bi bi-arrow-left me-1"></i>{{ \Illuminate\Support\Str::limit($prev->title, 40) }}</a>@else<span></span>@endif
                @if($next)<a class="btn btn-brand btn-sm" href="{{ route('study-material-lesson', [$course->id, $next->id]) }}">{{ \Illuminate\Support\Str::limit($next->title, 40) }}<i class="bi bi-arrow-right ms-1"></i></a>@endif
            </div>
        </article>
    </div>
</x-panel-page>
