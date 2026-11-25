{{-- Live Events & Webinars — navbar Media page, ported from the standalone
     "Globe Health – Live Events & Webinars" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → event cards: 16/10 photo on top, then the body with the maroon date
         tile floated top-right, kind tag, title, live countdown and the
         registration button

     Events are a CRUD list managed in Admin Panel → About Us → Media → live
     events & webinars: title, kind (Webinar / Workshop / …), start date & time,
     an optional photo and an optional registration link per card. Cards are
     shown in date order; the countdown runs to each start and a session that
     already started says so instead of counting down. --}}
@php($lePage = \App\Models\AboutUsContent::map('media-live-events-webinars'))
@php($leItems = collect($lePage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && trim((string) ($item['title'] ?? '')) !== '')
    ->map(function ($item) {
        $start = trim((string) ($item['date'] ?? ''));
        $ts = $start !== '' && strtotime($start) !== false ? strtotime($start) : null;
        return [
            'title' => trim((string) $item['title']),
            'type' => trim((string) ($item['type'] ?? '')),
            'url' => trim((string) ($item['url'] ?? '')),
            'image' => trim((string) ($item['image'] ?? '')),
            'ts' => $ts,
        ];
    })
    ->sortBy(fn ($item) => $item['ts'] ?? PHP_INT_MAX)
    ->values())

