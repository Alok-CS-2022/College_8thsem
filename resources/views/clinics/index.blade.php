<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Regulatory</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Clinic Management</h2>
    </x-slot>

    <div class="py-10 max-w-6xl mx-auto sm:px-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white border border-line rounded-xl p-6">
            <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-line">
                        <th class="py-2 text-xs uppercase tracking-wide text-ink/50">Name</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Registration No.</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">License Expiry</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Status</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Change Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($clinics as $clinic)
                        <tr class="hover:bg-paper-2/50 transition">
                            <td class="py-3 font-medium">{{ $clinic->name }}</td>
                            <td class="font-mono text-xs text-ink/60">{{ $clinic->registration_number }}</td>
                            <td class="text-ink/60">{{ $clinic->license_expiry_date->format('Y-m-d') }}</td>
                            <td>
                                <x-status-badge :status="$clinic->status" />
                            </td>
                            <td>
                                <form method="POST" action="{{ route('clinics.status', $clinic) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border-line rounded-lg text-xs">
                                        @foreach (['submitted', 'under_review', 'approved', 'active', 'suspended', 'revoked'] as $status)
                                            <option value="{{ $status }}" @selected($clinic->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="text-xs bg-ink/80 text-white px-3 py-1 rounded-lg hover:bg-ink transition">Save</button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('clinics.show', $clinic) }}" class="text-primary-600 text-xs hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
</x-app-layout>
