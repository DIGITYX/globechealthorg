<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Affiliation Certificate - {{ $institute->institute_name }}</title>
    <style>
        @page {
            margin: 15mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .certificate-wrapper {
            border: 4px double {{ brand('primary', '#7a0202') }};
            padding: 30px 25px;
            min-height: 90%;
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid {{ brand('primary', '#7a0202') }};
            padding-bottom: 15px;
            margin-bottom: 20px;
            position: relative;
        }
        .header-logo {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
        }
        .header-logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }
        .header h1 {
            color: {{ brand('primary', '#7a0202') }};
            font-size: 22px;
            margin: 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header h2 {
            color: #333;
            font-size: 14px;
            margin: 5px 0;
            font-weight: normal;
        }
        .header .doc-ref {
            color: #666;
            font-size: 10px;
            margin-top: 5px;
        }
        .content {
            padding: 10px 0;
        }
        .content p {
            margin: 8px 0;
            text-align: justify;
        }
        .institute-details {
            margin: 15px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #fafafa;
        }
        .institute-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .institute-details td {
            padding: 5px 8px;
            font-size: 11px;
        }
        .institute-details td.label {
            font-weight: bold;
            width: 35%;
            color: {{ brand('primary', '#7a0202') }};
        }
        .institute-details td.value {
            width: 65%;
        }
        .footer {
            position: absolute;
            bottom: 25px;
            left: 25px;
            right: 25px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        .seal-area {
            text-align: right;
            margin-top: 30px;
        }
        .seal-area .signature {
            margin-top: 40px;
            font-size: 11px;
        }
        .seal-area .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-left: auto;
            padding-top: 5px;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
            text-align: center;
        }
        .watermark img {
            max-width: 300px;
            max-height: 300px;
            opacity: 0.7;
        }
        .watermark-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 60px;
            color: rgba({{ brand_rgb('primary', '122, 2, 2') }}, 0.06);
            font-weight: bold;
            text-transform: uppercase;
            pointer-events: none;
            z-index: 0;
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        @if($watermarkUrl)
        <div class="watermark">
            <img src="{{ $watermarkUrl }}" alt="Watermark">
        </div>
        @else
        <div class="watermark-text">AFFILIATION</div>
        @endif

        <div class="header">
            <h1>Affiliation Certificate</h1>
            <h2>Global Health Education &amp; Research Institute</h2>
            <p class="doc-ref">Cert. No.: AFF/{{ date('Y') }}/{{ str_pad($institute->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="content">
            <p>This is to certify that</p>

            <div class="institute-details">
                <table>
                    <tr>
                        <td class="label">Institute Name</td>
                        <td class="value">{{ $institute->institute_name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Institute Code</td>
                        <td class="value">{{ $institute->institute_code }}</td>
                    </tr>
                    <tr>
                        <td class="label">Address</td>
                        <td class="value">{{ $institute->institute_address ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Email</td>
                        <td class="value">{{ $institute->institute_email }}</td>
                    </tr>
                    <tr>
                        <td class="label">Phone</td>
                        <td class="value">{{ $institute->institute_phone ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Affiliation Date</td>
                        <td class="value">{{ date('d-m-Y', strtotime($institute->institute_date)) }}</td>
                    </tr>
                    <tr>
                        <td class="label">Valid Until</td>
                        <td class="value">{{ $institute->institute_end_date ? date('d-m-Y', strtotime($institute->institute_end_date)) : '—' }}</td>
                    </tr>
                </table>
            </div>

            <p>is hereby affiliated with <strong>Global Health Education &amp; Research Institute</strong> for the purpose of conducting academic programs as per the approved curriculum and standards set by the institute.</p>

            <p>This certificate is issued based on the fulfillment of all required criteria and compliance with the rules and regulations of the institute.</p>
        </div>

        <div class="seal-area">
            <div class="signature">
                <div class="signature-line">Authorized Signatory</div>
            </div>
        </div>    </div>
</body>
</html>
