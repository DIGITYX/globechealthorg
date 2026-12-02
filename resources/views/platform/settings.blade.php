<x-platform-layout title="Settings">
    <form method="POST" action="{{ route('platform-settings-save') }}" enctype="multipart/form-data" class="pf-card" style="max-width:760px">
        @csrf
        <h2>Payment details shown to institutes</h2>
        <p class="small text-secondary">Institute admins see these on their "My plan" page when they renew. Leave a field empty to hide it.</p>
        <div class="row g-2">
            @foreach($keys as $k => $label)
                @if($k === 'pay_note')
                    <div class="col-12"><label class="form-label small fw-semibold" for="{{ $k }}">{{ $label }}</label><textarea class="form-control" id="{{ $k }}" name="{{ $k }}" rows="3" maxlength="600">{{ old($k, $pay[$k]) }}</textarea></div>
                @else
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="{{ $k }}">{{ $label }}</label><input class="form-control" id="{{ $k }}" name="{{ $k }}" value="{{ old($k, $pay[$k]) }}" maxlength="190"></div>
                @endif
            @endforeach
            <div class="col-12">
                <label class="form-label small fw-semibold" for="qr">UPI QR code <span class="text-secondary fw-normal">(PNG, JPG or WEBP, up to 2 MB)</span></label>
                <div class="d-flex align-items-center gap-3">
                    @if($pay['pay_qr'])<img src="{{ asset($pay['pay_qr']) }}" alt="Current QR code" style="height:96px;width:96px;object-fit:contain" class="border rounded">@endif
                    <input type="file" class="form-control" id="qr" name="qr" accept=".png,.jpg,.jpeg,.webp">
                    @if($pay['pay_qr'])<div class="form-check text-nowrap"><input class="form-check-input" type="checkbox" id="rq" name="remove_qr" value="1"><label class="form-check-label small" for="rq">Remove</label></div>@endif
                </div>
            </div>
        </div>
        <button class="btn btn-pf mt-3" type="submit">Save</button>
    </form>
</x-platform-layout>
