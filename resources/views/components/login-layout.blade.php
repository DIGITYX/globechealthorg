@props(['pagename' => ''])
<x-DefaultLayout>
    @if(\App\Support\Turnstile::active())
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <section id="{{ $pagename }}">
        <div class="d-flex justify-content-center align-items-center w-100 h-100">
            <div class="card shadow-sm border-0 rounded p-4" style="width: 35%; background-color: {{ brand('accent', '#fbd13a') }}9c;">
                <div class="card-body">
                    <h2 class="text-uppercase fze-3 main-font text-center fw-bold mb-4">{{ $pagename }} login</h2>
                    <form method="POST" @if($pagename)action="{{ route($pagename . '-login-form') }}" @endif>
                        @csrf
                        @if(session('failed'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <p class="text-center fze"><strong>{{ session('failed') }}</strong></p>
                            <button type="button" class="btn-close shadow-none border-0" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        <div class="mb-3">
                            <label for="{{ $pagename }}-email" class="form-label fze font-500 fze main-font">Email address</label>
                            <input type="email" class="form-control shadow-none" id="{{ $pagename }}-email" name="{{ $pagename }}-email" value="{{ old($pagename. '-email') }}">
                            @error($pagename. '-email')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-5">
                            <label for="{{ $pagename }}-password" class="form-label fze font-500 fze main-font">Password</label>
                            <input type="password" class="form-control shadow-none" id="{{ $pagename }}-password" name="{{ $pagename }}-password">
                            @error($pagename. '-password')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        @if(\App\Support\Turnstile::active())
                        <div class="mb-3 d-flex justify-content-center">
                            <div class="cf-turnstile" data-sitekey="{{ \App\Support\Turnstile::siteKey() }}"></div>
                        </div>
                        @endif
                        <div class="d-flex justify-content-center align-items-center">
                            <button type="submit" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500 me-2">Submit</button>
                            <a href="{{ url('/') }}" class="btn shadow-none border-0 web-btn-3 px-4 py-2 fze font-500">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    {{-- Only the session toasts: the dashboard's modals are not usable from a login page. --}}
    @include('admindashboard._session-toasts')
    <x-csrf-refresh />
    @section('extrajs')
    <script>
        $(document).ready(function() {
            let logoutMessage = "{{ session('adminLogout') }}";
            if (logoutMessage) {
                let toastElement = new bootstrap.Toast(document.getElementById('logout-toast'));
                toastElement.show();
            }
        });
    </script>
    @endsection
</x-DefaultLayout>