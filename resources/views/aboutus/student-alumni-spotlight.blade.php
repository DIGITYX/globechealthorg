{{-- Student & Alumni Spotlight — navbar Media page, ported 1:1 from the
     standalone "Globe Health – Student & Alumni Spotlight" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → swipeable rail of profile cards (scroll-snap), each card showing the
         person's photo, name, position/company/location and their message.

     Cards are a CRUD list managed in Admin Panel → About Us → Media →
     student & alumni spotlight: one photo, one name, one
     location/company/position line and one message per card. Rows saved before
     the list existed live in `images` and are still shown. --}}
@php($saPage = \App\Models\AboutUsContent::map('media-student-alumni-spotlight'))
@php($saItems = collect($saPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && !empty($item['image']))
    ->map(fn ($item) => [
        'title' => trim((string) ($item['title'] ?? '')),
        'subtitle' => trim((string) ($item['subtitle'] ?? '')),
        'body' => trim((string) ($item['body'] ?? '')),
        'image' => $item['image'],
    ])
    ->values())
@php($saItems = $saItems->isNotEmpty()
    ? $saItems
    : collect($saPage['link']['images'] ?? [])
        ->filter(fn ($path) => is_string($path) && !\Illuminate\Support\Str::endsWith(strtolower($path), '.mp4'))
        ->map(fn ($path) => ['title' => '', 'subtitle' => '', 'body' => '', 'image' => $path])
        ->values())

<x-DefaultLayout subheading="Student & Alumni Spotlight">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the galleries. --}}
    <div class="sa-tabs-wrap">
        <nav class="sa-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $saKey => $saCfg)
            @php($saHref = $saCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $saHref !== '' ? $saHref : 'javascript:void(0)' }}"
               class="{{ $saKey === 'media-student-alumni-spotlight' ? 'on' : '' }}"
               @if($saKey === 'media-student-alumni-spotlight') aria-current="page" @endif>{{ $saCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="sa-main">
        <h1 class="sa-h1">Student &amp; Alumni Spotlight</h1>
        <p class="sa-sub">Swipe to meet our students and alumni.</p>

        @if($saItems->isNotEmpty())
        <div class="sa-rail" tabindex="0" role="list" aria-label="Student and alumni profiles">
            @foreach($saItems as $saItem)
            @php($saName = $saItem['title'] !== '' ? $saItem['title'] : 'Our student')
            <article class="sa-card" role="listitem">
                <img class="sa-photo" loading="lazy" src="{{ asset('storage/' . $saItem['image']) }}" alt="{{ $saName }}">
                <div class="sa-body">
                    <h3 class="sa-name">{{ $saName }}</h3>
                    @if($saItem['subtitle'] !== '')
                    <span class="sa-tag">{{ $saItem['subtitle'] }}</span>
                    @endif
                    @if($saItem['body'] !== '')
                    <q class="sa-quote">{{ $saItem['body'] }}</q>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="sa-empty">
            No spotlight profile has been added yet. Add them from Admin Panel &rarr; About Us &rarr; Media &rarr; student &amp; alumni spotlight.
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .sa-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .sa-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .sa-tabs a {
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

        .sa-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .sa-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .sa-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .sa-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .sa-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Profile rail (mock: .rail / .pf) — horizontal, snap per card. ── */
        .sa-rail {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding-bottom: 12px;
            scrollbar-width: thin;
        }

        .sa-rail:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .sa-card {
            flex: 0 0 min(300px, 82%);
            scroll-snap-align: start;
            background: #fff;
            border: 1px solid #f1e8d2;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(122, 2, 2, .06);
        }

        .sa-photo {
            display: block;
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            background: #f8eec8;
        }

        .sa-body {
            padding: 14px;
        }

        .sa-name {
            margin: 0;
            font-family: "Montserrat", serif;
            font-size: 17px;
            font-weight: 700;
            color: #2a1a1a;
        }

        .sa-tag {
            display: block;
            margin-top: 2px;
            font-family: "Montserrat", serif;
            font-size: 12px;
            font-weight: 700;
            color: #7a0000;
        }

        .sa-quote {
            display: block;
            margin-top: 6px;
            font-family: "Montserrat", serif;
            font-size: 14px;
            font-style: italic;
            line-height: 1.5;
            color: #2a1a1a;
        }

        .sa-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }
    </style>
    @endsection
</x-DefaultLayout>
