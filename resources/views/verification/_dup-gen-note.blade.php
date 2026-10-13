{{--
    Reusable duplicate-copy band for a generated document.

    Prints "DUPLICATE DOCUMENT <Nth> TIME" in normal flow, immediately AFTER the
    document ribbon / title, where <Nth> is the dynamic generation number as an
    uppercase ordinal — 1ST, 2ND, 3RD, 4TH … — i.e. the 1st, 2nd, 3rd… approved
    copy of THIS document for the same enrollment.

    Include it right after the title element of any document:

        <div class="ribbon">LETTER OF RECOMMENDATION</div>
        @include('verification._dup-gen-note', ['dupDoc' => $dupDoc ?? null])

    Renders NOTHING for an original document (no duplicate row), so it is always
    safe to include. Accepts the duplicate row under any of the names the
    renderers use ($dupDoc / $duplicate / $dup).

    Optional: $dupNoteMargin overrides the band's margin (the 22-26 marksheet
    seats it with '12px 0px 8px 275px'; the default centres it under the ribbon)
    and $dupNoteStyle appends further declarations to the band's inline style
    (e.g. the old marksheet look 'border-radius:0 0 6px 6px;'). Quotes/escapes
    are emitted raw, so pass plain CSS declarations with a trailing semicolon.
--}}
@php
    $__dup = $dupDoc ?? ($duplicate ?? ($dup ?? null));

    $__times = null;
    if ($__dup instanceof \App\Models\Duplicate226Document) {
        $__times = \App\Models\Duplicate226Application::generationFor($__dup);
    } elseif ($__dup instanceof \App\Models\DuplicateNewDocument) {
        $__times = \App\Models\DuplicateNewApplication::generationFor($__dup);
    } elseif ($__dup instanceof \App\Models\OldDuplicateDocument) {
        $__times = \App\Models\OldDuplicateApplication::duplicateGenerationFor($__dup);
    }

    // Uppercase ordinal: 1ST / 2ND / 3RD / 4TH …, with 11TH–13TH keeping TH.
    $__ordinal = null;
    if ($__times) {
        $__n = (int) $__times;
        $__mod100 = $__n % 100;
        $__ordinal = ($__mod100 >= 11 && $__mod100 <= 13)
            ? $__n . 'TH'
            : $__n . match ($__n % 10) {
                1 => 'ST',
                2 => 'ND',
                3 => 'RD',
                default => 'TH',
            };
    }
@endphp
@if ($__ordinal)
    <div class="dup-gen-note" style="display:block;width:fit-content;margin:{{ $dupNoteMargin ?? '10px auto 6px' }};padding:5px 22px;background:#a93226;color:#ffffff;font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:800;letter-spacing:3px;text-align:center;border-radius:4px;white-space:nowrap;{{ $dupNoteStyle ?? '' }}">DUPLICATE DOCUMENT {{ $__ordinal }} TIME</div>
@endif
