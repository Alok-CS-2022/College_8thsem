<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1a1a1a; font-size: 12px; }
        .header { border-bottom: 3px solid #0F3D3E; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { color: #0F3D3E; font-size: 20px; margin: 0; }
        .header p { color: #666; font-size: 11px; margin: 4px 0 0; }
        .stats { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .stats td { border: 1px solid #ddd; padding: 10px; text-align: center; width: 20%; }
        .stats .label { font-size: 9px; text-transform: uppercase; color: #888; display: block; margin-top: 4px; }
        .stats .value { font-size: 18px; font-weight: bold; color: #0F3D3E; }
        table.monthly { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.monthly th, table.monthly td { border: 1px solid #ddd; padding: 6px 10px; text-align: left; font-size: 11px; }
        table.monthly th { background: #f0f5f4; color: #0F3D3E; text-transform: uppercase; font-size: 9px; }
        .footer { margin-top: 30px; font-size: 9px; color: #999; border-top: 1px solid #ddd; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>FEMEMS Summary Report</h1>
        <p>Generated {{ now()->format('F j, Y g:i A') }}</p>
    </div>

    <table class="stats">
        <tr>
            <td><span class="value">{{ $stats['total_patients'] }}</span><span class="label">Patients</span></td>
            <td><span class="value">{{ $stats['total_appointments'] }}</span><span class="label">Appointments</span></td>
            <td><span class="value">{{ $stats['total_certificates'] }}</span><span class="label">Certificates</span></td>
            <td><span class="value">{{ $stats['fit_certificates'] }}</span><span class="label">Fit</span></td>
            <td><span class="value">{{ $stats['unfit_certificates'] }}</span><span class="label">Unfit</span></td>
        </tr>
    </table>

    <table class="monthly">
        <thead>
            <tr><th>Month</th><th>Appointments</th></tr>
        </thead>
        <tbody>
            @forelse ($monthly as $row)
                <tr><td>{{ $row->month }}</td><td>{{ $row->total }}</td></tr>
            @empty
                <tr><td colspan="2">No data available.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        FEMEMS — Foreign Employment Medical Examination Management System. This report is system-generated.
    </div>
</body>
</html>
