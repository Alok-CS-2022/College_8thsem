<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Registry</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Patients</h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-line rounded-xl p-6">
                @if (session("success"))
                    <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
                @endif
                <div class="flex justify-between items-center mb-5 gap-4 flex-wrap">
                    <a href="{{ route("patients.create") }}" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                        + Register New Patient
                    </a>
                    <form method="GET" action="{{ route("patients.index") }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search name, passport, phone, case ID, or cert ID" class="rounded-lg border-line w-72 text-sm focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4">
                        <button type="submit" class="px-4 py-2 bg-ink/80 text-white rounded-lg text-sm hover:bg-ink transition">Search</button>
                        @if ($search)
                            <a href="{{ route("patients.index") }}" class="px-4 py-2 bg-paper-2 text-ink/60 rounded-lg text-sm hover:bg-line transition">Clear</a>
                        @endif
                    </form>
                </div>
                <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Passport No.</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Full Name</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Destination</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Phone</th>
                            <th class="px-4 py-2 text-left text-xs uppercase tracking-wide text-ink/50">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($patients as $patient)
                            <tr class="hover:bg-paper-2/50 transition">
                                <td class="px-4 py-3 font-mono text-sm text-ink/70">{{ $patient->passport_number }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route("patients.show", $patient) }}" class="text-primary-600 hover:underline font-medium text-sm">{{ $patient->full_name }}</a>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $patient->destination_country }}</td>
                                <td class="px-4 py-3 text-sm text-ink/60">{{ $patient->phone }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route("appointments.create", ["patient" => $patient->id]) }}" class="text-primary-600 hover:underline text-sm">Book Appointment</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state message="No patients found." /></td></tr>
                        @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</x-app-layout>

