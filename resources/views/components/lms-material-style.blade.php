{{-- Styles for LMS self-study material (App\Support\LmsMaterials::html). Printed once per page. --}}
@if(!request()->attributes->get('lms_material_css'))
@php(request()->attributes->set('lms_material_css', true))
<style>
    .lm-body { font-size: 16px; line-height: 1.75; color: #2b1a1a; max-width: 80ch; }
    .lm-body .lm-h { color: {{ brand('primary', '#7A0202') }}; font-weight: 800; margin: 1.6em 0 .5em; }
    .lm-body h3.lm-h { font-size: 1.25rem; border-bottom: 2px solid {{ brand('primary', '#7A0202') }}22; padding-bottom: .25em; }
    .lm-body h4.lm-h { font-size: 1.05rem; }
    .lm-body ul, .lm-body ol { padding-left: 1.4em; margin-bottom: 1em; }
    .lm-body li { margin-bottom: .3em; }
    .lm-body .lm-key { background: #fff8e1; border-left: 5px solid {{ brand('accent', '#FBD13A') }}; border-radius: 6px; padding: .75em 1em; margin: 1em 0; }
    .lm-body .lm-india { background: #e8f5e9; border-left: 5px solid #2e7d32; border-radius: 6px; padding: .75em 1em; margin: 1em 0; }
    .lm-body .lm-india-tag { color: #2e7d32; margin-right: .25em; }
    .lm-body .lm-table { font-size: 15px; background: #fff; }
    .lm-body .lm-table th { background: {{ brand('primary', '#7A0202') }}12; }
    @media print { .lm-body { display: none; } }
</style>
@endif
