<x-DefaultLayout subheading="Verify Login">
    <section id="two-factor">
        <div class="d-flex justify-content-center align-items-center w-100 h-100" style="min-height: 100vh;">
            <div class="card shadow-sm border-0 rounded p-4" style="width: 35%; background-color: {{ brand('accent', '#fbd13a') }}9c;">
                <div class="card-body">
                    <h2 class="text-uppercase fze-3 main-font text-center fw-bold mb-3">verify login</h2>
                    @if(($method ?? 'email') === 'app')
                    <p class="main-font fze text-center mb-4">
                        Open your authenticator app (Google Authenticator, Microsoft Authenticator, Authy…) and enter the
                        6-digit code it shows for this account. Lost your phone? Enter one of your recovery codes.
                    </p>
                    @else
                    <p class="main-font fze text-center mb-4">
                        We sent a 6-digit code to <strong>{{ $maskedEmail }}</strong>.
                        It expires in {{ $minutes }} minutes.
                    </p>
                    @endif

                    @if(session('failed'))
                    <div class="alert alert-danger fade show" role="alert">
                        <p class="text-center fze mb-0"><strong>{{ session('failed') }}</strong></p>
                    </div>
                    @endif
                    @if(session('success'))
                    <div class="alert alert-success fade show" role="alert">
                        <p class="text-center fze mb-0"><strong>{{ session('success') }}</strong></p>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('two-factor.verify') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="otp" class="form-label fze font-500 main-font">Verification code</label>
                            <input type="text" class="form-control shadow-none text-center fw-bold" id="otp" name="otp"
                                maxlength="11" autocomplete="one-time-code"
                                autofocus required style="font-size: 24px; letter-spacing: 8px;">
                            @error('otp')
                            <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-check mb-3 text-start">
                            <input class="form-check-input" type="checkbox" value="1" id="remember_device" name="remember_device">
                            <label class="form-check-label small main-font" for="remember_device">Trust this device for {{ \App\Support\PanelSecurity::TRUST_DAYS }} days (do not ask for a code here again). Only on your own computer or phone.</label>
                        </div>
                        <div class="d-flex justify-content-center align-items-center">
                            <button type="submit" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500 me-2">Verify</button>
                            <a href="{{ route($loginRoute) }}" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500">Cancel</a>
                        </div>
                    </form>

                    @if(($method ?? 'email') === 'app')
                    <p class="text-center main-font small mt-3 mb-0">No phone and no recovery code? Call the administrator for a one-time help code (like ABCD-2345) and enter it above.</p>
                    @else
                    <form method="POST" action="{{ route('two-factor.resend') }}" class="text-center mt-3">
                        @csrf
                        <button type="submit" class="btn btn-link main-font fze p-0">Did not get the code? Send a new one</button>
                    </form>
                    <p class="text-center main-font small mt-2 mb-0 text-muted">Check the Spam / Junk folder too. Email still not arriving? Call the administrator for a one-time help code (like ABCD-2345) and enter it in the box above.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <x-csrf-refresh />
</x-DefaultLayout>
