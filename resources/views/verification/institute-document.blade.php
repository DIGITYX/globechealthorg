<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institute Document Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
        }
        .verification-card {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header-badge {
            background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }}, #a00202);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        .header-badge h2 {
            margin: 0;
            font-weight: 700;
            font-size: 22px;
        }
        .header-badge p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .body-content {
            padding: 30px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 25px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .status-valid {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .status-revoked {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: 600;
            width: 180px;
            color: #555;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .footer-note {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <div class="header-badge">
            <img src="{{ brand_asset('assets/images/logo.png') }}" alt="Logo" style="height: 50px; margin-bottom: 10px; background: white; padding: 5px; border-radius: 8px;">
            <h2>Document Verification</h2>
            <p>{{ org_name('Globe Allied Healthcare Skill Council') }}</p>
        </div>
        <div class="body-content">
            @if($document->revoked_at)
                <div class="status-badge status-revoked">❌ REVOKED</div>
                <p style="color: #721c24;"><strong>Reason:</strong> {{ $document->revoked_reason ?? 'Not specified' }}</p>
                <p><strong>Revoked on:</strong> {{ $document->revoked_at->format('d-m-Y H:i:s') }}</p>
            @else
                <div class="status-badge status-valid">✅ VALID</div>
            @endif

            <div class="detail-row">
                <span class="detail-label">Document Type</span>
                <span class="detail-value">{{ str_replace('_', ' ', ucwords($document->document_type)) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Institute Code</span>
                <span class="detail-value">{{ $document->institute_code }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Serial No</span>
                <span class="detail-value">{{ $document->serial_no ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Certificate No</span>
                <span class="detail-value">{{ $document->certificate_no ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Issued On</span>
                <span class="detail-value">{{ $document->issued_at ? $document->issued_at->format('d-m-Y H:i:s') : '—' }}</span>
            </div>
            @if($institute)
            <div class="detail-row">
                <span class="detail-label">Institute Name</span>
                <span class="detail-value">{{ $institute->institute_name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Institute Email</span>
                <span class="detail-value">{{ $institute->institute_email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Affiliation Date</span>
                <span class="detail-value">{{ date('d-m-Y', strtotime($institute->institute_date)) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Valid Until</span>
                <span class="detail-value">{{ $institute->institute_end_date ? date('d-m-Y', strtotime($institute->institute_end_date)) : '—' }}</span>
            </div>
            @endif

            <div class="footer-note">
                <p>This verification was performed on {{ now()->format('d-m-Y H:i:s') }}</p>
                <p>For any discrepancies, please contact {{ org_name('Globe Allied Healthcare Skill Council') }}.</p>
            </div>
        </div>
    </div>
<x-digityx-auto />
    <x-copy-guard />
</body>
</html>
