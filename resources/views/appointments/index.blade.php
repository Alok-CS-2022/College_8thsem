<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Scheduling</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Appointments</h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-line rounded-xl p-6">
                @if (session("success"))
                    <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
                @endif
                <a href="{{ route("patients.index") }}" class="inline-flex items-center mb-5 px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                    Register Patient First
                </a>
                <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Token</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Patient</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Date</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Time</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Status</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($appointments as $appt)
                            <tr class="hover:bg-paper-2/50 transition">
                                <td class="px-4 py-3 font-mono text-sm text-ink/70">{{ $appt->queue_token }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $appt->patient->full_name }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $appt->appointment_date }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $appt->appointment_time }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$appt->status" />
                                </td>
                                <td class="px-4 py-3">
                                    @if ($appt->status === "booked")
                                        <form method="POST" action="{{ route("appointments.check-in", $appt) }}">
                                            @csrf
                                            @method("PATCH")
                                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold bg-status-fit text-white rounded-lg hover:opacity-90 transition">
                                                Check In
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state message="No appointments booked yet." /></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</x-app-layout>

