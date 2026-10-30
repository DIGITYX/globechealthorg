{{-- One field of the online affiliation form. Everything (label, type,
     required marker, hint, options, file accept) comes from
     AffiliationApplication::steps(), the same list the server validates and the
     admin review renders. Types: text/email/tel/date/year/number/area/select/
     radio/file/consent, plus the section heading, note, review box, the
     infrastructure table and the two repeaters. --}}
@php
    $afKey = $field['k'] ?? null;
    $afType = $field['t'] ?? 'text';
    $afWide = !empty($field['w']);
    $afRequired = !empty($field['r']);
    $afOptions = $field['o'] ?? [];
    $afHint = $field['h'] ?? '';
    $afAccept = $field['acc'] ?? \App\Models\AffiliationApplication::DOC_ACCEPT;
@endphp

@if(isset($field['sec']))
<div class="af-sec">{{ $field['sec'] }}</div>
@elseif(isset($field['note']))
<div class="af-full"><div class="af-bnote" style="margin:0 0 14px">{{ $field['note'] }}</div></div>
@elseif(isset($field['rev']))
<div class="af-full"><div class="af-review" id="af-review"></div></div>
@elseif(isset($field['tbl']))
{{-- Infrastructure grid: one row per facility, one column per measure. --}}
<div class="af-fld af-full" data-k="infra" data-t="tbl">
    <div class="af-tw">
        <table class="af-it">
            <thead>
                <tr>
                    <th>Particulars</th>
                    @foreach(\App\Models\AffiliationApplication::infraCols() as $afColKey => $afColLabel)
                    <th>{{ $afColLabel }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach(\App\Models\AffiliationApplication::infraRows() as $afRowKey => $afRowLabel)
                <tr>
                    <th scope="row">{{ $afRowLabel }}</th>
                    @foreach(\App\Models\AffiliationApplication::infraCols() as $afColKey => $afColLabel)
                    <td data-l="{{ $afColLabel }}">
                        <input type="number" min="0" name="inf_{{ $afRowKey }}_{{ $afColKey }}" aria-label="{{ $afRowLabel }} {{ $afColLabel }}">
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@elseif(isset($field['rep']))
{{-- Repeater: staff / governing body rows. Row 1 is rendered here; the
     "Add" button below clones the matching <template>. --}}
@php($afRep = $field['rep'])
@php($afRow = ['name' => ''])
<div class="af-fld af-full af-rep" data-k="{{ $afRep }}" data-t="rep" data-r="{{ $afRequired ? 1 : 0 }}">
    <div class="af-lb">{{ $field['l'] }}@if($afRequired) <span class="af-rq">*</span>@endif
        @if($afHint)<span class="af-hint">{{ $afHint }}</span>@endif
    </div>
    <div class="af-reps">
        <div class="af-rrow">
            <div class="af-rg">
                @foreach($field['cols'] as $afCol)
                <div>
                    @if(is_array($afCol[2]))
                    <select name="{{ $afRep }}[0][{{ $afCol[0] }}]" aria-label="{{ $afCol[1] }}">
                        <option value="">{{ $afCol[1] }}</option>
                        @foreach($afCol[2] as $afOpt)
                        <option>{{ $afOpt }}</option>
                        @endforeach
                    </select>
                    @else
                    <input type="{{ $afCol[2] }}" name="{{ $afRep }}[0][{{ $afCol[0] }}]" placeholder="{{ $afCol[1] }}" aria-label="{{ $afCol[1] }}">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <button type="button" class="af-btn af-btn-o af-add-row" data-rep="{{ $afRep }}" style="padding:9px 18px;font-size:13px">{{ $field['add'] ?? '+ Add' }}</button>
    <div class="af-em">At least one entry (name) is required</div>

    <template class="af-row-template">
        <div class="af-rrow">
            <button type="button" class="af-rm" aria-label="Remove row">✕</button>
            <div class="af-rg">
                @foreach($field['cols'] as $afCol)
                <div>
                    @if(is_array($afCol[2]))
                    <select name="{{ $afRep }}[0][{{ $afCol[0] }}]" aria-label="{{ $afCol[1] }}">
                        <option value="">{{ $afCol[1] }}</option>
                        @foreach($afCol[2] as $afOpt)
                        <option>{{ $afOpt }}</option>
                        @endforeach
                    </select>
                    @else
                    <input type="{{ $afCol[2] }}" name="{{ $afRep }}[0][{{ $afCol[0] }}]" placeholder="{{ $afCol[1] }}" aria-label="{{ $afCol[1] }}">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </template>
</div>
@elseif($afType === 'consent')
<div class="af-fld af-full {{ $afWide ? 'af-full' : '' }}" data-k="{{ $afKey }}" data-t="consent" data-r="1">
    <label class="af-cons">
        <input type="checkbox" name="{{ $afKey }}" value="Yes">
        <span>{{ $field['l'] }} <span class="af-rq">*</span></span>
    </label>
    <div class="af-em">Please tick this declaration</div>
</div>
@else
<div class="af-fld {{ $afWide ? 'af-full' : '' }} {{ !empty($field['s']) ? 'af-cond' : '' }}"
     data-k="{{ $afKey }}" data-t="{{ $afType }}" data-r="{{ $afRequired ? 1 : 0 }}"
     @if(!empty($field['s'])) data-s="{{ $field['s'] }}" @endif
     {{-- r_if: required only while the named field has a value (e.g. the
          receipt no. and payment date once a payment mode is chosen). --}}
     @if(!empty($field['r_if'])) data-rqif="{{ $field['r_if'] }}" data-rmsg="{{ $field['r_msg'] ?? '' }}" @endif>
    @if($afType === 'radio' || $afType === 'file')
    <div class="af-lb">{{ $field['l'] }}@if($afRequired) <span class="af-rq">*</span>@endif
        @if($afHint)<span class="af-hint">{{ $afHint }}</span>@endif
    </div>
    @else
    <label class="af-lb" for="af-{{ $afKey }}">{{ $field['l'] }}@if($afRequired) <span class="af-rq">*</span>@endif
        @if($afHint)<span class="af-hint">{{ $afHint }}</span>@endif
    </label>
    @endif

    @if($afType === 'area')
    <textarea name="{{ $afKey }}" id="af-{{ $afKey }}" @if(!empty($field['uc'])) data-uc="1" style="text-transform:uppercase" @endif></textarea>
    @elseif($afType === 'select')
    <select name="{{ $afKey }}" id="af-{{ $afKey }}">
        <option value="">Select…</option>
        @foreach($afOptions as $afOpt)
        <option>{{ $afOpt }}</option>
        @endforeach
    </select>
    @elseif($afType === 'radio')
    <div class="af-opts">
        @foreach($afOptions as $afOpt)
        <label class="af-opt">
            <input type="radio" name="{{ $afKey }}" value="{{ $afOpt }}">
            <span>{{ $afOpt }}</span>
        </label>
        @endforeach
    </div>
    @elseif($afType === 'file')
    <label class="af-upl">
        <input type="file" name="{{ $afKey }}{{ !empty($field['multi']) ? '[]' : '' }}" accept="{{ $afAccept }}"{{ !empty($field['multi']) ? ' multiple' : '' }}{{ !empty($field['img']) ? ' data-img="1"' : '' }}>
        <span>📎 <b>Click to upload</b> or drag &amp; drop</span>
    </label>
    <div class="af-fl"></div>
    @else
    <input type="{{ $afType === 'year' ? 'number' : $afType }}" name="{{ $afKey }}" id="af-{{ $afKey }}"
           @if(!empty($field['uc'])) data-uc="1" style="text-transform:uppercase" @endif
           @if($afType === 'tel') inputmode="tel" @endif
           @if($afType === 'year') min="1950" max="{{ now()->year }}" @endif>
    @endif

    <div class="af-em">This field is required</div>
</div>
@endif
