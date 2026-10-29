{{-- Public Notices & Circulars — navbar Media page, ported from the
     standalone "Globe Health – Public Notices & Circulars" mock:
       cream tabs strip (every Media page as a pill, this one active)
       → maroon heading + subtitle
       → "Search notices" box
       → notices table (notice text with a NEW badge, date, PDF download)

     The list is NOT edited here: it is the notices the admin adds from the
     Home menu → notices (notice text, PDF file and "New badge until" date),
     so the landing notice strip and this page always show the same circulars.
     $notices is passed by AboutUsController::MediaPublicNoticesCirculars(). --}}
<x-DefaultLayout subheading="Public Notices & Circulars">
    <x-Navbar />

    {{-- Media tabs — same pill strip as the galleries. --}}
    <div class="pn-tabs-wrap">
        <nav class="pn-tabs" aria-label="Media sections">
            @foreach(\App\Models\AboutUsContent::mediaPages() as $pnKey => $pnCfg)
            @php($pnHref = $pnCfg['sections']['link']['defaults']['body'] ?? '')
            <a href="{{ $pnHref !== '' ? $pnHref : 'javascript:void(0)' }}"
               class="{{ $pnKey === 'media-public-notices-circulars' ? 'on' : '' }}"
               @if($pnKey === 'media-public-notices-circulars') aria-current="page" @endif>{{ $pnCfg['nav'] }}</a>
            @endforeach
        </nav>
    </div>

    <main class="pn-main">
        <h1 class="pn-h1">Public Notices &amp; Circulars</h1>
        <p class="pn-sub">Search and download official circulars.</p>

        <input id="pn-search" class="pn-search" type="search" placeholder="Search notices" aria-label="Search notices">

        <div class="pn-scroll">
            <table class="pn-table">
                <thead>
                    <tr>
                        <th>Notice</th>
                        <th class="pn-col-date">Date</th>
                        <th class="pn-col-file"><span class="visually-hidden">Download</span></th>
                    </tr>
                </thead>
                <tbody id="pn-rows">
                    @forelse($notices as $pnNotice)
                    <tr data-text="{{ \Illuminate\Support\Str::lower(trim(strip_tags($pnNotice->notice_content ?? ''))) }}">
                        <td>
                            {{ $pnNotice->notice_content }}@if($pnNotice->is_new)<span class="pn-new">NEW</span>@endif
                        </td>
                        <td class="pn-col-date">{{ $pnNotice->created_at?->format('d M Y') }}</td>
                        <td class="pn-col-file">
                            @if(!empty($pnNotice->notice_file))
                            <a class="pn-pdf" href="{{ asset('storage/' . $pnNotice->notice_file) }}" target="_blank" rel="noopener">
                                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                            </a>
                            @else
                            <span class="pn-no-file">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr class="pn-empty-row">
                        <td colspan="3">
                            <div class="pn-empty">No notice has been published yet. They are added from Admin Panel &rarr; Home &rarr; notices.</div>
                        </td>
                    </tr>
                    @endforelse
                    <tr class="pn-no-match" hidden>
                        <td colspan="3">
                            <div class="pn-empty">No notices found.</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <x-Footer />

    @section('extracss')
    <style>
        /* ── Media tabs (mock: .tabs) ── */
        .pn-tabs-wrap {
            background: #fffdf6;
            padding: 12px 0 10px;
        }

        .pn-tabs {
            max-width: 1150px;
            margin: auto;
            padding: 0 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .pn-tabs a {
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

        .pn-tabs a.on {
            background: #7a0000;
            color: #fff;
            border-color: #7a0000;
        }

        .pn-tabs a:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        /* ── Page (mock: main / h1 / .sub) ── */
        .pn-main {
            max-width: 1150px;
            margin: auto;
            padding: 22px 16px 60px;
        }

        .pn-h1 {
            color: #7a0000;
            font-family: "Montserrat", serif;
            font-weight: 700;
            font-size: clamp(26px, 5vw, 40px);
            margin: 0 0 4px;
        }

        .pn-sub {
            margin: 0 0 20px;
            opacity: .8;
            font-family: "Montserrat", serif;
        }

        /* ── Search box (mock: input#q) ── */
        .pn-search {
            padding: 10px;
            border: 1.5px solid #e6d9a8;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 15px;
            background: #fff;
            color: #2a1a1a;
            width: 100%;
            max-width: 320px;
            margin-bottom: 12px;
        }

        .pn-search:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 1px;
        }

        /* ── Notices table (mock: .sw / .tb / .nw) ── */
        .pn-scroll {
            overflow-x: auto;
        }

        .pn-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            font-family: "Montserrat", serif;
        }

        .pn-table th {
            background: #7a0000;
            color: #fff;
            text-align: left;
            padding: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .pn-table td {
            padding: 10px;
            border-bottom: 1px solid #e6d9a8;
            font-size: 14px;
            color: #2a1a1a;
        }

        .pn-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .pn-col-date {
            white-space: nowrap;
            width: 130px;
        }

        .pn-col-file {
            width: 110px;
            white-space: nowrap;
        }

        .pn-new {
            background: #e8a200;
            color: #000;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 3px;
            margin-left: 6px;
            vertical-align: middle;
        }

        .pn-pdf {
            display: inline-block;
            background: none;
            color: #7a0000;
            border: 1.5px solid #7a0000;
            padding: 5px 12px;
            border-radius: 7px;
            font-family: "Montserrat", serif;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .pn-pdf:hover {
            background: #7a0000;
            color: #fff;
        }

        .pn-pdf:focus-visible {
            outline: 3px solid #c28a00;
            outline-offset: 2px;
        }

        .pn-no-file {
            opacity: .5;
        }

        .pn-empty {
            padding: 28px;
            text-align: center;
            border: 1.5px dashed #e6d9a8;
            border-radius: 8px;
            opacity: .7;
            font-family: "Montserrat", serif;
        }

        @media (max-width: 640px) {
            .pn-col-date,
            .pn-col-file {
                width: auto;
            }
        }
    </style>
    @endsection

    @section('extrajs')
    <script>
        (function () {
            var search = document.getElementById('pn-search');
            var rows = Array.prototype.slice.call(document.querySelectorAll('#pn-rows tr[data-text]'));
            var noMatch = document.querySelector('#pn-rows .pn-no-match');
            if (!search || !rows.length) return;

            function filter() {
                var term = search.value.trim().toLowerCase();
                var shown = 0;

                rows.forEach(function (row) {
                    var match = term === '' || (row.getAttribute('data-text') || '').indexOf(term) !== -1;
                    row.hidden = !match;
                    if (match) shown++;
                });

                if (noMatch) noMatch.hidden = shown !== 0;
            }

            search.addEventListener('input', filter);
        })();
    </script>
    @endsection
</x-DefaultLayout>
