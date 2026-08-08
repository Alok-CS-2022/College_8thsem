<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white shadow rounded p-4 text-center">
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_patients'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Patients</p>
            </div>
            <div class="bg-white shadow rounded p-4 text-center">
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_appointments'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Total Appointments</p>
            </div>
            <div class="bg-white shadow rounded p-4 text-center">
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_certificates'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Certificates Issued</p>
            </div>
            <div class="bg-white shadow rounded p-4 text-center">
                <p class="text-2xl font-bold text-green-600">{{ $stats['fit_certificates'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Fit</p>
            </div>
            <div class="bg-white shadow rounded p-4 text-center">
                <p class="text-2xl font-bold text-red-600">{{ $stats['unfit_certificates'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Unfit</p>
            </div>
        </div>

        <div class="bg-white shadow rounded p-6 mb-6">
            <h3 class="font-semibold text-lg mb-4">Appointments by Month</h3>
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b"><th class="py-2">Month</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @forelse ($monthly as $row)
                        <tr class="border-b"><td class="py-2">{{ $row->month }}</td><td>{{ $row->total }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-gray-500">No data yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold text-lg mb-4">Export</h3>
            <a href="{{ route('reports.certificates.export') }}" class="inline-block px-4 py-2 bg-gray-800 text-white rounded text-sm hover:bg-gray-900">
                Export Certificates (CSV)
            </a>
        </div>
    </div>
</x-app-layout>
