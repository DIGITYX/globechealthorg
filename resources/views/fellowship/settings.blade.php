<x-panel-page title="Fellowship — Certificate & ID card settings" :back="route('admindashboard')" back-label="Admin panel">
    <div class="mb-3"><a href="{{ route('fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Fellows</a></div>
    <form method="POST" action="{{ route('fellowship-settings-save') }}" enctype="multipart/form-data">
        @csrf
        <div class="pp-card mb-3">
            <h2>Wording</h2>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="fs-tag" class="form-label">Tagline under the name</label>
                    <input id="fs-tag" name="tagline" class="form-control" required maxlength="200" value="{{ old('tagline', $s['tagline']) }}">
                </div>
                <div class="col-md-4">
                    <label for="fs-badge" class="form-label">Badge text (shield)</label>
                    <input id="fs-badge" name="badge_text" class="form-control" required maxlength="60" value="{{ old('badge_text', $s['badge_text']) }}">
                </div>
                <div class="col-md-6">
                    <label for="fs-type" class="form-label">Default fellowship type</label>
                    <input id="fs-type" name="fellowship_type" class="form-control" required maxlength="200" value="{{ old('fellowship_type', $s['fellowship_type']) }}">
                </div>
                <div class="col-md-3">
                    <label for="fs-place" class="form-label">Default place of issue</label>
                    <input id="fs-place" name="place_of_issue" class="form-control" required maxlength="120" value="{{ old('place_of_issue', $s['place_of_issue']) }}">
                </div>
                <div class="col-md-3">
                    <label for="fs-years" class="form-label">ID card valid for (years)</label>
                    <input id="fs-years" type="number" min="1" max="20" name="card_years" class="form-control" required value="{{ old('card_years', $s['card_years']) }}">
                </div>
                <div class="col-md-8">
                    <label for="fs-motto" class="form-label">Motto on the ID card footer</label>
                    <input id="fs-motto" name="card_motto" class="form-control" required maxlength="120" value="{{ old('card_motto', $s['card_motto']) }}">
                </div>
            </div>
        </div>

        <div class="pp-card mb-3">
            <h2>Signatures on the certificate</h2>
            <p class="small text-muted">Up to three. A slot with no name and no signature is left out. Without an uploaded signature, slot 1 uses the Controller of Examinations and slot 2 the Director (Academics) signature from <em>Add sign</em>. The stamp also comes from <em>Add sign</em>@if(!$stamp) (none uploaded yet)@endif.</p>
            <div class="row g-3">
                @for($i = 1; $i <= \App\Support\Fellowship::SIGNATORY_SLOTS; $i++)
                    @php $cur = collect($signatories)->firstWhere('slot', $i); @endphp
                    <fieldset class="col-md-4">
                        <legend class="fs-6 fw-bold">Signature {{ $i }}</legend>
                        <label for="fs-n{{ $i }}" class="form-label small">Name</label>
                        <input id="fs-n{{ $i }}" name="sign_{{ $i }}_name" class="form-control form-control-sm mb-2" maxlength="100" value="{{ old("sign_{$i}_name", $s["sign_{$i}_name"]) }}" placeholder="Dr. Name">
                        <label for="fs-t{{ $i }}" class="form-label small">Title</label>
                        <input id="fs-t{{ $i }}" name="sign_{{ $i }}_title" class="form-control form-control-sm mb-2" maxlength="100" value="{{ old("sign_{$i}_title", $s["sign_{$i}_title"]) }}">
                        <label for="fs-i{{ $i }}" class="form-label small">Signature image (PNG, transparent best)</label>
                        <input id="fs-i{{ $i }}" type="file" name="sign_{{ $i }}_image" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
                        @if($cur && $cur['image'])
                            <div class="mt-2 p-2 border rounded bg-white text-center"><img src="{{ $cur['image'] }}" alt="Signature {{ $i }}" style="max-height:44px;max-width:100%"></div>
                            @if($s["sign_{$i}_image"])
                                <div class="form-check mt-1"><input class="form-check-input" type="checkbox" value="1" name="sign_{{ $i }}_clear" id="fs-c{{ $i }}"><label class="form-check-label small" for="fs-c{{ $i }}">Remove uploaded signature</label></div>
                            @endif
                        @endif
                    </fieldset>
                @endfor
                <div class="col-md-4">
                    <label for="fs-card" class="form-label">Signature on the ID card</label>
                    <select id="fs-card" name="card_sign_slot" class="form-select form-select-sm">
                        @for($i = 1; $i <= 3; $i++)<option value="{{ $i }}" @selected((string) old('card_sign_slot', $s['card_sign_slot']) === (string) $i)>Signature {{ $i }}</option>@endfor
                    </select>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-brand"><i class="bi bi-check2 me-1" aria-hidden="true"></i>Save settings</button>
    </form>
</x-panel-page>
