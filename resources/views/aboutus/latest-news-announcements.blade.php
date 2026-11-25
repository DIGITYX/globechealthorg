{{-- Latest News & Announcements — navbar Media page, ported from the
     standalone "Globe Health – Latest News & Announcements" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → scrolling headline strip
       → newest announcement as the lead story + the rest as cards

     The list is NOT edited here: it is the notifications the admin adds from
     Admin Panel → Home → latest notifications (notification text, "new badge
     until" date, active status), which also feed the landing page strip. Open
     the same entries from the admin Media submenu → Latest News & Announcements.
     $news is passed by AboutUsController::MediaLatestNewsAnnouncements(). --}}
<x-DefaultLayout subheading="Latest News & Announcements">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the other Media pages. --}}
    <div class="ln-tabs-wrap">
        <nav class="ln-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $lnKey => $lnCfg)
            @php($lnHref = $lnCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $lnHref !== '' ? $lnHref : 'javascript:void(0)' }}"
               class="{{ $lnKey === 'media-latest-news-announcements' ? 'on' : '' }}"
               @if($lnKey === 'media-latest-news-announcements') aria-current="page" @endif>{{ $lnCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="ln-main">
        <h1 class="ln-h1">Latest News &amp; Announcements</h1>
        <p class="ln-sub">Official announcements from the Council.</p>

        @if($news->isEmpty())
        <div class="ln-empty">
            <i class="bi bi-megaphone me-2"></i>No news has been announced yet. Announcements are added from
            Admin Panel &rarr; Home &rarr; latest notifications.
        </div>
        @else
        @if($news->count() > 1)
        <div class="ln-tick" aria-label="Latest headlines">
            <div class="ln-tick-track">
                @foreach($news as $lnItem)
                <span>{{ \Illuminate\Support\Str::limit(strip_tags($lnItem->news_content), 110) }}</span>
                <i aria-hidden="true">&bull;</i>
                @endforeach
            </div>
        </div>
        @endif

        @php($lnLead = $news->first())
        <div class="ln-hero">
            <article class="ln-big">
                <span class="ln-big-mark" aria-hidden="true">G</span>
                <span class="ln-tag">Announcement</span>@if($lnLead->is_new)<span class="ln-new">NEW</span>@endif
                <h2 class="ln-big-title">{{ $lnLead->news_content }}</h2>
                <p class="ln-big-date">
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>{{ $lnLead->created_at?->format('d M Y') }}
                </p>
            </article>

            <div class="ln-list">
                @foreach($news->skip(1) as $lnItem)
                <article class="ln-card">
                    <span class="ln-tag">Announcement</span>@if($lnItem->is_new)<span class="ln-new">NEW</span>@endif
                    <p class="ln-card-text">{{ \Illuminate\Support\Str::limit(strip_tags($lnItem->news_content), 240) }}</p>
                    <small class="ln-card-date">{{ $lnItem->created_at?->format('d M Y') }}</small>
                </article>
                @endforeach
            </div>
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .ln-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .ln-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .ln-tabs a {
            white-space: nowrap;
            text-decoration: none;
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 16px;
            border: 1px solid #e6d9a8;
            background: #fffdf6;
        }

        .ln-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .ln-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .ln-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .ln-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .ln-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Headline ticker (mock: .tick) ── */
        .ln-tick {
            background: #7a0000;
            color: #fff;
            border-radius: 6px;
            overflow: hidden;
            white-space: nowrap;
            margin-bottom: 18px;
            font-size: 14px;
            font-family: "Montserrat", serif;
        }

        .ln-tick-track {
            display: inline-block;
            padding: 8px 0 8px 100%;
            animation: ln-tick 30s linear infinite;
        }

        .ln-tick-track span {
            padding-right: 14px;
        }

        .ln-tick-track i {
            font-style: normal;
            opacity: .7;
            padding-right: 14px;
        }

        .ln-tick:hover .ln-tick-track {
            animation-play-state: paused;
        }

        @keyframes ln-tick {
            to {
                transform: translateX(-100%);
            }
        }

        /* ── Lead story + list (mock: .hero / .big / .nl) ── */
        .ln-hero {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 18px;
            align-items: start;
        }

        .ln-big {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            color: #fff;
            background: linear-gradient(135deg, #7a0000, #a63a1a);
            padding: 22px;
            min-height: 260px;
            display: flex;
            flex-direction: column;
        }

        .ln-big-mark {
            position: absolute;
            right: -10px;
            bottom: -30px;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: 190px;
            line-height: 1;
            color: #fff;
            opacity: .12;
            pointer-events: none;
        }

        .ln-big .ln-tag {
            color: #f8eec8;
        }

        .ln-big-title {
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(19px, 2.4vw, 26px);
            line-height: 1.35;
            margin: 6px 0 14px;
            overflow-wrap: anywhere;
        }

        .ln-big-date {
            margin: auto 0 0;
            font-size: 13px;
            opacity: .85;
        }

        .ln-list {
            display: grid;
            gap: 10px;
        }

        .ln-card {
            background: #fff;
            border: 1px solid #e6d9a8;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .ln-card-text {
            margin: 4px 0 6px;
            font-family: "Montserrat", serif;
            font-size: 14px;
            color: #2a1a1a;
            overflow-wrap: anywhere;
        }

        .ln-card-date {
            color: #6c757d;
            font-size: 12px;
        }

        /* ── Shared bits (mock: .tag / .nw / .empty) ── */
        .ln-tag {
            font-family: "Montserrat", serif;
            font-size: 12px;
            font-weight: 700;
            color: #7a0000;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .ln-new {
            background: #e8a200;
            color: #000;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 3px;
            margin-left: 6px;
            vertical-align: middle;
        }

        .ln-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @media (max-width: 760px) {
            .ln-hero {
                grid-template-columns: 1fr;
            }

            .ln-big {
                min-height: 200px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ln-tick-track {
                animation: none;
                padding-left: 12px;
                white-space: normal;
            }
        }
    </style>
    @endsection
</x-DefaultLayout>
