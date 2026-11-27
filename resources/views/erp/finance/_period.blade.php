{{-- Period picker (inside a GET form). Custom dates show only for "Custom". --}}
<div class="col-sm-5"><label class="form-label small" for="pp-{{ $dir ?? 'r' }}">Period</label>
    <select class="form-select form-select-sm" id="pp-{{ $dir ?? 'r' }}" name="period" onchange="this.form.querySelectorAll('.pp-custom').forEach(function(e){e.style.display=this.value==='custom'?'':'none'}.bind(this))">
        @foreach($periods as $k => $v)<option value="{{ $k }}" {{ request('period', 'this_month') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach
    </select></div>
<div class="col-sm-3 pp-custom" style="{{ request('period') === 'custom' ? '' : 'display:none' }}"><label class="form-label small" for="pf">From</label><input type="date" class="form-control form-control-sm" id="pf" name="from" value="{{ $from }}"></div>
<div class="col-sm-3 pp-custom" style="{{ request('period') === 'custom' ? '' : 'display:none' }}"><label class="form-label small" for="pt">To</label><input type="date" class="form-control form-control-sm" id="pt" name="to" value="{{ $to }}"></div>
<div class="col-sm-auto"><button class="btn btn-sm btn-brand" type="submit">Show</button></div>
