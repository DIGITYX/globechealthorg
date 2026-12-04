<x-panel-page title="Telecalling — call queue" :back="route('erp-crm')" back-label="Admission enquiries">
    @php
        $stages = \App\Support\LeadService::STAGES;
        $key = $lead ? \App\Support\LeadService::phoneKey($lead->phone) : null;
        $giveUp = \App\Support\Telecalling::GIVE_UP_AFTER;
        $when = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v, 'UTC')->tz($tz)->format('d M, h:i A') : '—';
    @endphp
    <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
        <span class="badge text-bg-light border fs-6">Today: {{ $today['calls'] }} call(s) · {{ $today['connected'] }} talked · {{ $today['minutes'] }} min</span>
        <span class="badge text-bg-light border fs-6">{{ $queue->count() }}{{ $queue->count() >= 50 ? '+' : '' }} to call</span>
        <span class="ms-auto"></span>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-call-scripts') }}"><i class="bi bi-card-text me-1"></i>Call scripts</a>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-call-report') }}"><i class="bi bi-bar-chart me-1"></i>Call report</a>
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            @if(!$lead)
                <div class="pp-card text-center py-5"><i class="bi bi-check2-all fs-1 text-success"></i><h2 class="mt-2">No calls due right now</h2>
                    <p class="text-muted mb-0">Overdue and today's follow-ups, and new enquiries never called, show up here.</p></div>
            @else
                <div class="pp-card mb-3">
                    <div class="d-flex flex-wrap gap-2 align-items-start">
                        <div class="me-auto">
                            <div class="fs-5 fw-bold">{{ $lead->name }} <span class="badge text-bg-light border fw-normal">{{ $stages[$lead->stage] ?? $lead->stage }}</span></div>
                            <div class="small text-muted">{{ $lead->course_interest ?: 'Course not known' }}@if($lead->city) · {{ $lead->city }}@endif · since {{ \Illuminate\Support\Carbon::parse($lead->created_at)->format('d M Y') }}</div>
                            <div class="small">Calls so far: <strong>{{ $lead->call_count }}</strong>@if($lead->last_outcome) · last: {{ $outcomes[$lead->last_outcome][0] ?? $lead->last_outcome }} ({{ $when($lead->last_called_at) }})@endif
                                @if($lead->next_followup_at) · due {{ $when($lead->next_followup_at) }}@endif · {{ $ownerName ? 'Owner: ' . $ownerName : 'No owner yet' }}</div>
                            @if($lead->no_answer_streak >= $giveUp)<div class="small text-danger mt-1">{{ $lead->no_answer_streak }} calls in a row not answered. If this one fails too, think about closing it as Lost.</div>@endif
                        </div>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-lead', $lead->id) }}" title="Full enquiry"><i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                    <div class="d-flex flex-wrap gap-2 my-3">
                        <a class="btn btn-lg btn-success" href="tel:+91{{ $key }}"><i class="bi bi-telephone-fill me-2"></i>Call {{ $lead->phone }}</a>
                        <a class="btn btn-lg btn-outline-success" href="https://wa.me/91{{ $key }}?text={{ rawurlencode('Namaskar ' . $lead->name . ', this is ' . $actor['name'] . ' from ' . config('organization.name.en') . '. I tried to call you about your admission enquiry' . ($lead->course_interest ? ' (' . $lead->course_interest . ')' : '') . '. When can I call you?') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i>WhatsApp</a>
                    </div>
                    <p class="small text-muted">On a phone, the Call button opens your dialler. On a computer, dial the number from your phone. Then save what happened below.</p>
                    @include('erp.crm._call-form', ['from' => 'queue'])
                    <form method="POST" action="{{ route('erp-call-skip', $lead->id) }}" class="mt-2">@csrf<button class="btn btn-sm btn-link text-muted p-0" type="submit">Skip for now (stays in the list)</button></form>
                </div>
                @if($scripts->isNotEmpty())
                    <div class="pp-card mb-3">
                        <h2>What to say</h2>
                        @foreach($scripts as $s)
                            <details class="mb-2" {{ $loop->first ? 'open' : '' }}><summary class="fw-semibold">{{ $s->title }}@if($s->course) <span class="badge text-bg-light border fw-normal">{{ $s->course }}</span>@endif</summary>
                                <div class="small mt-1" style="white-space:pre-line">{{ $s->text }}</div></details>
                        @endforeach
                    </div>
                @elseif($actor['type'] === 'admin')
                    <div class="pp-card mb-3 small">No call scripts yet. <a href="{{ route('erp-call-scripts') }}">Write one</a> so every counsellor says the same right things.</div>
                @endif
                @if($history->isNotEmpty())
                    <div class="pp-card mb-3">
                        <h2>Earlier calls</h2>
                        @foreach($history as $h)
                            <div class="small border-top py-1"><strong>{{ $outcomes[$h->outcome][0] ?? $h->outcome }}</strong>@if($h->minutes) · {{ $h->minutes }} min @endif — {{ $when($h->created_at) }} · {{ \App\Support\ExamActor::label($h->by_type, $h->by_id) }}@if($h->note)<div>{{ $h->note }}</div>@endif</div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
        <div class="col-lg-5">
            <div class="pp-card">
                <h2>Call list</h2>
                @if($actor['type'] === 'staff')<p class="small text-muted">Your enquiries and ones nobody has taken yet. Calling an untaken enquiry makes it yours.</p>@endif
                <div class="list-group list-group-flush">
                    @forelse($queue as $q)
                        <a href="{{ route('erp-calls', ['lead' => $q->id]) }}" class="list-group-item list-group-item-action px-1 {{ $lead && $lead->id === $q->id ? 'active' : '' }}">
                            <div class="d-flex justify-content-between gap-2"><strong>{{ $q->name }}</strong>
                                <span class="badge {{ ['text-bg-danger', 'text-bg-warning', 'text-bg-primary'][$q->bucket] }}">{{ ['Overdue', 'Today', 'New'][$q->bucket] }}</span></div>
                            <div class="small {{ $lead && $lead->id === $q->id ? '' : 'text-muted' }}">{{ $q->course_interest ?: '—' }}@if($q->next_followup_at) · {{ $when($q->next_followup_at) }}@endif @if($q->call_count) · {{ $q->call_count }} call(s)@endif
                                @if($skipped->contains($q->id)) · skipped @endif @if($q->no_answer_streak >= $giveUp) · not reachable @endif</div>
                        </a>
                    @empty
                        <p class="small text-muted mb-0">Nothing to call.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-panel-page>
