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
        .sm-langs { display: flex; flex-wrap: wrap; gap: 6px; margin: 0 0 12px; }
        .sm-langs a { font-size: 13px; font-weight: 700; padding: 4px 12px; border-radius: 999px; text-decoration: none;
            border: 1px solid rgba({{ brand_rgb('primary', '122,2,2') }},.25); color: {{ brand('primary', '#7A0202') }}; }
        .sm-langs a[aria-current="page"] { background: {{ brand('primary', '#7A0202') }}; color: #fff; border-color: transparent; }
        .sm-langs .sm-unchecked::after { content: " • not checked"; font-weight: 500; opacity: .75; }
        .sm-langs .sm-stale::after { content: " • being replaced"; font-weight: 500; opacity: .6; }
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
                @if($translations)
                    {{-- Which language this unit can be read in. The admin sees the
                         ones still to be checked too, marked as such. --}}
                    <nav class="sm-langs" aria-label="Language">
                        <a href="{{ route('study-material-lesson', [$course->id, $current->id]) }}" @if(!$lang) aria-current="page" @endif>English</a>
                        @foreach($translations as $code => $row)
                            @php($row_current = \App\Support\LmsTranslate::isCurrent($row))
                            <a class="{{ $row->is_published ? '' : ($row_current ? 'sm-unchecked' : 'sm-stale') }}"
                               href="{{ route('study-material-lesson', [$course->id, $current->id]) }}?lang={{ $code }}"
                               @if($lang === $code) aria-current="page" @endif>{{ \App\Support\LmsTranslate::LANGS[$code] }}</a>
                        @endforeach
                    </nav>
                @endif
                @if($translation)
                    @php($current_engine = \App\Support\LmsTranslate::isCurrent($translation))
                    @if($actor['type'] === 'admin')
                        <div class="alert {{ $translation->is_published ? 'alert-success' : ($current_engine ? 'alert-warning' : 'alert-secondary') }} small py-2">
                            <div class="d-flex flex-wrap align-items-center gap-2 justify-content-between">
                                <div>
                                    @if($translation->is_published)
                                        <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                        <strong>Students can read this.</strong>
                                        Checked by {{ $translation->checked_by }}@if($translation->checked_at) on {{ \Illuminate\Support\Carbon::parse($translation->checked_at)->timezone('Asia/Kolkata')->format('d M Y') }}@endif.
                                    @elseif($current_engine)
                                        <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
                                        <strong>Not checked yet — students cannot see this.</strong>
                                        Made by the offline translator, so read it before publishing.
                                    @else
                                        <i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>
                                        <strong>An older translation, being replaced.</strong>
                                        A better translator is working through the units; wait for the new version rather than check this one.
                                    @endif
                                    @if($translation->terms_lost)
                                        <br><i class="bi bi-dot" aria-hidden="true"></i>{{ $translation->terms_lost }} healthcare term{{ $translation->terms_lost == 1 ? '' : 's' }} came back in the wrong letters somewhere in this unit — look for odd words such as "জিএক্স".
                                    @endif
                                </div>
                                @if($current_engine || $translation->is_published)
                                <form method="POST" action="{{ route('study-material-translation-publish', [$course->id, $current->id, $lang]) }}"
                                      onsubmit="return confirm('{{ $translation->is_published ? 'Withdraw this translation from students?' : 'You have read this translation and it is fit for students?' }}')">
                                    @csrf
                                    <input type="hidden" name="action" value="{{ $translation->is_published ? 'withdraw' : 'publish' }}">
                                    <button class="btn btn-sm {{ $translation->is_published ? 'btn-outline-secondary' : 'btn-brand' }}" type="submit">
                                        {{ $translation->is_published ? 'Withdraw' : 'Publish for students' }}
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @endif
                    <h3 class="h5 mb-3">{{ $translation->title }}</h3>
                    {!! \App\Support\LmsMaterials::html($translation->body) !!}
                @else
                <x-lms-lecture :lesson="$current" :course-id="$course->id" route="study-material" />
                {!! \App\Support\LmsMaterials::html($current->body) !!}
                @endif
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
