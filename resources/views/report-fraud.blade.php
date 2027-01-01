@section('pagemeta')
    <meta name="description" content="Report a centre falsely claiming affiliation, a fake certificate, or a fee {{ org_short('GAHSC') }} does not charge.">
    <link rel="canonical" href="{{ route('report-fraud') }}">
@endsection
<x-DefaultLayout subheading="Report fraud">
    <x-Navbar />
    <section id="report-fraud" class="py-5">
        <div class="container-fluid px-3 px-md-5 py-4">
            <div class="card border-0 py-2 shadow-sm mb-4" style="background-color: {{ brand('primary', '#7a0202') }};">
                <div class="card-body">
                    <h1 class="fw-bold fze-4 second-font text-capitalize mb-0">report fraud</h1>
                </div>
            </div>

            @if(session('fraud_ref'))
                <div class="alert alert-success">
                    <b>Thank you. Your report number is {{ session('fraud_ref') }}.</b><br>
                    Please keep that number. The office reads every report. If you gave a phone number or
                    an email address, someone will come back to you; if you reported anonymously, we cannot,
                    but the report is still checked.
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h2 class="main-font fw-bold fze-2 mb-2">Before you write</h2>
                    <ul class="main-font fze mb-0">
                        <li>Check the centre on the <a href="{{ route('affiliated-institutes') }}">list of affiliated study centres</a>. A centre that is not on that list is not affiliated to the Council.</li>
                        <li>Check a certificate or mark sheet on the <a href="{{ route('verify-landing') }}">verification page</a>, or by scanning the QR code printed on it.</li>
                        <li>The Council publishes its fees on each course page and collects them only through a study centre or the student portal. Nobody from the Council will ask you for money in cash or to a personal account.</li>
                        <li>If money has already been taken from you or a crime may have been committed, report it to the police as well. The Council can withdraw an affiliation and publish a warning; it cannot recover your money or prosecute anyone.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="main-font fw-bold fze-2 mb-3">Tell the Council what happened</h2>
                    <form method="POST" action="{{ route('report-fraud-store') }}" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label for="rf-kind" class="form-label main-font">What are you reporting? <span class="text-danger">*</span></label>
                            <select id="rf-kind" name="kind" class="form-select" required>
                                <option value="">&mdash; Choose &mdash;</option>
                                @foreach($kinds as $value => $label)
                                    <option value="{{ $value }}" @selected(old('kind') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="rf-subject" class="form-label main-font">In one line <span class="text-danger">*</span></label>
                            <input id="rf-subject" name="subject" class="form-control" maxlength="200" required
                                   value="{{ old('subject') }}" placeholder="e.g. A centre in Asansol is using the Council's logo">
                        </div>
                        <div class="col-12">
                            <label for="rf-details" class="form-label main-font">What happened <span class="text-danger">*</span></label>
                            <textarea id="rf-details" name="details" class="form-control" rows="6" maxlength="4000" required
                                      placeholder="Dates, amounts, what was said or promised, and anything you were shown.">{{ old('details') }}</textarea>
                            <div class="form-text">Write in Bengali, Hindi or English &mdash; whichever is easier.</div>
                        </div>
                        <div class="col-md-4">
                            <label for="rf-centre" class="form-label main-font">Centre or institute name</label>
                            <input id="rf-centre" name="about_centre" class="form-control" maxlength="200" value="{{ old('about_centre') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="rf-person" class="form-label main-font">Person's name, if you know it</label>
                            <input id="rf-person" name="about_person" class="form-control" maxlength="200" value="{{ old('about_person') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="rf-doc" class="form-label main-font">Certificate / enrollment number</label>
                            <input id="rf-doc" name="about_document" class="form-control" maxlength="100" value="{{ old('about_document') }}">
                        </div>
                        <div class="col-md-6">
                            <label for="rf-evidence" class="form-label main-font">Attach proof</label>
                            <input id="rf-evidence" type="file" name="evidence" class="form-control" accept="application/pdf,image/jpeg,image/png">
                            <div class="form-text">A receipt, a screenshot, a photo of the document. PDF, JPG or PNG, up to 5 MB.</div>
                        </div>

                        <div class="col-12">
                            <hr>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="rf-anon" name="is_anonymous" @checked(old('is_anonymous'))>
                                <label class="form-check-label main-font" for="rf-anon">
                                    Report this anonymously. <span class="text-muted">Your name, phone number and email are then not saved at all, and the office cannot come back to you.</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="rf-name" class="form-label main-font">Your name</label>
                            <input id="rf-name" name="reporter_name" class="form-control" maxlength="120" value="{{ old('reporter_name') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="rf-phone" class="form-label main-font">Your phone number</label>
                            <input id="rf-phone" name="reporter_phone" class="form-control" maxlength="20" value="{{ old('reporter_phone') }}" placeholder="10-digit mobile">
                        </div>
                        <div class="col-md-4">
                            <label for="rf-email" class="form-label main-font">Your email address</label>
                            <input id="rf-email" type="email" name="reporter_email" class="form-control" maxlength="150" value="{{ old('reporter_email') }}">
                        </div>
                        <div class="col-12">
                            <p class="small text-muted main-font">
                                The Council uses what you send only to check the report. It is not published, and it is not
                                passed to the centre or person you name except where the law requires it.
                            </p>
                            <button type="submit" class="btn web-btn-3 fze-1 font-500 rounded-2 shadow-sm px-4">
                                <i class="bi bi-send me-1"></i>Send the report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <x-Footer />
    @section('extrajs')
    <script>
        // Anonymous means the contact boxes are not there to fill in at all.
        (function () {
            var anon = document.getElementById('rf-anon');
            var boxes = ['rf-name', 'rf-phone', 'rf-email'].map(function (id) { return document.getElementById(id); });
            if (!anon) { return; }
            function sync() {
                boxes.forEach(function (b) {
                    if (!b) { return; }
                    b.disabled = anon.checked;
                    if (anon.checked) { b.value = ''; }
                });
            }
            anon.addEventListener('change', sync);
            sync();
        })();
    </script>
    @endsection
</x-DefaultLayout>
