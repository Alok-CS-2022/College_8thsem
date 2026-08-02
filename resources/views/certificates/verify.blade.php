<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificate Verification - FEMEMS</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 40px 16px; display: flex; justify-content: center; }
        .card { background: #fff; max-width: 480px; width: 100%; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 32px; text-align: center; }
        .badge { display: inline-block; padding: 8px 20px; border-radius: 999px; font-weight: 700; font-size: 15px; margin-bottom: 20px; }
        .valid { background: #d4edda; color: #155724; }
        .expired { background: #fff3cd; color: #856404; }
        .revoked { background: #f8d7da; color: #721c24; }
        .invalid { background: #f8d7da; color: #721c24; }
        .not_found { background: #e2e3e5; color: #383d41; }
        table { width: 100%; margin-top: 20px; text-align: left; border-collapse: collapse; }
        td { padding: 8px 4px; font-size: 14px; border-bottom: 1px solid #eee; }
        td.label { color: #666; width: 45%; }
        h1 { font-size: 18px; color: #1a3d7c; margin-bottom: 4px; }
        p.sub { color: #888; font-size: 13px; margin-top: 0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>FEMEMS Certificate Verification</h1>
        <p class="sub">Foreign Employment Medical Examination Management System</p>

        @if($result === 'not_found')
            <div class="badge not_found">CERTIFICATE NOT FOUND</div>
            <p>No certificate matches this verification code.</p>
        @else
            @if($result === 'valid')
                <div class="badge valid">VALID</div>
            @elseif($result === 'expired')
                <div class="badge expired">EXPIRED</div>
            @elseif($result === 'revoked')
                <div class="badge revoked">REVOKED</div>
            @else
                <div class="badge invalid">INVALID</div>
            @endif

            <table>
                <tr><td class="label">Certificate Number</td><td>{{ $certificate->certificate_number }}</td></tr>
                <tr><td class="label">Issued By</td><td>{{ $certificate->patient->clinic->name ?? 'FEMEMS Clinic' }}</td></tr>
                <tr><td class="label">Issue Date</td><td>{{ optional($certificate->issue_date)->format('d M Y') }}</td></tr>
                <tr><td class="label">Expiry Date</td><td>{{ optional($certificate->expiry_date)->format('d M Y') }}</td></tr>
                @if($result === 'revoked')
                    <tr><td class="label">Revoked On</td><td>{{ optional($certificate->revoked_at)->format('d M Y') }}</td></tr>
                @endif
            </table>
        @endif
    </div>
</body>
</html>
