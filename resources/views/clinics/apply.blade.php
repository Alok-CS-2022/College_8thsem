<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinic Application - FEMEMS</title>
    @vite("resources/css/app.css")
</head>
<body class="bg-paper font-sans text-ink">
    <div class="min-h-screen flex items-center justify-center py-10 px-4">
        <div class="w-full max-w-2xl">
            <div class="text-center mb-6">
                <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">FEMEMS</p>
                <h1 class="font-serif text-2xl font-semibold text-ink">Clinic Registration Application</h1>
                <p class="text-sm text-ink/50 mt-1">Apply for FEMEMS access. Your application will be reviewed by our team.</p>
            </div>

            <div class="bg-white border border-line rounded-xl p-8">
                @if (session("success"))
                    <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-status-unfit-bg text-status-unfit rounded-lg text-sm">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route("clinics.apply.store") }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-ink/70 mb-1">Clinic Name</label>
                        <input type="text" name="name" value="{{ old("name") }}" required
                            class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink/70 mb-1">Registration Number</label>
                        <input type="text" name="registration_number" value="{{ old("registration_number") }}" required
                            class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-ink/70 mb-1">Address</label>
                        <input type="text" name="address" value="{{ old("address") }}" required
                            class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Contact Number</label>
                            <input type="text" name="contact_number" value="{{ old("contact_number") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old("email") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">License Number</label>
                            <input type="text" name="license_number" value="{{ old("license_number") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">License Expiry Date</label>
                            <input type="date" name="license_expiry_date" value="{{ old("license_expiry_date") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Contact Person Name</label>
                            <input type="text" name="contact_person_name" value="{{ old("contact_person_name") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-ink/70 mb-1">Contact Person Position</label>
                            <input type="text" name="contact_person_position" value="{{ old("contact_person_position") }}" required
                                class="w-full rounded-lg border-line text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium py-2.5 rounded-lg transition">
                        Submit Application
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
