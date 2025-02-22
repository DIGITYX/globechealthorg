<x-DefaultLayout subheading="Admin">
    @include('admindashboard.admin-popups')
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