<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">My Dashboard</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">
            Welcome, {{ $patient->full_name ?? auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto sm:px-6 space-y-6">

        @if (!$patient)
            <div class="bg-white border border-line rounded-xl p-8 text-center">
                <h3 class="font-serif text-lg font-semibold text-ink mb-2">Complete your patient profile</h3>
                <p class="text-ink/60 text-sm mb-4">We need a few more details before you can book an appointment.</p>
                <a href="{{ route('patients.create') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                    Complete Profile
                </a>
            </div>
        @else

            <div class="bg-white border border-line rounded-xl p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <p class="text-xs text-ink/50 uppercase tracking-wide">Passport Number</p>
                        <p class="font-serif text-lg font-semibold text-ink">{{ $patient->passport_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-ink/50 uppercase tracking-wide">Destination Country</p>
                        <p class="font-serif text-lg font-semibold text-ink">{{ $patient->destination_country ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-ink/50 uppercase tracking-wide">Clinic</p>
                        <p class="font-serif text-lg font-semibold text-ink">{{ $patient->clinic->name ?? 'Not assigned' }}</p>
                    </div>
                    <a href="{{ route('appointments.create') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                        Book Appointment
                    </a>
                </div>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">Upcoming Appointments</h3>
                @forelse ($upcomingAppointments as $appt)
                    <div class="flex items-center justify-between py-3 border-b border-line last:border-0">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('F j, Y') }}</p>
                            <p class="text-xs text-ink/50">Token {{ $appt->token ?? $appt->id }}</p>
                        </div>
                        <x-status-badge :status="$appt->status" />
                    </div>
                @empty
                    <x-empty-state message="No upcoming appointments. Book one to get started." />
                @endforelse
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">My Certificates</h3>
                @forelse ($certificates as $cert)
                    <div class="flex items-center justify-between py-3 border-b border-line last:border-0">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $cert->certificate_number }}</p>
                            <p class="text-xs text-ink/50">Issued {{ optional($cert->issue_date)->format('F j, Y') ?? '—' }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$cert->status" />
                            @if ($cert->pdf_path)
                                <a href="{{ route('certificates.download', $cert) }}" class="text-sm text-primary-600 font-semibold hover:text-primary-700">Download</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state message="No certificates issued yet." />
                @endforelse
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">Past Appointments</h3>
                @forelse ($pastAppointments as $appt)
                    <div class="flex items-center justify-between py-3 border-b border-line last:border-0">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('F j, Y') }}</p>
                            <p class="text-xs text-ink/50">Token {{ $appt->token ?? $appt->id }}</p>
                        </div>
                        <x-status-badge :status="$appt->status" />
                    </div>
                @empty
                    <x-empty-state message="No past appointments yet." />
                @endforelse
            </div>

        @endif
    </div>
</x-app-layout>
