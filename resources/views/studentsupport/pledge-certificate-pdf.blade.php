<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pledge Certificate - {{ $pledge->pledge_no }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
        }
        .border-frame {
            border: 6px double {{ brand('primary', '#7a0202') }};
            padding: 30px 40px;
            margin: 10px;
        }
        .header {
            text-align: center;
        }
        .logo {
            width: 90px;
            height: 90px;
        }
        .org-name {
            font-size: 20px;
            font-weight: bold;
            color: {{ brand('primary', '#7a0202') }};
            margin: 8px 0 2px 0;
        }
        .org-sub {
            font-size: 11px;
            color: #666;
        }
        .cert-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: {{ brand('primary', '#7a0202') }};
            letter-spacing: 4px;
            margin: 24px 0 6px 0;
            text-transform: uppercase;
        }
        .cert-subtitle {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-bottom: 18px;
        }
        .photo-box {
            width: 100px;
            height: 120px;
            border: 2px solid {{ brand('primary', '#7a0202') }};
            text-align: center;
            color: #999;
            font-size: 10px;
            background-color: #f0f0f0;
        }
        .body-text {
            font-size: 14px;
            text-align: center;
            line-height: 2;
            margin: 10px 30px;
        }
        .highlight-name {
            font-size: 17px;
            font-weight: bold;
            color: {{ brand('primary', '#7a0202') }};
            text-decoration: underline;
        }
        .details-table {
            width: 80%;
            margin: 20px auto 0 auto;
            border-collapse: collapse;
        }
        .details-table td {
            padding: 5px 10px;
            vertical-align: top;
        }
        .field-label {
            font-weight: bold;
            color: #555;
            width: 45%;
        }
        .pledge-text {
            margin: 22px 30px;
            padding: 14px 18px;
            background-color: #fff8e1;
            border-left: 4px solid {{ brand('accent', '#FBD13A') }};
            font-size: 12px;
            text-align: justify;
            font-style: italic;
        }
        .footer-row {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .sig-box {
            text-align: center;
            width: 220px;
        }
        .sig-line {
            border-top: 1px solid #333;
            padding-top: 6px;
            font-size: 11px;
            color: #555;
        }
        .cert-footer {
            margin-top: 30px;
            border-top: 2px solid {{ brand('primary', '#7a0202') }};
            padding-top: 10px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .cert-no {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-top: 14px;
        }
    </style>
</head>
<body>
    <div class="border-frame">
        <div class="header">
            @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
            @endif
            <div class="org-name">{{ org_name('GLOBE ALLIED HEALTHCARE SKILL COUNCIL') }}</div>
            <div class="org-sub">{{ org_tagline('An Autonomous Council Registered by Government of India') }}</div>
        </div>

        <div class="cert-title">Certificate of Pledge</div>
        <div class="cert-subtitle">This certificate is proudly presented to</div>

        <table style="width:100%;">
            <tr>
                <td style="text-align:center; vertical-align:middle;">
                    <span class="highlight-name">{{ strtoupper($pledge->name) }}</span>
                    <div style="font-size:12px; color:#555;">S/o / D/o: {{ $pledge->father_name }}</div>
                </td>
                <td style="width:120px; text-align:center;">
                    <div class="photo-box">
                        @if($photoBase64)
                        <img src="{{ $photoBase64 }}" style="width:100px; height:120px; object-fit:cover;">
                        @else
                        <div style="line-height:120px;">Photo</div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <div class="body-text">
            who has taken a solemn pledge in the field of <strong>{{ $pledge->pledge_field }}</strong>
            and committed to uphold the highest standards of integrity, service and professionalism
            in the allied healthcare sector.
        </div>

        <div class="pledge-text">
            “I solemnly pledge to dedicate myself to the service of humanity; to respect the dignity
            and rights of every individual; to practice my profession with conscience, honesty and
            dedication; and to uphold the honor and noble traditions of the allied healthcare profession.”
        </div>

        <table class="details-table">
            <tr>
                <td class="field-label">Pledge Number</td>
                <td>: {{ $pledge->pledge_no }}</td>
                <td class="field-label">Date of Pledge</td>
                <td>: {{ $pledge->approved_at ? $pledge->approved_at->format('d-m-Y') : ($currentDate ?? date('d-m-Y')) }}</td>
            </tr>
            <tr>
                <td class="field-label">Professional Qualification</td>
                <td>: {{ $pledge->professional_qualification }}</td>
                <td class="field-label">Mobile Number</td>
                <td>: {{ $pledge->mobile_no }}</td>
            </tr>
        </table>

        <div class="footer-row">
            <div class="sig-box">
                <div class="sig-line">Authorized Signatory</div>
            </div>
            <div class="sig-box">
                <div class="sig-line">Date: {{ $currentDate ?? date('d-m-Y') }}</div>
            </div>
        </div>
    </div>

    <div class="cert-footer">
        <p><strong>{{ org_name('Globe Allied Healthcare Skill Council') }}</strong> — {{ org_contact('address', ('' . org_contact('address', 'Ground Flr Right Side Blk, 4 Debinibas Road, Motijheel, Dumdum') . ', Kolkata-700074')) }}</p>
        <p style="font-size: 9px; margin-top: 6px;">This is a computer-generated certificate and does not require a physical signature.</p>
    </div>
</body>
</html>
