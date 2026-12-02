@section('extracss')
<style>
    #doubts { background: {{ brand('primary', '#7a0202') }}21; }
    #doubts .dc-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
    #doubts .dc-head { text-align: center; margin-bottom: 18px; }
    #doubts .dc-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
    #doubts .dc-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
    #doubts .dc-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; margin-bottom: 14px; }
    #doubts .dc-box h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 10px; }
    #doubts .dc-item { display: flex; gap: 12px; align-items: flex-start; padding: 12px 0; border-top: 1px solid #f0dfc0; color: inherit; text-decoration: none; }
    #doubts .dc-item:first-of-type { border-top: 0; }
    #doubts .dc-item:hover .dc-title { text-decoration: underline; }
    #doubts .dc-title { font-weight: 700; color: #3a0b0b; overflow-wrap: anywhere; }
    #doubts .dc-st { font-size: 12px; font-weight: 700; border-radius: 20px; padding: 3px 10px; white-space: nowrap; }
    #doubts .dc-st-open { background: #fff1d6; color: #8a5a00; }
    #doubts .dc-st-answered { background: #dff3e4; color: #1b6f1b; }
    #doubts .dc-st-solved { background: #ececec; color: #555; }
    #doubts .dc-msg { border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; max-width: 92%; overflow-wrap: anywhere; }
    #doubts .dc-msg.me { background: #fff; border: 1px solid #f0dfc0; margin-left: auto; }
    #doubts .dc-msg.teacher { background: #eef7ef; border: 1px solid #cfe7d3; }
    #doubts .dc-msg .who { font-size: 12px; color: #6b6b6b; margin-bottom: 4px; }
    #doubts .dc-msg .body { white-space: pre-line; }
    #doubts .btn-dc { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; border-radius: 30px; }
    #doubts .btn-dc:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
    @media (max-width: 767.98px) { #doubts .dc-wrap { padding: 1rem; } #doubts .dc-msg { max-width: 100%; } }
</style>
@endsection
