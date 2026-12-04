<style>
    .hd .hd-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; margin-bottom: 14px; }
    .hd .hd-box h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 10px; }
    .hd .hd-item { display: flex; gap: 12px; align-items: flex-start; padding: 12px 0; border-top: 1px solid #f0dfc0; color: inherit; text-decoration: none; }
    .hd .hd-item:first-of-type { border-top: 0; }
    .hd .hd-item:hover .hd-title { text-decoration: underline; }
    .hd .hd-title { font-weight: 700; color: #3a0b0b; overflow-wrap: anywhere; }
    .hd .hd-st { font-size: 12px; font-weight: 700; border-radius: 20px; padding: 3px 10px; white-space: nowrap; }
    .hd .hd-st-open { background: #fff1d6; color: #8a5a00; }
    .hd .hd-st-replied { background: #dff3e4; color: #1b6f1b; }
    .hd .hd-st-resolved { background: #ececec; color: #555; }
    .hd .hd-msg { border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; max-width: 92%; overflow-wrap: anywhere; }
    .hd .hd-msg.me { background: #fff; border: 1px solid #f0dfc0; margin-left: auto; }
    .hd .hd-msg.office { background: #eef7ef; border: 1px solid #cfe7d3; }
    .hd .hd-msg.note { background: #fff8e1; border: 1px dashed #d6a400; }
    .hd .hd-msg .who { font-size: 12px; color: #6b6b6b; margin-bottom: 4px; }
    .hd .hd-msg .body { white-space: pre-line; }
    .hd .hd-stars input { position: absolute; opacity: 0; }
    .hd .hd-stars label { font-size: 22px; color: #ccc; cursor: pointer; padding: 0 2px; }
    .hd .hd-stars input:checked ~ label, .hd .hd-stars label:hover, .hd .hd-stars label:hover ~ label { color: #e0a800; }
    .hd .hd-stars { display: inline-flex; flex-direction: row-reverse; }
    .hd .hd-stars input:focus-visible + label { outline: 2px solid {{ brand('primary', '#7a0202') }}; }
    .hd .btn-brand { background: {{ brand('primary', '#7a0202') }}; color: {{ brand('accent', '#FBD13A') }}; font-weight: 700; }
    .hd .btn-brand:hover { background: {{ brand('primary_dark', '#5c0101') }}; color: {{ brand('accent', '#FBD13A') }}; }
    @media (max-width: 767.98px) { .hd .hd-msg { max-width: 100%; } }
</style>
