{{-- Publications & Research Papers — navbar Media page, ported from the
     standalone "Globe Health – Publications & Research Papers" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → shelf of paper covers (gradient cover with the title, a soft spine,
         the publishing cell/year line underneath and "Copy citation")

     Papers are a CRUD list managed in Admin Panel → About Us → Media →
     publications & research papers: title, publishing cell/year and an optional
     link (which makes the cover clickable). Cover colours and icons cycle by
     position, as in the mock. --}}
@php($pbPage = \App\Models\AboutUsContent::map('media-publications-research-papers'))
@php($pbItems = collect($pbPage['link']['items'] ?? [])
    ->filter(fn ($item) => is_array($item) && trim((string) ($item['title'] ?? '')) !== '')
    ->map(fn ($item) => [
        'title' => trim((string) $item['title']),
        'source' => trim((string) ($item['subtitle'] ?? '')),
        'url' => trim((string) ($item['url'] ?? '')),
        'image' => trim((string) ($item['image'] ?? '')),
    ])
    ->values())
@php($pbCovers = [
    ['#7a0000', '#a63a1a'],
    ['#b8860b', '#8a4b00'],
    ['#2f6f5e', '#1f5f7a'],
    ['#3a4f7a', '#6b2d6b'],
])
@php($pbIcons = ['bi-journal-richtext', 'bi-file-earmark-medical', 'bi-clipboard2-pulse', 'bi-mortarboard'])

<x-DefaultLayout subheading="Publications & Research Papers">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the other Media pages. --}}
    <div class="pb-tabs-wrap">
        <nav class="pb-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $pbKey => $pbCfg)
            @php($pbHref = $pbCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $pbHref !== '' ? $pbHref : 'javascript:void(0)' }}"
               class="{{ $pbKey === 'media-publications-research-papers' ? 'on' : '' }}"
               @if($pbKey === 'media-publications-research-papers') aria-current="page" @endif>{{ $pbCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="pb-main">
        <h1 class="pb-h1">Publications &amp; Research Papers</h1>
        <p class="pb-sub">Papers and reports from the Council.</p>

        @if($pbItems->isNotEmpty())
        <div class="pb-shelf">
            @foreach($pbItems as $pbItem)
            @php($pbCover = $pbCovers[$loop->index % count($pbCovers)])
            @php($pbIcon = $pbIcons[$loop->index % count($pbIcons)])
            @php($pbIsLink = $pbItem['url'] !== '')
            <article class="pb-item">
                @if($pbItem['image'] !== '')
                <{{ $pbIsLink ? 'a' : 'div' }} class="pb-cover pb-cover-photo"
                   @if($pbIsLink) href="{{ $pbItem['url'] }}" target="_blank" rel="noopener" aria-label="Open {{ $pbItem['title'] }}" @endif>
                    <img src="{{ asset('storage/' . $pbItem['image']) }}" alt="{{ $pbItem['title'] }}" loading="lazy">
                </{{ $pbIsLink ? 'a' : 'div' }}>
                @else
                <{{ $pbIsLink ? 'a' : 'div' }} class="pb-cover"
                   @if($pbIsLink) href="{{ $pbItem['url'] }}" target="_blank" rel="noopener" aria-label="Open {{ $pbItem['title'] }}" @endif
                   style="background:linear-gradient(160deg, {{ $pbCover[0] }}, {{ $pbCover[1] }});">
                    <i class="bi {{ $pbIcon }} pb-icon" aria-hidden="true"></i>
                    <span class="pb-title">{{ $pbItem['title'] }}</span>
                </{{ $pbIsLink ? 'a' : 'div' }}>
                @endif

                @if($pbItem['source'] !== '')
                <p class="pb-source">{{ $pbItem['source'] }}</p>
                @endif

                <button type="button" class="pb-copy"
                        data-copy="{{ $pbItem['title'] }}{{ $pbItem['source'] !== '' ? ' - ' . $pbItem['source'] : '' }}"
                        data-label="Copy citation">Copy citation</button>
            </article>
            @endforeach
        </div>
        @else
        <div class="pb-empty">
            No paper has been published yet. Papers are added from Admin Panel &rarr; About Us &rarr; Media &rarr;
            publications &amp; research papers.
        </div>
        @endif
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .pb-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .pb-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .pb-tabs a {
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

        .pb-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .pb-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .pb-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .pb-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .pb-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Shelf (mock: .bk / .cv) ── */
        .pb-shelf {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 22px;
        }

        .pb-item {
            font-family: "Montserrat", serif;
            min-width: 0;
        }

        .pb-cover {
            aspect-ratio: 3/4;
            border-radius: 3px 10px 10px 3px;
            color: #fff;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            gap: 8px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 6px 6px 0 #e6d9a8, inset 8px 0 0 rgba(0, 0, 0, .2);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        a.pb-cover:hover {
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 6px 9px 0 #e6d9a8, inset 8px 0 0 rgba(0, 0, 0, .2);
        }

        a.pb-cover:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 3px;
        }

        .pb-cover-photo {
            padding: 0;
            display: block;
            overflow: hidden;
            background: #f8eec8;
        }

        .pb-cover-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .pb-icon {
            font-size: 40px;
            line-height: 1;
            opacity: .9;
        }

        .pb-title {
            font-size: 16px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .pb-source {
            margin: 12px 0 6px;
            font-size: 13px;
            color: #2a1a1a;
        }

        .pb-copy {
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

        .pb-copy:hover {
            background: #7a0000;
            color: #fff;
        }

        .pb-copy:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .pb-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @media (prefers-reduced-motion: reduce) {
            .pb-cover {
                transition: none;
            }

            a.pb-cover:hover {
                transform: none;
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

            document.querySelectorAll('.pb-copy').forEach(function (button) {
                button.addEventListener('click', function () {
                    var text = button.getAttribute('data-copy') || '';
                    var label = button.getAttribute('data-label') || 'Copy citation';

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
