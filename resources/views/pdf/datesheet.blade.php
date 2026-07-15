<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exam Datesheet</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #7a0202;
            padding-bottom: 15px;
        }
        .header h2 {
            color: #7a0202;
            font-size: 20px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            color: #555;
            font-size: 13px;
        }
        .info-row {
            margin-bottom: 15px;
            padding: 10px 12px;
            background: #f8f8f8;
            border-radius: 4px;
        }
        .info-row table {
            width: 100%;
        }
        .info-row td {
            padding: 2px 8px;
            font-size: 12px;
        }
        .info-row .label {
            font-weight: bold;
            color: #7a0202;
            width: 120px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.data th {
            background-color: #7a0202;
            color: white;
            padding: 8px 6px;
            font-size: 11px;
            text-align: center;
            text-transform: uppercase;
        }
        table.data td {
            padding: 6px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
        }
        table.data tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table.data tr:nth-child(odd) {
            background-color: #ffffff;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            background-color: #7a0202;
            color: white;
            border-radius: 3px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Exam Datesheet</h2>
        <p>Academic Session {{ $session }} | Batch {{ $batch }}</p>
    </div>

    <div class="info-row">
        <table>
            <tr>
                <td class="label">Department:</td>
                <td>{{ $department }}</td>
                <td class="label">Course:</td>
                <td>{{ $course }}</td>
            </tr>
            <tr>
                <td class="label">Year / Semester:</td>
                <td>{{ $yearSem }}</td>
                <td class="label">Exam Held:</td>
                <td>{{ $examHeld }}</td>
            </tr>
            <tr>
                <td class="label">Session:</td>
                <td>{{ $session }}</td>
                <td class="label">Batch:</td>
                <td>{{ $batch }}</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:30%;">Subject</th>
                <th style="width:12%;">Year / Sem</th>
                <th style="width:18%;">Exam Date</th>
                <th style="width:12%;">Start Time</th>
                <th style="width:12%;">End Time</th>
                <th style="width:11%;">Max Hrs</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $index => $record)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align:left; padding-left:10px;">{{ $record->subject_name }}</td>
                <td>
                    @if($record->year)
                        Year {{ $record->year }}
                    @elseif($record->semester)
                        Sem {{ $record->semester }}
                    @else
                        —
                    @endif
                </td>
                <td>{{ $record->exam_date ? date('d/m/Y', strtotime($record->exam_date)) : '—' }}</td>
                <td>{{ $record->start_time ? date('h:i A', strtotime($record->start_time)) : '—' }}</td>
                <td>{{ $record->end_time ? date('h:i A', strtotime($record->end_time)) : '—' }}</td>
                <td>{{ $record->max_hours ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#999; padding:20px;">
                    No datesheet records found for the selected criteria.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ date('d/m/Y h:i A') }} | {{ config('app.name', 'Global Health Education') }}
    </div>
</body>
</html>
