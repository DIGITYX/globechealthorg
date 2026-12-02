{{-- Login chooser (header person icon). Whole cards are links; on phones the
     five options become compact rows so all fit on one screen. --}}
@php
    $loginOptions = [
        ['Adminlogin', 'Admin Login', 'Council head office', 'fa-user-tie'],
        ['Employeelogin', 'Employee Login', 'Council staff', 'fa-clipboard-user'],
        ['Centerlogin', 'Center Login', 'Study centres / institutes', 'fa-school-circle-check'],
        ['Studentlogin', 'Student Login', 'Results, documents, profile', 'fa-user-doctor'],
        ['Memberlogin', 'Member Login', 'Council members', 'fa-user-group'],
    ];
@endphp
<div class="modal fade" id="loginPannel" tabindex="-1" aria-labelledby="loginPannelLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content lp-content">
            <div class="modal-header lp-header">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <img src="{{ brand_asset('assets/images/logo-web.png') }}" alt="" class="lp-logo" width="56" height="52">
                    <x-org-name variant="header" />
                </div>
                <button type="button" class="btn-close shadow-none ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body lp-body">
                <h2 class="lp-title" id="loginPannelLabel">Welcome to the Login Portal</h2>
                <p class="lp-sub">Choose how you want to sign in.</p>
                <div class="lp-grid">
                    @foreach($loginOptions as [$routeName, $label, $hint, $icon])
                    <a href="{{ route($routeName) }}" class="lp-card">
                        <span class="lp-icon" aria-hidden="true"><i class="fa-solid {{ $icon }}"></i></span>
                        <span class="lp-text"><span class="lp-label">{{ $label }}</span><span class="lp-hint">{{ $hint }}</span></span>
                        <span class="lp-go" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    #loginPannel .lp-content { background: {{ brand('soft', '#F9EFC8') }}; }
    #loginPannel .lp-header { border-bottom: 1px solid rgba({{ brand_rgb('primary', '122, 2, 2') }}, .12); padding: 10px 16px; background: #fff8e1; }
    #loginPannel .lp-header .min-w-0 { min-width: 0; }
    #loginPannel .lp-logo { width: 52px; height: auto; flex: 0 0 auto; }
    #loginPannel .lp-body { display: flex; flex-direction: column; align-items: center; padding: 32px 16px 40px; }
    #loginPannel .lp-title { font-family: Montserrat, sans-serif; font-weight: 800; color: {{ brand('primary', '#7A0202') }}; font-size: clamp(22px, 2.6vw, 32px); text-align: center; margin: 8px 0 4px; }
    #loginPannel .lp-sub { color: #6b5b5b; text-align: center; margin: 0 0 28px; }
    #loginPannel .lp-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 18px; width: 100%; max-width: 1100px; }
    #loginPannel .lp-card {
        display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px;
        background: #fff; border-radius: 16px; padding: 24px 14px 20px; text-decoration: none; color: #2b1a1a;
        box-shadow: 0 8px 24px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .10); border-top: 4px solid {{ brand('accent', '#FBD13A') }};
        transition: transform .18s ease, box-shadow .18s ease;
    }
    #loginPannel .lp-card:hover, #loginPannel .lp-card:focus-visible { transform: translateY(-4px); box-shadow: 0 14px 34px rgba({{ brand_rgb('primary', '122, 2, 2') }}, .18); border-top-color: {{ brand('primary', '#7A0202') }}; }
    #loginPannel .lp-icon { width: 56px; height: 56px; border-radius: 50%; display: grid; place-items: center; background: {{ brand('soft', '#F9EFC8') }}; color: {{ brand('primary', '#7A0202') }}; font-size: 22px; flex: 0 0 auto; }
    #loginPannel .lp-text { display: flex; flex-direction: column; gap: 2px; }
    #loginPannel .lp-label { font-weight: 800; font-size: 16px; color: {{ brand('primary', '#7A0202') }}; }
    #loginPannel .lp-hint { font-size: 13px; color: #6b5b5b; }
    #loginPannel .lp-go { margin-top: 6px; background: {{ brand('primary', '#7A0202') }}; color: {{ brand('accent', '#FBD13A') }}; border-radius: 10px; padding: 6px 16px; font-size: 13px; }
    @media (max-width: 1199.98px) { #loginPannel .lp-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); max-width: 760px; } }
    @media (max-width: 575.98px) {
        #loginPannel .lp-body { padding: 20px 12px 28px; justify-content: flex-start; }
        #loginPannel .lp-sub { margin-bottom: 16px; }
        #loginPannel .lp-grid { grid-template-columns: 1fr; gap: 10px; }
        #loginPannel .lp-card { flex-direction: row; text-align: left; padding: 12px 14px; gap: 12px; border-top: 0; border-left: 4px solid {{ brand('accent', '#FBD13A') }}; }
        #loginPannel .lp-card:hover, #loginPannel .lp-card:focus-visible { transform: none; border-left-color: {{ brand('primary', '#7A0202') }}; }
        #loginPannel .lp-icon { width: 44px; height: 44px; font-size: 18px; }
        #loginPannel .lp-text { flex: 1 1 auto; min-width: 0; }
        #loginPannel .lp-label { font-size: 15px; }
        #loginPannel .lp-go { margin: 0; padding: 6px 10px; }
    }
    @media (prefers-reduced-motion: reduce) { #loginPannel .lp-card { transition: none; } #loginPannel .lp-card:hover { transform: none; } }
</style>
