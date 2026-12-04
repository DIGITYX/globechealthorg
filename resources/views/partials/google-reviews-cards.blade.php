@if($g && ($g['rating'] !== null || $g['reviews']))
<div class="gr-summary d-flex flex-wrap justify-content-center align-items-center gap-3 mb-4">
    <span class="gr-g" aria-hidden="true">G</span>
    @if($g['rating'] !== null)
    <span class="gr-score">{{ number_format($g['rating'], 1) }}</span>
    <span class="gr-stars" aria-label="{{ $g['rating'] }} out of 5 stars">@for($i = 1; $i <= 5; $i++)<i class="fa-{{ $g['rating'] >= $i - 0.25 ? 'solid fa-star' : ($g['rating'] >= $i - 0.75 ? 'solid fa-star-half-stroke' : 'regular fa-star') }}"></i>@endfor</span>
    @endif
    <span class="main-font">{{ number_format($g['count']) }} Google review{{ $g['count'] === 1 ? '' : 's' }}</span>
</div>
<div class="row g-3 justify-content-center">
    @foreach($g['reviews'] as $r)
    <div class="col-md-6 col-lg-4">
        <article class="gr-card h-100">
            <div class="d-flex align-items-center gap-2 mb-2">
                @if($r['photo'])<img src="{{ $r['photo'] }}" alt="" width="40" height="40" class="rounded-circle" loading="lazy" referrerpolicy="no-referrer">@else<span class="gr-avatar">{{ mb_strtoupper(mb_substr($r['author'], 0, 1)) }}</span>@endif
                <div class="min-w-0">
                    @if($r['author_url'])<a href="{{ $r['author_url'] }}" target="_blank" rel="noopener nofollow" class="gr-author">{{ $r['author'] }}</a>@else<span class="gr-author">{{ $r['author'] }}</span>@endif
                    <div class="small text-muted">{{ $r['when'] }}</div>
                </div>
            </div>
            <div class="gr-stars small mb-2" aria-label="{{ $r['rating'] }} out of 5 stars">@for($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= $r['rating'] ? 'solid' : 'regular' }} fa-star"></i>@endfor</div>
            @if($r['text'] !== '')
            <p class="gr-text main-font mb-2">{{ \Illuminate\Support\Str::limit($r['text'], 420) }}</p>
            @endif
            @if($r['review_url'])<a href="{{ $r['review_url'] }}" target="_blank" rel="noopener nofollow" class="small">Read on Google</a>@endif
        </article>
    </div>
    @endforeach
</div>
<p class="text-center small text-muted mt-3 mb-0">Reviews from Google. Google shows up to 5 reviews here; all reviews are on Google Maps.</p>
@endif
