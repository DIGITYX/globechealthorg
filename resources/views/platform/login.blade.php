<x-platform-layout>
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-4">
            <div class="pf-card">
                <div class="text-center mb-3"><i class="bi bi-buildings fs-1" style="color:var(--pf-brand)"></i><h1 class="h4 fw-bold mt-2 mb-0">Institute Platform</h1><p class="small text-secondary mb-0">Super admin sign in</p></div>
                @if(session('failed'))<div class="alert alert-danger small" role="alert">{{ session('failed') }}</div>@endif
                @if($errors->any())<div class="alert alert-danger small" role="alert">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ route('platform-login-post') }}">
                    @csrf
                    <div class="mb-2"><label class="form-label small fw-semibold" for="e">Email</label><input class="form-control" type="email" id="e" name="email" value="{{ old('email') }}" required autocomplete="username"></div>
                    <div class="mb-3"><label class="form-label small fw-semibold" for="p">Password</label><input class="form-control" type="password" id="p" name="password" required autocomplete="current-password"></div>
                    <button class="btn btn-pf w-100" type="submit">Sign in</button>
                </form>
            </div>
        </div>
    </div>
</x-platform-layout>
