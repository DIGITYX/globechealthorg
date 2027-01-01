<x-panel-page title="Membership — fees & payment" :back="route('admindashboard')" back-label="Admin panel">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="pp-card mb-3">
        <h2>How this works</h2>
        <p class="small text-muted mb-0">
            Enter the fee for each membership category, and for each of the other application
            forms. Anything left <b>blank</b> collects nothing: those applicants see no payment
            step and apply exactly as they do now.
            Applicants pay by UPI / QR or bank transfer using the account below, then enter the
            payment details and upload a screenshot or receipt with their application.
        </p>
    </div>

    <form method="POST" action="{{ route('membership-settings-save') }}">
        @csrf
        <div class="pp-card mb-3">
            <h2>Fee per category</h2>
            <div class="row g-3">
                @foreach ($fees as $category => $fee)
                    @php($key = \App\Support\Membership::feeKey($category))
                    <div class="col-md-6 col-lg-4">
                        <label for="ms-{{ $key }}" class="form-label">{{ $category }}</label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input id="ms-{{ $key }}" name="{{ $key }}" class="form-control" type="number"
                                   step="0.01" min="0" max="9999999.99" placeholder="No fee"
                                   value="{{ old($key, $fee) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pp-card mb-3">
            <h2>Fee per application form</h2>
            <p class="small text-muted">
                These forms have no membership category of their own. For <b>Membership Application</b>
                the category fee above is used when it is set, and this amount only when it is not.
            </p>
            <div class="row g-3">
                @foreach ($typeFees as $type => $row)
                    @php($key = \App\Support\Membership::typeFeeKey($type))
                    <div class="col-md-6 col-lg-4">
                        <label for="ms-{{ $key }}" class="form-label">{{ $row['label'] }}</label>
                        <div class="input-group">
                            <span class="input-group-text">&#8377;</span>
                            <input id="ms-{{ $key }}" name="{{ $key }}" class="form-control" type="number"
                                   step="0.01" min="0" max="9999999.99" placeholder="No fee"
                                   value="{{ old($key, $row['fee']) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pp-card mb-3">
            <h2>International applicants</h2>
            <p class="small text-muted">
                An applicant outside India pays <b>twice</b> the Indian fee, quoted in US dollars.
                That rule is fixed; only the rate below is yours to set, and it applies everywhere
                a fee is shown - courses, Fellowship, Honorary Awards and every membership category.
                Leave it <b>blank</b> and the doubled amount is shown in rupees instead of dollars.
                Amounts are rounded up to the whole dollar.
            </p>
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <label for="ms-intl-rate" class="form-label">Rupees to one US dollar</label>
                    <div class="input-group">
                        <span class="input-group-text">&#8377;</span>
                        <input id="ms-intl-rate" name="{{ \App\Support\IntlFee::RATE_KEY }}" class="form-control"
                               type="number" step="0.01" min="0" max="9999999.99" placeholder="Not set"
                               value="{{ old(\App\Support\IntlFee::RATE_KEY, $intlRate) }}">
                        <span class="input-group-text">= US$ 1</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pp-card mb-3">
            <h2>Note shown with the payment details</h2>
            <label for="ms-note" class="form-label visually-hidden">Payment note</label>
            <textarea id="ms-note" name="payment_note" class="form-control" rows="3" maxlength="500"
                      placeholder="For example: write your application reference number in the UPI remark.">{{ old('payment_note', $note) }}</textarea>
        </div>

        <button class="btn btn-danger" type="submit">Save fees</button>
    </form>

    <div class="pp-card mt-3">
        <h2>Account applicants will pay into</h2>
        @if ($bank)
            <div class="row g-3 small">
                <div class="col-md-4"><b>Account holder</b><br>{{ $bank->holder_name ?: '—' }}</div>
                <div class="col-md-4"><b>Bank</b><br>{{ $bank->bank_name ?: '—' }}</div>
                <div class="col-md-4"><b>IFSC</b><br>{{ $bank->ifsc_code ?: '—' }}</div>
            </div>
            <p class="small text-muted mt-3 mb-0">
                These come from the existing bank details used by fellowship and portal activation.
                Change them there and membership follows.
            </p>
        @else
            <p class="small text-danger mb-0">No bank details are saved yet, so applicants would have
                nothing to pay into. Add them before setting any fee.</p>
        @endif
    </div>
</x-panel-page>
