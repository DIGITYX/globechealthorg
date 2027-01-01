@section('pagemeta')
    <meta name="description" content="The official ways to pay {{ config('app.name') }}: UPI / QR, bank transfer and the online options inside each portal, with the Council's verified bank details.">
    <link rel="canonical" href="{{ route('pay-online') }}">
@endsection
<x-DefaultLayout subheading="Pay online — UPI & bank details">
    <x-Navbar />
    <section id="pay-online" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">pay online &mdash; UPI &amp; bank details</h1>
                </div>
            </div>

            {{-- The warning comes first, because the people who land here from a
                 forwarded message are the ones who most need it. --}}
            <div class="alert alert-warning border-0 shadow-sm mb-4">
                <h2 class="main-font fw-bold fze-2 mb-2"><i class="bi bi-shield-exclamation me-1"></i>Read this before you pay anyone</h2>
                <ul class="main-font fze mb-2">
                    <li>The Council's money goes <b>only</b> to the account shown on this page, or through a payment screen inside your own portal. There is no other account.</li>
                    <li>Nobody from the Council will ask you for <b>cash</b>, or for a transfer to a <b>personal</b> account, UPI ID or wallet number.</li>
                    <li>Your study centre may collect course fees from you &mdash; that is normal &mdash; but always take a receipt, and check the centre is on the <a href="{{ route('affiliated-institutes') }}">list of affiliated study centres</a>.</li>
                    <li>Keep the UPI reference or the bank transaction number. Without it a payment cannot be traced.</li>
                </ul>
                <a href="{{ route('report-fraud') }}" class="btn btn-sm btn-outline-dark fze font-500"><i class="bi bi-exclamation-octagon me-1"></i>Report a payment demand that looks wrong</a>
            </div>

            <div class="row g-4">
                {{-- Where to pay what --}}
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h2 class="main-font fw-bold fze-2 mb-1">What are you paying for?</h2>
                            <div class="mb-3" style="height: 3px; width: 60px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                            <p class="main-font fze">
                                Use the link for your payment. Each one records the money against your own
                                application or enrollment, which a plain transfer cannot do &mdash; so the office
                                can find it later and issue your receipt.
                            </p>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Course fees</div>
                                    <div class="small text-muted main-font mb-2">Pay at your study centre, or from the student portal once your enrollment number is issued. Fees for every course are published on its own course page.</div>
                                    <a href="{{ route('all-courses') }}" class="btn btn-sm btn-outline-secondary fze">See course fees</a>
                                    <a href="{{ route('student-portal') }}" class="btn btn-sm btn-outline-secondary fze">Student portal</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Student portal activation &mdash; &#8377;{{ number_format($portalFee, 2) }} a year</div>
                                    <div class="small text-muted main-font mb-2">Opens your portal for results, mark sheets, certificates and study notes.</div>
                                    <a href="{{ route('portal-activation') }}" class="btn btn-sm btn-outline-secondary fze">Activate the portal</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Examination form</div>
                                    <div class="small text-muted main-font mb-2">The fee is shown on the form itself, and is paid with it.</div>
                                    <a href="{{ route('exam-form') }}" class="btn btn-sm btn-outline-secondary fze">Examination form</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Certificates, mark sheets, transcripts and duplicates</div>
                                    <div class="small text-muted main-font mb-2">Applied for, and paid for, inside the student portal.</div>
                                    <a href="{{ route('student-portal') }}" class="btn btn-sm btn-outline-secondary fze">Student portal</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Fellowship, membership and awards</div>
                                    <div class="small text-muted main-font mb-2">The amount is shown on each application form, with the payment step built in.</div>
                                    <a href="{{ route('fellowship-apply') }}" class="btn btn-sm btn-outline-secondary fze">Fellowship</a>
                                    <a href="{{ route('become-a-member') }}" class="btn btn-sm btn-outline-secondary fze">Membership</a>
                                    <a href="{{ route('honorary-awards') }}" class="btn btn-sm btn-outline-secondary fze">Honorary award</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Enrollment verification for an employer or a university</div>
                                    <div class="small text-muted main-font mb-2">The fee and the turnaround are shown on the verification form.</div>
                                    <a href="{{ route('enrollment-verification') }}" class="btn btn-sm btn-outline-secondary fze">Verification request</a>
                                </div>
                                <div class="list-group-item px-0">
                                    <div class="main-font fze-1 font-500">Study centres &mdash; affiliation and wallet top-up</div>
                                    <div class="small text-muted main-font mb-2">Centres top up their wallet and pay affiliation dues after signing in.</div>
                                    <a href="{{ route('institute-zone-online-affiliation') }}" class="btn btn-sm btn-outline-secondary fze">Apply for affiliation</a>
                                </div>
                            </div>

                            @if($online)
                                <div class="alert alert-success mt-3 mb-0 small main-font">
                                    <b>Card, UPI and net banking are switched on.</b>
                                    @if($testMode)<span class="badge bg-warning text-dark ms-1">TEST MODE &mdash; no real money</span>@endif
                                    Open the payment you need above and you will see a <b>Pay online</b> button: the
                                    payment is confirmed on the spot, with no screenshot and no waiting.
                                </div>
                            @else
                                <div class="alert alert-light border mt-3 mb-0 small main-font">
                                    Instant card and net-banking checkout is not switched on yet. Until it is, pay by
                                    <b>UPI / QR or bank transfer</b> using the details beside this, then upload the
                                    screenshot or receipt in the form you are filling in. The office checks it and
                                    confirms.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- The Council's own details --}}
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h2 class="main-font fw-bold fze-2 mb-1">UPI and bank details</h2>
                            <div class="mb-3" style="height: 3px; width: 60px; background-color: {{ brand('primary', '#7a0202') }};"></div>
                            @if($bank && $bank->qr_image)
                                <p class="main-font fze mb-2">Scan with any UPI app:</p>
                                <img src="{{ asset('storage/' . $bank->qr_image) }}" alt="UPI QR code for paying the Council"
                                     class="img-fluid mb-3" style="max-height: 260px; border: 1px solid #e6d8c2; border-radius: 12px; padding: 6px; background: #fff;">
                            @endif
                            @if($bank && $bank->account_number)
                                <table class="table table-sm mb-3">
                                    <tbody class="main-font fze">
                                        <tr><th scope="row" class="text-nowrap">Account name</th><td>{{ $bank->holder_name }}</td></tr>
                                        <tr><th scope="row">Bank</th><td>{{ $bank->bank_name }}@if($bank->branch_name) &middot; {{ $bank->branch_name }}@endif</td></tr>
                                        <tr><th scope="row">Account no.</th><td>{{ $bank->account_number }}</td></tr>
                                        <tr><th scope="row">IFSC</th><td>{{ $bank->ifsc_code }}</td></tr>
                                    </tbody>
                                </table>
                                <p class="small text-muted main-font mb-0">
                                    Write your <b>enrollment number</b>, or your application reference, in the UPI remark
                                    or the transfer narration. That is how the office matches your payment to you.
                                </p>
                            @else
                                <p class="main-font fze mb-0">
                                    The Council's payment details are not published here yet. Please ask the office
                                    before paying anyone: <a href="{{ route('contact-us') }}">contact the office</a>.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <h2 class="main-font fw-bold fze-2 mb-2">Refunds</h2>
                    <p class="main-font fze mb-0">
                        Fees are refunded only as the Council's published rules allow. If you have paid twice, paid
                        the wrong amount, or paid for something you did not go on to apply for, write to the office
                        with the date, the amount and the transaction reference and it will be looked into.
                        <a href="{{ route('contact-us') }}">Contact the office</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <x-Footer />
</x-DefaultLayout>
