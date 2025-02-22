<x-DefaultLayout subheading="Admin">
    <section id="dashboard">
        <div class="row h-100">
            <div class="col-md-2">
                <nav class="navbar navbar-expand-lg bg-white shadow flex-column h-100">
                    <div class="container-fluid flex-column">
                        <div class="d-flex justify-content-center align-items-center">
                            <a class="navbar-brand me-0" href="{{ route('admindashboard') }}">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="main-logo" class="main-logo">
                                <h4 class="text-center mt-2 mb-4 main-font fze fw-bold">Admin Panel</h4>
                            </a>
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse flex-column" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-column">
                                <li class="nav-item">
                                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#">Link</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Dropdown
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-md-10">

            </div>
        </div>
    </section>
    @include('admindashboard.admin-popups')
    @section('extracss')
    <style>
        #dashboard {
            height: 100vh;
        }

        #dashboard .main-logo {
            height: 10vh;
        }
    </style>
    @endsection
    @section('extrajs')
    <script>
        $(document).ready(function() {
            let logoutMessage = "{{ session('adminLoginSuccess') }}";
            if (logoutMessage) {
                let toastElement = new bootstrap.Toast(document.getElementById('login-toast'));
                toastElement.show();
            }
        });
    </script>
    @endsection
</x-DefaultLayout>