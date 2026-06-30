<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tracer Study Export</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; font-size: 11px; }
        th { background-color: #f3f4f6; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .header { margin-bottom: 20px; }
        .header p { margin: 2px 0; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tracer Study Report</h1>
        <p>Total Responses: {{ count($tracerStudies) }}</p>
        <p>Generated: {{ now()->format('M d, Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Alumni Name</th>
                <th>NISN</th>
                <th>Department</th>
                <th>Year</th>
                <th>Status</th>
                <th>Company/College/Business</th>
                <th>Position/Major/Type</th>
                <th>Salary/Revenue</th>
                <th>Submitted</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tracerStudies as $index => $ts)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ts->alumni->full_name ?? 'N/A' }}</td>
                    <td>{{ $ts->alumni->nisn ?? '-' }}</td>
                    <td>{{ $ts->alumni->department?->name ?? '-' }}</td>
                    <td>{{ $ts->alumni->graduationYear?->year ?? '-' }}</td>
                    <td>
                        @if($ts->status === 'bekerja')
                            Working
                        @elseif($ts->status === 'kuliah')
                            College
                        @elseif($ts->status === 'wirausaha')
                            Entrepreneur
                        @else
                            Unemployed
                        @endif
                    </td>
                    <td>{{ $ts->company_name ?? $ts->college_name ?? $ts->business_name ?? '-' }}</td>
                    <td>{{ $ts->job_position ?? $ts->college_major ?? $ts->business_type ?? '-' }}</td>
                    <td>
                        @if($ts->salary_range)
                            Rp {{ number_format($ts->salary_range, 0, ',', '.') }}
                        @elseif($ts->business_revenue)
                            Rp {{ number_format($ts->business_revenue, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $ts->submitted_at?->format('Y-m-d') ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
