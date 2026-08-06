<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic Application - FEMEMS</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 40px 16px; }
        .card { background: #fff; max-width: 640px; margin: 0 auto; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); padding: 32px; }
        h1 { font-size: 20px; color: #1a3d7c; margin-bottom: 4px; }
        p.sub { color: #888; font-size: 13px; margin-top: 0; margin-bottom: 24px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #444; margin-bottom: 4px; margin-top: 14px; }
        input { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; box-sizing: border-box; }
        button { margin-top: 24px; background: #1a3d7c; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; font-size: 14px; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; }
        .row { display: flex; gap: 12px; }
        .row > div { flex: 1; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Clinic Registration Application</h1>
        <p class="sub">Apply for FEMEMS access. Your application will be reviewed by our team.</p>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="error">
                <ul style="margin:0; padding-left:16px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('clinics.apply.store') }}">
            @csrf
            <label>Clinic Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>

            <label>Registration Number</label>
            <input type="text" name="registration_number" value="{{ old('registration_number') }}" required>

            <label>Address</label>
            <input type="text" name="address" value="{{ old('address') }}" required>

            <div class="row">
                <div>
                    <label>Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>License Number</label>
                    <input type="text" name="license_number" value="{{ old('license_number') }}" required>
                </div>
                <div>
                    <label>License Expiry Date</label>
                    <input type="date" name="license_expiry_date" value="{{ old('license_expiry_date') }}" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>Contact Person Name</label>
                    <input type="text" name="contact_person_name" value="{{ old('contact_person_name') }}" required>
                </div>
                <div>
                    <label>Contact Person Position</label>
                    <input type="text" name="contact_person_position" value="{{ old('contact_person_position') }}" required>
                </div>
            </div>

            <button type="submit">Submit Application</button>
        </form>
    </div>
</body>
</html>
