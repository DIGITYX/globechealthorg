@include('support._style')
{{-- Grievances page: send a grievance online (Help & support, category "grievance"; only the admin sees it). --}}
<div class="hd border-top mt-4 pt-3">
    <h2 class="h5 fw-bold">Submit a grievance online</h2>
    <p class="mb-2">Your grievance goes only to the admin office. You get a reference number, can follow the answer and reply, and receive an email when it is answered.</p>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-brand" href="{{ route('support', ['category' => 'grievance']) }}"><i class="bi bi-person me-1"></i>I am a student</a>
        <a class="btn btn-outline-secondary" href="{{ route('center-dashboard') }}#open={{ rawurlencode(parse_url(route('center-support', ['category' => 'grievance']), PHP_URL_PATH) . '?category=grievance') }}"><i class="bi bi-building me-1"></i>I am a study centre</a>
    </div>
</div>
