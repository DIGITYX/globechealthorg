{{-- The printed-application-form look, shared by Online Admission and the public
     Fellowship application so both forms read as the same document.
     Put class="paper-form-scope" on a wrapper, then use:
       .paper-head / .paper-head-sub / .paper-head-title — the form's masthead
       .paper-note  — the "fill this in exactly as on your certificate" strip
       .paper-bar   — a section heading bar
       .paper-form  — the <form>; inside it .req marks a required field,
                      .field-error a validation message, .caps a CAPITALS input. --}}
@once
<style>
    .paper-form-scope .paper-head { text-align: center; margin-bottom: 14px; }
    .paper-form-scope .paper-head-img { width: 100%; max-width: 560px; height: auto; }
    .paper-form-scope .paper-head-sub { color: {{ brand('primary', '#7a0202') }}; font-weight: 700; font-size: 13px; margin: 4px 0 8px; }
    .paper-form-scope .paper-head-title { display: inline-block; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; letter-spacing: .5px; padding: 6px 18px; }
    .paper-form-scope .paper-note { background: #fff7e6; border-left: 4px solid {{ brand('orange', '#F39A2B') }}; padding: 8px 12px; margin-bottom: 12px; font-size: 13px; }
    .paper-form-scope .paper-bar { background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 700; font-size: 14px; letter-spacing: .3px; text-transform: uppercase; text-align: center; padding: 7px 10px; margin: 18px 0 10px; border-radius: 3px; }
    .paper-form-scope .paper-form .form-label { font-size: 13px; font-weight: 600; color: #3d1a1a; margin-bottom: 3px; }
    .paper-form-scope .paper-form .form-control, .paper-form-scope .paper-form .form-select { font-size: 14px; border-color: #b9a6a6; }
    .paper-form-scope .paper-form .caps { text-transform: uppercase; }
    .paper-form-scope .paper-form .req { color: #c00; }
    .paper-form-scope .paper-form .field-error { color: #b00020; font-size: 12.5px; font-style: italic; margin: 3px 0 0; }
    .paper-form-scope .paper-form .row { --bs-gutter-x: 1rem; margin-left: -.5rem; margin-right: -.5rem; }
    .paper-form-scope .paper-form .row > * { padding-left: .5rem !important; padding-right: .5rem !important; }
    .paper-form-scope .paper-form .course-info { background: #fffdf5; border: 1px dashed #e0c48a; border-radius: 6px; padding: 10px; }

    @media screen and (max-width: 991.98px) {
        .paper-form-scope .paper-head-title { font-size: 15px; }
        .paper-form-scope .paper-bar { font-size: 13px; }
    }
</style>
@endonce
