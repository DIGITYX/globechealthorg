<x-DefaultLayout>
    @if(config('security.turnstile.enabled'))
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <section id="student-login">
        <div class="d-flex justify-content-center align-items-center w-100 h-100">
            <div class="card shadow-sm border-0 rounded p-4" style="width: 35%; background-color: {{ brand('accent', '#fbd13a') }}9c;">
                <div class="card-body">
                    <h2 class="text-uppercase fze-3 main-font text-center fw-bold mb-4">student login</h2>
                    @if(session('failed'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <p class="text-center fze"><strong>{{ session('failed') }}</strong></p>
                        <button type="button" class="btn-close shadow-none border-0" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    <form method="POST" action="{{ route('student-login-form') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="student-enrollment" class="form-label fze font-500 main-font">Enrollment Number</label>
                            <input type="text" class="form-control shadow-none" id="student-enrollment" name="student-enrollment" value="{{ old('student-enrollment') }}" placeholder="Enter Enrollment Number">
                            @error('student-enrollment')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="student-email" class="form-label fze font-500 main-font">Email Address</label>
                            <input type="email" class="form-control shadow-none" id="student-email" name="student-email" value="{{ old('student-email') }}" placeholder="Enter Email Address">
                            @error('student-email')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="student-dob" class="form-label fze font-500 main-font">Date of Birth</label>
                            <input type="date" class="form-control shadow-none" id="student-dob" name="student-dob" value="{{ old('student-dob') }}">
                            @error('student-dob')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="student-mobile" class="form-label fze font-500 main-font">Mobile Number</label>
                            <input type="text" class="form-control shadow-none" id="student-mobile" name="student-mobile" value="{{ old('student-mobile') }}" placeholder="Enter 10-digit Mobile Number">
                            @error('student-mobile')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        @if(config('security.turnstile.enabled'))
                        <div class="mb-3 d-flex justify-content-center">
                            <div class="cf-turnstile" data-sitekey="{{ config('security.turnstile.site_key') }}"></div>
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
    @section('extracss')
    <style>
        #student-login {
            height: 100vh;
            width: 100%;
            background-color: {{ brand('soft', '#F9EFC8') }};
        }
    </style>
    @endsection
    <x-csrf-refresh />
</x-DefaultLayout>
