<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Dashboard</p>
            <h2 class="font-serif text-2xl font-semibold text-ink leading-tight">
                {{ Auth::user()->role->name ?? "User" }}
                @if ($clinic)
                    <span class="text-base text-ink/40 font-sans font-normal">&middot; {{ $clinic->name }}</span>
                @endif
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white border border-line rounded-xl p-5">
                    <div class="text-xs text-ink/50 uppercase tracking-wide">Total Patients</div>
                    <div class="font-serif text-3xl font-semibold text-primary-600 mt-1">{{ $stats['patients'] }}</div>
                </div>
                <div class="bg-white border border-line rounded-xl p-5">
                    <div class="text-xs text-ink/50 uppercase tracking-wide">Appointments Booked</div>
                    <div class="font-serif text-3xl font-semibold text-primary-600 mt-1">{{ $stats['appointments'] }}</div>
                </div>
                <div class="bg-white border border-line rounded-xl p-5">
                    <div class="text-xs text-ink/50 uppercase tracking-wide">Test Results</div>
                    <div class="font-serif text-3xl font-semibold text-primary-600 mt-1">{{ $stats['testResults'] }}</div>
                </div>
                <div class="bg-white border border-line rounded-xl p-5">
                    <div class="text-xs text-ink/50 uppercase tracking-wide">Certificates Issued</div>
                    <div class="font-serif text-3xl font-semibold text-primary-600 mt-1">{{ $stats['certificates'] }}</div>
                </div>
            </div>

            @if ($clinic)
                <div class="bg-white border border-line rounded-xl p-6 mb-6">
                    <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Medical Pipeline</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-paper-2 rounded-lg">
                            <div class="font-serif text-2xl font-semibold text-ink">{{ $pipeline['appointments_today'] }}</div>
                            <div class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Appointments Today</div>
                        </div>
                        <div class="text-center p-4 bg-paper-2 rounded-lg">
                            <div class="font-serif text-2xl font-semibold text-ink">{{ $pipeline['tests_pending'] }}</div>
                            <div class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Tests Pending</div>
                        </div>
                        <div class="text-center p-4 bg-paper-2 rounded-lg">
                            <div class="font-serif text-2xl font-semibold text-ink">{{ $pipeline['review_pending'] }}</div>
                            <div class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Doctor Review Pending</div>
                        </div>
                        <div class="text-center p-4 bg-paper-2 rounded-lg">
                            <div class="font-serif text-2xl font-semibold text-ink">{{ $pipeline['certificates_issued'] }}</div>
                            <div class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Certificates Issued</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Recent Appointments</h3>
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Token</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Patient</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Date</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentAppointments as $appt)
                            <tr>
                                <td class="px-4 py-3 font-mono text-sm text-ink/70">{{ $appt->queue_token }}</td>
                                <td class="px-4 py-3 text-sm">{{ $appt->patient->full_name }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $appt->appointment_date }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$appt->status" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-ink/40 text-sm">No appointments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
