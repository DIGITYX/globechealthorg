{{-- Press & Media Coverage — navbar Media page, ported from the standalone
     "Globe Health – Press & Media Coverage" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → timeline: a maroon rail with one card per coverage item — 4/3 photo,
         publication pill, date/year, headline and the "Copy headline" action

     Coverage is a CRUD list managed in Admin Panel → About Us → Media →
     press & media coverage: headline, publication, date/year, an optional photo
     and an optional link to the article (which makes the headline clickable).
     Items are shown in the order the admin keeps them. --}}
@php($pcPage = \App\Models\AboutUsContent::map('media-press-media-coverage'))
@php($pcItems = collect($pcPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && trim((string) ($item['title'] ?? '')) !== '')
    ->map(fn ($item) => [
        'title' => trim((string) $item['title']),
        'outlet' => trim((string) ($item['outlet'] ?? '')),
        'date' => trim((string) ($item['date'] ?? '')),
        'url' => trim((string) ($item['url'] ?? '')),
        'image' => trim((string) ($item['image'] ?? '')),
    ])
    ->values())

<x-DefaultLayout subheading="Press & Media Coverage">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the other Media pages. --}}
    <div class="pc-tabs-wrap">
        <nav class="pc-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $pcKey => $pcCfg)
            @php($pcHref = $pcCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $pcHref !== '' ? $pcHref : 'javascript:void(0)' }}"
               class="{{ $pcKey === 'media-press-media-coverage' ? 'on' : '' }}"
               @if($pcKey === 'media-press-media-coverage') aria-current="page" @endif>{{ $pcCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="pc-main">
        <h1 class="pc-h1">Press &amp; Media Coverage</h1>
        <p class="pc-sub">Where the Council has been covered.</p>

        @if($pcItems->isNotEmpty())
        <div class="pc-timeline">
            @foreach($pcItems as $pcItem)
            <article class="pc-item">
                @if($pcItem['image'] !== '')
                <img class="pc-photo" loading="lazy" src="{{ asset('storage/' . $pcItem['image']) }}" alt="">
                @else
                <span class="pc-photo pc-photo-empty" aria-hidden="true"><i class="bi bi-newspaper"></i></span>
                @endif

                <div class="pc-body">
                    <div class="pc-meta">
                        @if($pcItem['outlet'] !== '')
                        <span class="pc-outlet">{{ $pcItem['outlet'] }}</span>
                        @endif
                        @if($pcItem['date'] !== '')
                        <small class="pc-date">{{ $pcItem['date'] }}</small>
                        @endif
                    </div>

                    <h2 class="pc-headline">
                        @if($pcItem['url'] !== '')
                        <a href="{{ $pcItem['url'] }}" target="_blank" rel="noopener">{{ $pcItem['title'] }}</a>
                        @else
                        {{ $pcItem['title'] }}
                        @endif
                    </h2>

                    <button type="button" class="pc-copy" data-copy="{{ $pcItem['title'] }}"
                            data-label="Copy headline">Copy headline</button>
                </div>
            </article>
            @endforeach
        </div>
        @else
        <div class="pc-empty">
            No coverage has been added yet. Articles are added from Admin Panel &rarr; About Us &rarr; Media &rarr;
            press &amp; media coverage.
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .pc-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .pc-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .pc-tabs a {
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

        .pc-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .pc-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .pc-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .pc-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .pc-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Timeline (mock: .tl / .pr / .out) ── */
        .pc-timeline {
            border-left: 3px solid #7a0000;
            margin-left: 8px;
            padding-left: 20px;
            display: grid;
            gap: 16px;
        }

        .pc-item {
            position: relative;
            display: grid;
            grid-template-columns: 140px 1fr;
            gap: 14px;
            background: #fff;
            border: 1px solid #e6d9a8;
            border-radius: 8px;
            padding: 12px;
            font-family: "Montserrat", serif;
        }

        .pc-item:before {
            content: "";
            position: absolute;
            left: -29px;
            top: 20px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #7a0000;
        }

        .pc-photo {
            aspect-ratio: 4/3;
            width: 100%;
            object-fit: cover;
            display: block;
            border-radius: 6px;
            background: #f8eec8;
        }

        .pc-photo-empty {
            display: grid;
            place-items: center;
            font-size: 30px;
            color: #7a0000;
            background: linear-gradient(135deg, #f8eec8, #f1dcd6);
        }

        .pc-body {
            min-width: 0;
        }

        .pc-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pc-outlet {
            display: inline-block;
            background: #f8eec8;
            color: #7a0000;
            font-weight: 700;
            font-size: 12px;
            padding: 2px 9px;
            border-radius: 4px;
        }

        .pc-date {
            color: #6c757d;
            font-size: 12px;
        }

        .pc-headline {
            margin: 6px 0;
            font-size: 20px;
            font-weight: 700;
            color: #2a1a1a;
            overflow-wrap: anywhere;
        }

        .pc-headline a {
            color: inherit;
            text-decoration: none;
        }

        .pc-headline a:hover {
            color: #7a0000;
            text-decoration: underline;
        }

        .pc-headline a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .pc-copy {
            background: none;
            color: #7a0000;
            border: 1.5px solid #7a0000;
            padding: 6px 14px;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .pc-copy:hover {
            background: #7a0000;
            color: #fff;
        }

        .pc-copy:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .pc-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @media (max-width: 640px) {
            .pc-item {
                grid-template-columns: 1fr;
            }

            .pc-headline {
                font-size: 18px;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            function fallbackCopy(text) {
                var area = document.createElement('textarea');
                area.value = text;
                area.setAttribute('readonly', '');
                area.style.position = 'absolute';
                area.style.left = '-9999px';
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy');
                } catch (e) {
                    /* nothing else we can do */
                }
                document.body.removeChild(area);
            }

            document.querySelectorAll('.pc-copy').forEach(function (button) {
                button.addEventListener('click', function () {
                    var text = button.getAttribute('data-copy') || '';
                    var label = button.getAttribute('data-label') || 'Copy headline';

                    var done = function () {
                        button.textContent = 'Copied';
                        window.setTimeout(function () {
                            button.textContent = label;
                        }, 2000);
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done).catch(function () {
                            fallbackCopy(text);
                            done();
                        });
                    } else {
                        fallbackCopy(text);
                        done();
                    }
                });
            });
        })();
    </script>
    @endsection
</x-DefaultLayout>
