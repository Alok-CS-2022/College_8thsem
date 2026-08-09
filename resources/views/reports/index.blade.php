<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Analytics</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Reports</h2>
    </x-slot>
    <div class="py-10 max-w-6xl mx-auto sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white border border-line rounded-xl p-4 text-center">
                <p class="font-serif text-2xl font-semibold text-ink">{{ $stats['total_patients'] }}</p>
                <p class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Total Patients</p>
            </div>
            <div class="bg-white border border-line rounded-xl p-4 text-center">
                <p class="font-serif text-2xl font-semibold text-ink">{{ $stats['total_appointments'] }}</p>
                <p class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Appointments</p>
            </div>
            <div class="bg-white border border-line rounded-xl p-4 text-center">
                <p class="font-serif text-2xl font-semibold text-ink">{{ $stats['total_certificates'] }}</p>
                <p class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Certificates</p>
            </div>
            <div class="bg-white border border-line rounded-xl p-4 text-center">
                <p class="font-serif text-2xl font-semibold text-status-fit">{{ $stats['fit_certificates'] }}</p>
                <p class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Fit</p>
            </div>
            <div class="bg-white border border-line rounded-xl p-4 text-center">
                <p class="font-serif text-2xl font-semibold text-status-unfit">{{ $stats['unfit_certificates'] }}</p>
                <p class="text-xs text-ink/50 mt-1 uppercase tracking-wide">Unfit</p>
            </div>
        </div>

        <div class="bg-white border border-line rounded-xl p-6 mb-6">
            <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Appointments by Month</h3>
            <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-line"><th class="py-2 text-xs uppercase tracking-wide text-ink/50">Month</th><th class="text-xs uppercase tracking-wide text-ink/50">Total</th></tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($monthly as $row)
                        <tr><td class="py-2">{{ $row->month }}</td><td>{{ $row->total }}</td></tr>
                    @empty
                        <tr><td colspan="2"><x-empty-state message="No data yet." /></td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </div>

        <div class="bg-white border border-line rounded-xl p-6">
            <h3 class="font-serif font-semibold text-lg mb-4 text-ink">Export</h3>
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('reports.certificates.export') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-semibold hover:bg-primary-700 transition">
                    Export Certificates (CSV)
                </a>
                <a href="{{ route('reports.export.pdf') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-primary-600 text-primary-600 rounded-lg text-sm font-semibold hover:bg-primary-50 transition">
                    Export Summary (PDF)
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

