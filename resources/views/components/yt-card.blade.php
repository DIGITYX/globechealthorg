{{-- One YouTube story card. The player opens in <x-yt-player /> only when pressed. --}}
@props(['v'])
@php
    $label = \App\Support\YoutubeChannel::CATEGORIES[$v['category']] ?? '';
    $views = $v['views'] ? ($v['views'] >= 1000 ? rtrim(rtrim(number_format($v['views'] / 1000, 1), '0'), '.') . 'K' : $v['views']) . ' views' : null;
@endphp
<article class="ytc" data-cat="{{ $v['category'] }}" data-text="{{ \Illuminate\Support\Str::lower($v['title']) }}">
    @if($v['id'])
    <button type="button" class="ytc-thumb js-yt-play" data-yt="{{ $v['id'] }}" data-short="{{ $v['short'] ? 1 : 0 }}" data-title="{{ $v['title'] }}" data-url="{{ $v['url'] }}" aria-label="Play video: {{ $v['title'] }}">
    @else
    <a class="ytc-thumb" href="{{ $v['url'] }}" target="_blank" rel="noopener" aria-label="Watch on YouTube: {{ $v['title'] }}">
    @endif
        <img src="{{ $v['thumb'] }}" alt="" loading="lazy" decoding="async" width="320" height="180">
        <span class="ytc-play" aria-hidden="true"><svg viewBox="0 0 68 48" width="54" height="38"><path d="M66.5 7.7a8.5 8.5 0 0 0-6-6C55.3.3 34 .3 34 .3s-21.3 0-26.5 1.4a8.5 8.5 0 0 0-6 6C.1 13 .1 24 .1 24s0 11 1.4 16.3a8.5 8.5 0 0 0 6 6C12.7 47.7 34 47.7 34 47.7s21.3 0 26.5-1.4a8.5 8.5 0 0 0 6-6C67.9 35 67.9 24 67.9 24s0-11-1.4-16.3z" fill="#e21b1b"/><path d="M45 24 27 14v20z" fill="#fff"/></svg></span>
        @if($v['short'])<span class="ytc-badge ytc-short">Short</span>@elseif($v['duration'])<span class="ytc-badge">{{ $v['duration'] }}</span>@endif
    @if($v['id'])</button>@else</a>@endif
    <div class="ytc-body">
        @if($label)<span class="ytc-cat">{{ $label }}</span>@endif
        <h3 class="ytc-title" title="{{ $v['title'] }}">{{ $v['title'] }}</h3>
        <p class="ytc-meta">@if($v['date'])<time datetime="{{ $v['date']->toDateString() }}">{{ $v['date']->format('d M Y') }}</time>@endif @if($views)<span aria-hidden="true">·</span> {{ $views }}@endif</p>
    </div>
</article>
@once
<style>
    .ytc { display: flex; flex-direction: column; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 6px 18px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .08); border: 1px solid #f0e3c4; transition: transform .2s ease, box-shadow .2s ease; height: 100%; }
    .ytc:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .14); }
    .ytc-thumb { position: relative; display: block; width: 100%; aspect-ratio: 16 / 9; padding: 0; border: 0; background: #2b1a1a; cursor: pointer; overflow: hidden; }
    .ytc-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .35s ease, filter .35s ease; }
    .ytc:hover .ytc-thumb img { transform: scale(1.05); filter: brightness(.85); }
    .ytc-play { position: absolute; inset: 0; display: grid; place-items: center; opacity: .92; transition: transform .2s ease; }
    .ytc:hover .ytc-play { transform: scale(1.1); }
    .ytc-badge { position: absolute; right: 8px; bottom: 8px; background: rgba(0, 0, 0, .78); color: #fff; font: 600 11.5px/1 Montserrat, sans-serif; padding: 4px 6px; border-radius: 5px; }
    .ytc-short { background: #e21b1b; }
    .ytc-thumb:focus-visible { outline: 3px solid {{ brand('accent', '#FBD13A') }}; outline-offset: -3px; }
    .ytc-body { padding: 12px 14px 14px; display: flex; flex-direction: column; gap: 4px; flex: 1; }
    .ytc-cat { align-self: flex-start; font: 700 10.5px/1 Montserrat, sans-serif; letter-spacing: .3px; text-transform: uppercase; color: {{ brand('primary', '#7a0202') }}; background: {{ brand('soft', '#F9EFC8') }}; padding: 4px 8px; border-radius: 20px; }
    .ytc-title { font: 700 14px/1.35 Montserrat, sans-serif; color: #2b1a1a; margin: 4px 0 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em; }
    .ytc-meta { font: 500 12px/1.3 Montserrat, sans-serif; color: #7b6a5a; margin: auto 0 0; padding-top: 4px; }
    @media (prefers-reduced-motion: reduce) { .ytc, .ytc-thumb img, .ytc-play { transition: none; } .ytc:hover { transform: none; } }
</style>
@endonce
