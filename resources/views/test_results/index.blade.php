<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Laboratory</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Test Results — Lab / X-Ray</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-line rounded-xl p-6">

                @if (session("success"))
                    <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
                @endif

                <div class="overflow-x-auto">

                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Token</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Patient</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Appointment Status</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Test Result Status</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($appointments as $appt)
                            <tr class="hover:bg-paper-2/50 transition">
                                <td class="px-4 py-3 font-mono text-sm text-ink/70">{{ $appt->queue_token }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $appt->patient->full_name }}</td>
                                <td class="px-4 py-3">
                                    <x-status-badge :status="$appt->status" />
                                </td>
                                <td class="px-4 py-3">
                                    @if ($appt->testResult)
                                        <x-status-badge :status="$appt->testResult->status" />
                                    @else
                                        <span class="text-xs text-ink/40">Not entered</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route("test-results.create", $appt->id) }}" class="text-primary-600 hover:underline text-sm">
                                        {{ $appt->testResult ? "Edit Results" : "Enter Results" }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state message="No appointments yet." /></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</x-app-layout>

