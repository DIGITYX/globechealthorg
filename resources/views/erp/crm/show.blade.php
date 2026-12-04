<x-panel-page :title="'Enquiry — ' . $l->name" :back="route('erp-crm')" back-label="All enquiries">
    @php
        $stages = \App\Support\LeadService::STAGES;
        $sources = \App\Support\LeadService::SOURCES;
        $key = \App\Support\LeadService::phoneKey($l->phone);
        $wa = 'https://wa.me/91' . $key . '?text=' . rawurlencode('Namaskar ' . $l->name . ', this is ' . config('organization.name.en') . '. Thank you for your enquiry' . ($l->course_interest ? ' about ' . $l->course_interest : '') . '. ');
        $icons = ['note' => 'bi-sticky', 'call' => 'bi-telephone', 'whatsapp' => 'bi-whatsapp', 'email' => 'bi-envelope', 'visit' => 'bi-geo-alt', 'stage' => 'bi-flag', 'system' => 'bi-info-circle'];
        $fu = $l->next_followup_at ? \Illuminate\Support\Carbon::parse($l->next_followup_at, 'UTC')->tz($tz) : null;
    @endphp
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="me-auto">
                <div><strong style="font-size:1.1rem">{{ $l->name }}</strong> <span class="badge text-bg-light border">{{ $stages[$l->stage] ?? $l->stage }}</span></div>
                <div class="small text-muted">{{ $l->phone }}@if($l->email) · {{ $l->email }}@endif · {{ $sources[$l->source] ?? $l->source }}@if($l->source_ref) ({{ $l->source_ref }})@endif · since {{ \Illuminate\Support\Carbon::parse($l->created_at)->format('d M Y') }}</div>
            </div>
            <a class="btn btn-sm btn-outline-secondary" href="tel:+91{{ $key }}"><i class="bi bi-telephone me-1"></i>Call</a>
            <a class="btn btn-sm btn-success" href="{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
            @if($l->email)<a class="btn btn-sm btn-outline-secondary" href="mailto:{{ $l->email }}"><i class="bi bi-envelope me-1"></i>Email</a>@endif
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="pp-card mb-3">
                <h2>Stage &amp; follow-up</h2>
                <form method="POST" action="{{ route('erp-lead-update', $l->id) }}" class="row g-2">
                    @csrf
                    <div class="col-6"><label class="form-label small" for="ls">Stage</label><select class="form-select form-select-sm" id="ls" name="stage">@foreach($stages as $k => $v)<option value="{{ $k }}" {{ $l->stage === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="lf">Next follow-up</label><input type="datetime-local" class="form-control form-control-sm" id="lf" name="followup_local" value="{{ $fu ? $fu->format('Y-m-d\TH:i') : '' }}"></div>
                    <div class="col-12"><label class="form-label small" for="lr">If lost, why</label><input class="form-control form-control-sm" id="lr" name="lost_reason" value="{{ $l->lost_reason }}" maxlength="250" placeholder="e.g. fees too high, joined elsewhere"></div>
                    <div class="col-12"><label class="form-label small" for="la">If admitted, enrollment / application no.</label><input class="form-control form-control-sm" id="la" name="admitted_enrollment" value="{{ $l->admitted_enrollment }}" maxlength="100"></div>
                    <div class="col-12"><label class="form-label small" for="lo">Owner</label><select class="form-select form-select-sm" id="lo" name="owner_staff_id"><option value="">Nobody</option>@foreach($counsellors as $c)<option value="{{ $c->id }}" {{ (int) $l->owner_staff_id === (int) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small" for="lc">Course of interest</label><input class="form-control form-control-sm" id="lc" name="course_interest" list="crm-courses2" value="{{ $l->course_interest }}" maxlength="250"><datalist id="crm-courses2">@foreach($courses as $c)<option value="{{ $c }}">@endforeach</datalist></div>
                    <div class="col-6"><label class="form-label small" for="lt">City</label><input class="form-control form-control-sm" id="lt" name="city" value="{{ $l->city }}" maxlength="120"></div>
                    <div class="col-6"><label class="form-label small" for="le">Email</label><input type="email" class="form-control form-control-sm" id="le" name="email" value="{{ $l->email }}" maxlength="250"></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Save</button></div>
                </form>
                @if($counsellors->isEmpty())<p class="small text-muted mt-2 mb-0">To assign leads, create staff with the role "Admission Counsellor" in Staff &amp; Roles.</p>@endif
            </div>
            @if(in_array($l->stage, ['applied', 'interested', 'counselling'], true))
            <div class="pp-card mb-3 small">
                <strong>Ready to apply?</strong> Share the online admission link: <a href="{{ route('online-application') }}" target="_blank" rel="noopener">{{ route('online-application') }}</a>
            </div>
            @endif
        </div>
        <div class="col-lg-7">
            @if(!in_array($l->stage, ['admitted'], true))
            <div class="pp-card mb-3">
                <h2>Phone call result</h2>
                @if($l->call_count)<p class="small text-muted mb-2">{{ $l->call_count }} call(s) so far @if($l->last_outcome) · last: {{ \App\Support\Telecalling::OUTCOMES[$l->last_outcome][0] ?? $l->last_outcome }}@endif.</p>@endif
                @include('erp.crm._call-form', ['lead' => $l, 'outcomes' => \App\Support\Telecalling::OUTCOMES, 'from' => 'lead'])
            </div>
            @endif
            <div class="pp-card mb-3">
                <h2>Log something else</h2>
                <form method="POST" action="{{ route('erp-lead-activity', $l->id) }}" class="row g-2">
                    @csrf
                    <div class="col-md-4"><label class="visually-hidden" for="at">Type</label><select class="form-select form-select-sm" id="at" name="type"><option value="whatsapp">WhatsApp</option><option value="call">Phone call (other)</option><option value="email">Email</option><option value="visit">Visit / counselling</option><option value="note">Note</option></select></div>
                    <div class="col-md-8"><label class="visually-hidden" for="ab">What happened</label><input class="form-control form-control-sm" id="ab" name="body" required maxlength="2000" placeholder="e.g. Called, wants fee details, will visit Saturday"></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Add to timeline</button></div>
                </form>
            </div>
            <div class="pp-card">
                <h2>Timeline</h2>
                <ol class="list-unstyled mb-0">
                    @foreach($acts as $a)
                        <li class="d-flex gap-2 py-2 border-bottom">
                            <i class="bi {{ $icons[$a->type] ?? 'bi-dot' }} text-secondary" aria-hidden="true"></i>
                            <div class="small flex-grow-1"><div style="white-space:pre-line">{{ $a->body }}</div><div class="text-muted">{{ \Illuminate\Support\Carbon::parse($a->created_at, 'UTC')->tz($tz)->format('d M Y, h:i A') }}@if($a->by_type) · {{ \App\Support\ExamActor::label($a->by_type, $a->by_id) }}@endif</div></div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</x-panel-page>
