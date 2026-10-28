{{--
    Accreditation / affiliation marks — NEW-STUDENT documents only.

    The block is lifted straight from the student ID card
    (resources/views/idcard/student-id-card.blade.php): a "RECOGNISED &
    AFFILIATED" label, three bordered logo badges and the website line.

    Sits in the verification strip / signature row, centred between the barcode
    (left) and the QR code (right), so it uses space that is already empty and
    never reflows the document body. Include it as the MIDDLE child of a flex
    row whose children are aligned to the bottom (.verify / .vstrip).

        @include('verification._accreditation-logos', ['accredSize' => 56])

    Optional: $accredSize — badge box height/width in px (default 56),
              $accredGap   — gap between badges in px (default 8).
--}}
@php
    $__accSize = (int) ($accredSize ?? 56);          // badge box (square)
    $__accGap  = (int) ($accredGap ?? 8);            // gap between badges
    $__website = (isset($adminInfo) && $adminInfo && $adminInfo->is_active && $adminInfo->website)
        ? $adminInfo->website
        : 'www.globechealth.ac.in';
@endphp
<style>
    .accred {
        --maroon: #7A0C12;
        flex: 1 1 auto;
        align-self: flex-end;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        padding: 0 12px;
        text-align: center;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .accred-label {
        font-family: 'Inter', Arial, sans-serif;
        font-size: {{ max(7, (int) round($__accSize / 6)) }}px;
        font-weight: 700;
        letter-spacing: 1px;
        color: var(--maroon);
        margin-bottom: 5px;
        white-space: nowrap;
    }
    .badges {
        display: flex;
        gap: {{ $__accGap }}px;
        justify-content: center;
        flex-wrap: nowrap;
    }
    .badge {
        box-sizing: border-box;
        width: {{ $__accSize }}px;
        height: {{ $__accSize }}px;
        border-radius: 8px;
        background: #fff;
        border: 1px solid var(--maroon);
        box-shadow: 0 3px 8px rgba(0, 0, 0, .12);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 5px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    .badge img {
        display: block;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .accred .website {
        margin-top: 6px;
        font-size: {{ max(7, (int) round($__accSize / 5)) }}px;
        color: var(--maroon);
        font-weight: 600;
        text-align: center;
        word-break: break-all;
    }
</style>
<div class="accred" role="group" aria-label="Accreditation and affiliation">
    <div class="accred-label">RECOGNISED &amp; AFFILIATED</div>
    {{-- `.accred-logos` is kept alongside `.badges` so pages that already tune
         the strip (e.g. the certificate's `gap`) keep working. --}}
    <div class="badges accred-logos">
        <div class="badge"><img src="{{ asset('assets/images/skill.png') }}" alt="Skill India" onerror="this.style.display='none'"></div>
        <div class="badge"><img src="{{ asset('assets/images/ncvet.png') }}" alt="NCVET" onerror="this.style.display='none'"></div>
        <div class="badge"><img src="{{ asset('assets/images/iso.png') }}" alt="ISO 9001:2015" onerror="this.style.display='none'"></div>
    </div>
    <div class="website">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--maroon)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px;margin-right:3px;"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>{{ $__website }}
    </div>
</div>
