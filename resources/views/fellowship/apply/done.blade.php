<x-DefaultLayout subheading="Fellowship Application">
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem" aria-hidden="true"></i>
                        <h1 class="h4 fw-bold mt-2">Application received</h1>
                        <p class="mb-1">Thank you, {{ $app['name'] }}. Your application number is</p>
                        <p class="fs-3 fw-bold" style="letter-spacing:.05em">{{ $app['no'] }}</p>
                        <p class="small text-muted">Please note it down. The Council checks your details and payment; you can see the status any time with this number and your mobile number.</p>
                        <a href="{{ route('fellowship-status-check', ['application_no' => $app['no']]) }}" class="btn btn-danger">Check status</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-DefaultLayout>
