@php($v = fn ($k, $d = null) => old($k, isset($a) ? ($a->{$k} ?? $d) : $d))
<div class="row g-2">
    <div class="col-md-8"><label class="form-label small mb-0" for="an">Name</label><input class="form-control form-control-sm" id="an" name="name" value="{{ $v('name') }}" required maxlength="150" placeholder="e.g. Dell laptop, Microscope, Steel almirah"></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="acode">Code (empty = automatic)</label><input class="form-control form-control-sm" id="acode" name="code" value="{{ $v('code') }}" maxlength="30" placeholder="AST-00001"></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="acat">Category</label><input class="form-control form-control-sm" id="acat" name="category" value="{{ $v('category') }}" required maxlength="60" list="asset-cats">
        <datalist id="asset-cats">@foreach($categories as $c)<option value="{{ $c }}">@endforeach</datalist></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="abm">Brand / model</label><input class="form-control form-control-sm" id="abm" name="brand_model" value="{{ $v('brand_model') }}" maxlength="150"></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="asn">Serial no.</label><input class="form-control form-control-sm" id="asn" name="serial_no" value="{{ $v('serial_no') }}" maxlength="100"></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="aloc">Location</label><input class="form-control form-control-sm" id="aloc" name="location" value="{{ $v('location') }}" maxlength="150" list="asset-locs" placeholder="Room / lab / office">
        <datalist id="asset-locs">@foreach($locations as $l)<option value="{{ $l }}">@endforeach</datalist></div>
    <div class="col-md-4"><label class="form-label small mb-0" for="acu">Custodian (who looks after it)</label><input class="form-control form-control-sm" id="acu" name="custodian" value="{{ $v('custodian') }}" maxlength="120"></div>
    <div class="col-md-2"><label class="form-label small mb-0" for="aq">Quantity</label><input type="number" class="form-control form-control-sm" id="aq" name="quantity" value="{{ $v('quantity', 1) }}" min="1" max="10000"></div>
    <div class="col-md-2"><label class="form-label small mb-0" for="acond">Condition</label><select class="form-select form-select-sm" id="acond" name="condition">@foreach($conditions as $k => $l)<option value="{{ $k }}" @selected($v('condition', 'good') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="apd">Purchase date</label><input type="date" class="form-control form-control-sm" id="apd" name="purchase_date" value="{{ $v('purchase_date') }}"></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="acost">Cost (₹, total)</label><input type="number" step="0.01" min="0" class="form-control form-control-sm" id="acost" name="cost" value="{{ $v('cost') }}"></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="alife">Useful life (years)</label><input type="number" min="1" max="50" class="form-control form-control-sm" id="alife" name="life_years" value="{{ $v('life_years', 5) }}"></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="aven">Vendor</label><input class="form-control form-control-sm" id="aven" name="vendor" value="{{ $v('vendor') }}" maxlength="150"></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="aw">Warranty until</label><input type="date" class="form-control form-control-sm" id="aw" name="warranty_until" value="{{ $v('warranty_until') }}"></div>
    <div class="col-md-3"><label class="form-label small mb-0" for="ans">Next service</label><input type="date" class="form-control form-control-sm" id="ans" name="next_service_on" value="{{ $v('next_service_on') }}"></div>
    <div class="col-md-6"><label class="form-label small mb-0" for="abill">Bill (PDF or photo, max 5 MB)</label><input type="file" class="form-control form-control-sm" id="abill" name="bill" accept=".pdf,.jpg,.jpeg,.png"></div>
    <div class="col-12"><label class="form-label small mb-0" for="anotes">Notes</label><input class="form-control form-control-sm" id="anotes" name="notes" value="{{ $v('notes') }}" maxlength="500"></div>
</div>