<x-DefaultLayout subheading="Live Events & Webinars">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the other Media pages. --}}
    <div class="le-tabs-wrap">
        <nav class="le-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $leKey => $leCfg)
            @php($leHref = $leCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $leHref !== '' ? $leHref : 'javascript:void(0)' }}"
               class="{{ $leKey === 'media-live-events-webinars' ? 'on' : '' }}"
               @if($leKey === 'media-live-events-webinars') aria-current="page" @endif>{{ $leCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="le-main">
        <h1 class="le-h1">Live Events &amp; Webinars</h1>
        <p class="le-sub">Register for live sessions. Countdown updates in real time.</p>

        @if($leItems->isNotEmpty())
        <div class="le-grid">
            @foreach($leItems as $leItem)
            @php($lePast = $leItem['ts'] !== null && $leItem['ts'] < time())
            <article class="le-card{{ $lePast ? ' is-past' : '' }}"
                     @if($leItem['ts'] !== null && !$lePast) data-start="{{ $leItem['ts'] * 1000 }}" @endif>
                @if($leItem['image'] !== '')
                <img class="le-photo" loading="lazy" src="{{ asset('storage/' . $leItem['image']) }}" alt="{{ $leItem['title'] }}">
                @else
                <span class="le-photo le-photo-empty" aria-hidden="true"><i class="bi bi-calendar-event"></i></span>
                @endif

                <div class="le-body">
                    <div class="le-when">
                        <b>{{ $leItem['ts'] !== null ? date('d', $leItem['ts']) : '--' }}</b>
                        <span>{{ $leItem['ts'] !== null ? strtoupper(date('M', $leItem['ts'])) : 'TBA' }}</span>
                        @if($leItem['ts'] !== null)
                        <small>{{ date('g:i A', $leItem['ts']) }}</small>
                        @endif
                    </div>

                    <div class="le-intro">
                        @if($leItem['ts'] !== null && !$lePast)
                        <span class="le-live" hidden>LIVE SOON</span>
                        @endif
                        <span class="le-type">{{ $leItem['type'] !== '' ? $leItem['type'] : 'Event' }}</span>
                        <h2 class="le-title">{{ $leItem['title'] }}</h2>
                    </div>

                    @if($leItem['ts'] !== null && !$lePast)
                    <div class="le-cd" aria-hidden="true">
                        <div><b>0</b>days</div>
                        <div><b>00</b>hrs</div>
                        <div><b>00</b>min</div>
                        <div><b>00</b>sec</div>
                    </div>
                    @endif

                    @if($lePast)
                    <span class="le-btn is-off">Event ended</span>
                    @elseif($leItem['url'] !== '')
                    <a class="le-btn" href="{{ $leItem['url'] }}" target="_blank" rel="noopener">
                        Register<i class="bi bi-box-arrow-up-right ms-2" aria-hidden="true"></i>
                    </a>
                    @else
                    <span class="le-btn is-off">Registration details soon</span>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="le-empty">
            No event has been scheduled yet. Sessions are added from Admin Panel &rarr; About Us &rarr; Media &rarr;
            live events &amp; webinars.
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .le-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .le-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .le-tabs a {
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

        .le-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .le-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .le-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .le-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .le-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Event cards (mock: .ev / .ec / .dt / .cd / .live) ── */
        .le-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 16px;
        }

        .le-card {
            background: #fff;
            border: 1px solid #e6d9a8;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            font-family: "Montserrat", serif;
        }

        .le-photo {
            aspect-ratio: 16/10;
            width: 100%;
            object-fit: cover;
            display: block;
            background: #f8eec8;
        }

        .le-photo-empty {
            display: grid;
            place-items: center;
            font-size: 38px;
            color: #7a0000;
            background: linear-gradient(135deg, #f8eec8, #f1dcd6);
        }

        .le-body {
            position: relative;
            padding: 14px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .le-when {
            position: absolute;
            top: 14px;
            right: 14px;
            text-align: center;
            background: #7a0000;
            color: #fff;
            border-radius: 8px;
            padding: 4px 10px;
            line-height: 1.1;
            margin-left: 8px;
            min-width: 62px;
        }

        .le-when b {
            display: block;
            font-size: 22px;
            font-weight: 700;
        }

        .le-when span {
            display: block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .04em;
        }

        .le-when small {
            display: block;
            font-size: 10px;
            opacity: .85;
            margin-top: 2px;
        }

        .le-intro {
            padding-right: 96px;
            margin-bottom: 10px;
        }

        .le-type {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            color: #7a0000;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .le-live {
            display: inline-block;
            color: #fff;
            background: #c0392b;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            margin-bottom: 4px;
            animation: le-pulse 1.4s infinite;
        }

        .le-live[hidden] {
            display: none;
        }

        .le-title {
            font-size: 17px;
            font-weight: 700;
            color: #2a1a1a;
            margin: 4px 0 0;
            overflow-wrap: anywhere;
        }

        .le-cd {
            display: flex;
            gap: 6px;
            margin: 0 0 12px;
            clear: both;
        }

        .le-cd div {
            flex: 1;
            text-align: center;
            background: #f8eec8;
            border-radius: 6px;
            padding: 5px 0;
            font-size: 11px;
            color: #2a1a1a;
        }

        .le-cd b {
            display: block;
            font-size: 19px;
            color: #7a0000;
            font-variant-numeric: tabular-nums;
        }

        .le-btn {
            align-self: flex-start;
            margin-top: auto;
            background: #7a0000;
            color: #fff;
            border: 1.5px solid #7a0000;
            padding: 9px 18px;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .le-btn:hover {
            background: #4a0000;
            color: #fff;
        }

        .le-btn:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .le-btn.is-off {
            background: none;
            color: #6c757d;
            border-color: #d8cdb8;
            cursor: default;
        }

        .le-card.is-past {
            opacity: .72;
        }

        .le-card.is-past .le-when {
            background: #8a7a6a;
        }

        .le-card.is-live .le-when {
            background: #c0392b;
        }

        .le-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @keyframes le-pulse {
            50% {
                opacity: .5;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .le-live {
                animation: none;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            var cards = Array.prototype.slice.call(document.querySelectorAll('.le-card[data-start]'));
            if (!cards.length) return;

            function pad(n) {
                return (n < 10 ? '0' : '') + n;
            }

            function tick() {
                var now = Date.now();

                cards.forEach(function (card) {
                    var start = parseInt(card.getAttribute('data-start'), 10);
                    if (!start) return;

                    var left = Math.max(0, Math.floor((start - now) / 1000));
                    var cells = card.querySelectorAll('.le-cd b');

                    if (cells.length === 4) {
                        cells[0].textContent = Math.floor(left / 86400);
                        cells[1].textContent = pad(Math.floor(left % 86400 / 3600));
                        cells[2].textContent = pad(Math.floor(left % 3600 / 60));
                        cells[3].textContent = pad(left % 60);
                    }

                    if (left === 0) {
                        card.classList.add('is-live');
                        var badge = card.querySelector('.le-live');
                        if (badge) badge.hidden = false;
                    }
                });
            }

            tick();
            window.setInterval(tick, 1000);
        })();
    </script>
    @endsection
</x-DefaultLayout>
