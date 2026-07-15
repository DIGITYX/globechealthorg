<x-DefaultLayout>
    <main class="vh-100 w-100">
        <div class="container-fluid d-flex h-100 justify-content-center align-items-center">
            <div class="card border-0 shadow w-50 p-4">
                <div class="card-body">
                    <h2 class="text-uppercase fw-bold main-font text-center fze-4 mb-3">change credentials</h2>
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>{{ session('error') }}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    <form action="{{ route('admin-password-save') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="admin-email-id" class="form-label text-capitalize main-font fze">Email address</label>
                            <input type="email" class="form-control shadow-none main-font fze" id="admin-email-id" name="admin-email-id">
                        </div>
                        <div class="mb-4">
                            <label for="admin-password" class="form-label text-capitalize main-font fze">Password</label>
                            <input type="password" class="form-control shadow-none main-font fze" id="admin-password" name="admin-password">
                        </div>
                        <button type="submit" class="btn btn-success px-4 py-2 fze">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</x-DefaultLayout>