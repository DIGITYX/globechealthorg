{{--
    Accreditation / affiliation marks — NEW-STUDENT documents only.

    Sits in the verification strip, centred between the barcode (left) and the
    QR code (right), so it uses space that is already empty and never reflows
    the document body. Include it as the MIDDLE child of a flex row whose
    children are aligned to the bottom (.verify / .vstrip).

        @include('verification._accreditation-logos', ['accredSize' => 56])

    Optional: $accredSize — logo height/width in px (default 56).
--}}
@php
    $__accSize = (int) ($accredSize ?? 56);          // first + third logo (square)
    $__acc2W   = (int) ($accredSize2W ?? 56);        // second logo (GSCC) width
    $__acc2H   = (int) ($accredSize2H ?? 52);        // second logo (GSCC) height
@endphp
<style>
    .accred { flex: 1 1 auto; align-self: flex-end; display: flex; flex-direction: column;
        align-items: center; justify-content: flex-end; padding: 0 12px; }
    .accred-cap { font-family: Georgia, 'Times New Roman', serif; font-size: 8.5px; letter-spacing: 1.4px;
        text-transform: uppercase; color: #8a7a5c; margin-bottom: 5px; white-space: nowrap; }
    .accred-logos { display: flex; align-items: center; justify-content: center; gap: 14px; }
    .accred-logos img { display: block; object-fit: contain; }
</style>
<div class="accred" role="group" aria-label="Accreditation and affiliation">
    <div class="accred-logos">
        <img src="{{ asset('assets/images/skillbg.png') }}" alt="United State Digital University, USA"
             style="width:{{ $__accSize }}px;height:{{ $__accSize }}px" onerror="this.style.display='none'">
        <img src="{{ asset('assets/images/ncvetbg.png') }}" alt="Global Skill Certification Council, UK"
             style="width:{{ $__acc2W }}px;height:{{ $__acc2H }}px" onerror="this.style.display='none'">
        <img src="{{ asset('assets/images/isobg.png') }}" alt="Global Certification Corporation, UK"
             style="width:{{ $__accSize }}px;height:{{ $__accSize }}px" onerror="this.style.display='none'">
    </div>
</div>
