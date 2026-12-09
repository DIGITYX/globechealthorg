<x-panel-page title="New fellowship admission" :back="route('center-dashboard')" back-label="Centre dashboard">
    <div class="mb-3"><a href="{{ route('centre-fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Fellowship admissions</a></div>
    <form method="POST" action="{{ route('centre-fellowship-store') }}" enctype="multipart/form-data" class="pp-card">
        @csrf
        <p class="small text-muted">Your wallet balance: <strong>₹{{ number_format($balance, 2) }}</strong>. The fee shown for the course is taken from the wallet when the Council approves the application.</p>
        @include('fellowship._fields', ['fellow' => null, 'fees' => $fees, 'feeNote' => 'Fee charged to your wallet on approval'])
        <div class="mt-4"><button type="submit" class="btn btn-brand"><i class="bi bi-send me-1" aria-hidden="true"></i>Send for approval</button></div>
    </form>
</x-panel-page>
