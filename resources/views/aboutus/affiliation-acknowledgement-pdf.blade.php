{{-- PDF acknowledgement handed to an applicant right after the online
     affiliation form is submitted. Built from the stored application (payload +
     files), so it reprints the form with its answers — not the web page around
     it. Reached through the signed URL from AffiliationController::Store(). --}}
@php
    $appSteps = \App\Models\AffiliationApplication::steps();
    $appPayload = $application->payload ?? [];

    // The logo uploaded with the application, embedded so DomPDF does not need
    // to fetch it over HTTP.
    $appLogo = $application->filesFor('logo')[0] ?? null;
    $appLogoData = null;
    if ($appLogo) {
        $appLogoFile = storage_path('app/public/' . ltrim($appLogo, '/'));
        if (is_file($appLogoFile)) {
            $appLogoData = 'data:' . (mime_content_type($appLogoFile) ?: 'image/jpeg') . ';base64,' . base64_encode(file_get_contents($appLogoFile));
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Affiliation Acknowledgement — {{ $application->reference }}</title>
<style>
    * { box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #2a1d1d; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .head { border-bottom: 3px solid #7a0000; margin-bottom: 12px; }
    .head td { padding: 0 0 10px; vertical-align: middle; }
    .head .logo { width: 70px; padding-right: 12px; }
    .head .logo img { width: 64px; height: 64px; object-fit: contain; }
    .council { font-size: 15px; font-weight: bold; color: #7a0000; }
    .doc { font-size: 11px; color: #6f5f5f; margin-top: 2px; }
    .meta { margin-bottom: 12px; }
    .meta td { padding: 3px 0; vertical-align: top; }
    .meta .k { width: 120px; color: #6f5f5f; }
    .meta .v { font-weight: bold; }
    .ref { color: #7a0000; font-size: 12px; letter-spacing: .5px; }
    .answers th, .answers td { border: 1px solid #c9b8b8; padding: 4px 7px; vertical-align: top; }
    .answers th { background: #f6e9e9; color: #7a0000; text-align: left; }
    .answers td.k { width: 38%; font-weight: bold; background: #fdf8f8; }
    .answers tr.sec td { background: #f2e4cf; color: #5a3b0e; font-weight: bold; font-size: 10.5px; }
    .note { margin-top: 14px; padding: 8px 10px; border-left: 3px solid #f59e2c; background: #fff8ec; font-size: 9.5px; }
    .sign { margin-top: 28px; width: 100%; }
    .sign td { width: 50%; font-size: 9.5px; color: #6f5f5f; padding-top: 26px; border-top: 1px dashed #c9b8b8; }
    .sign td + td { text-align: right; }
    .foot { margin-top: 16px; font-size: 8.5px; color: #8a7a7a; text-align: center; }
</style>
</head>
<body>
    <table class="head">
        <tr>
            @if($appLogoData)
            <td class="logo"><img src="{{ $appLogoData }}" alt="Institute Logo"></td>
            @endif
            <td>
                <div class="council">{{ org_name('Globe Allied Healthcare Skill Council') }} ({{ org_short('GAHSC') }})</div>
                @php
                    $__orgHiBn = public_path('assets/images/org-name-hi-bn.png');
                @endphp
                @if(is_file($__orgHiBn))<div style="margin:1px 0 2px;"><img src="data:image/png;base64,{{ base64_encode(file_get_contents($__orgHiBn)) }}" alt="" style="height:26px;"></div>@endif
                <div class="doc">Application for Affiliation — Acknowledgement</div>
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td class="k">Reference No.</td>
            <td class="v ref">{{ $application->reference }}</td>
            <td class="k">Submitted On</td>
            <td class="v">{{ $application->created_at?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
            <td class="k">Organization</td>
            <td class="v">{{ $application->org_name ?: '—' }}</td>
            <td class="k">Status</td>
            <td class="v">{{ $application->statusLabel() }}</td>
        </tr>
    </table>

    <table class="answers">
        @foreach($appSteps as $appStep)
        <tr class="sec"><td colspan="2">{{ $appStep['n'] }}</td></tr>
        @foreach($appStep['f'] as $appField)
            @if(!empty($appField['k']))
                @php
                    $appKey = $appField['k'];
                    $appType = $appField['t'] ?? 'text';
                    $appValue = $appPayload[$appKey] ?? null;
                    $appPaths = $appType === 'file' ? $application->filesFor($appKey) : [];
                @endphp
                @if($appType === 'file')
                    @if($appPaths)
                    <tr>
                        <td class="k">{{ $appField['l'] }}</td>
                        <td>{{ count($appPaths) }} file(s) uploaded: {{ collect($appPaths)->map(fn ($path) => basename($path))->implode(', ') }}</td>
                    </tr>
                    @endif
                @elseif(is_scalar($appValue) && trim((string) $appValue) !== '')
                    <tr>
                        <td class="k">{{ $appField['l'] }}</td>
                        <td>{{ $appValue }}</td>
                    </tr>
                @endif
            @elseif(!empty($appField['tbl']))
                @foreach(\App\Models\AffiliationApplication::infraRows() as $appRowKey => $appRowLabel)
                    @php
                        $appCells = [];
                        foreach (\App\Models\AffiliationApplication::infraCols() as $appColKey => $appColLabel) {
                            $appCell = $appPayload['inf_' . $appRowKey . '_' . $appColKey] ?? '';
                            if (trim((string) $appCell) !== '') {
                                $appCells[] = $appColLabel . ': ' . $appCell;
                            }
                        }
                    @endphp
                    @if($appCells)
                    <tr>
                        <td class="k">{{ $appRowLabel }}</td>
                        <td>{{ implode(' · ', $appCells) }}</td>
                    </tr>
                    @endif
                @endforeach
            @elseif(!empty($appField['rep']))
                @php
                    $appRows = $appPayload[$appField['rep']] ?? [];
                @endphp
                @if(is_array($appRows) && count($appRows))
                    @foreach($appRows as $appI => $appRow)
                    @php
                        $appBits = [];
                        foreach ($appField['cols'] as $appCol) {
                            $appColValue = $appRow[$appCol[0]] ?? '';
                            if (trim((string) $appColValue) !== '') {
                                $appBits[] = $appCol[1] . ': ' . $appColValue;
                            }
                        }
                    @endphp
                    <tr>
                        <td class="k">{{ $appField['l'] }} — {{ $appI + 1 }}</td>
                        <td>{{ implode(' · ', $appBits) }}</td>
                    </tr>
                    @endforeach
                @endif
            @endif
        @endforeach
        @endforeach
    </table>

    <div class="note">
        <b>Please Note:</b> This acknowledgement confirms receipt of the application only. The Council will verify
        all documents and then arrange an inspection of the institute. The affiliation certificate is provided
        after verification, inspection and receipt of the affiliation fee. Keep this reference number for all
        future communication.
    </div>

    <table class="sign">
        <tr>
            <td>Date: {{ $application->value('dec_date') ? \Carbon\Carbon::parse($application->value('dec_date'))->format('d/m/Y') : '—' }}</td>
            <td>Place: {{ $application->value('dec_place') ?: '—' }}</td>
        </tr>
        <tr>
            <td colspan="2" style="border-top:0;padding-top:4px;text-align:left;">
                Signature of Head of Organization with Seal (uploaded with the application)
            </td>
        </tr>
    </table>

    <div class="foot">
        Computer-generated acknowledgement · {{ $application->reference }} ·
        {{ org_name('Globe Allied Healthcare Skill Council') }}
    </div>
</body>
</html>
