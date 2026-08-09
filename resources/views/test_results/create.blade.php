<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Laboratory</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">
            Enter Test Results — {{ $appointment->patient->full_name }}
        </h2>
    </x-slot>
    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-line rounded-xl p-6">
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-status-unfit-bg text-status-unfit rounded-lg text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route("test-results.store", $appointment->id) }}" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label value="CBC" />
                            <x-text-input type="text" name="cbc" value="{{ old('cbc', $appointment->testResult->cbc ?? 'Normal') }}" />
                        </div>
                        <div>
                            <x-input-label value="HBsAg" />
                            <x-text-input type="text" name="hbsag" value="{{ old('hbsag', $appointment->testResult->hbsag ?? 'Negative') }}" />
                        </div>
                        <div>
                            <x-input-label value="VDRL" />
                            <x-text-input type="text" name="vdrl" value="{{ old('vdrl', $appointment->testResult->vdrl ?? 'Negative') }}" />
                        </div>
                        <div>
                            <x-input-label value="HIV" />
                            <x-text-input type="text" name="hiv" value="{{ old('hiv', $appointment->testResult->hiv ?? 'Negative') }}" />
                        </div>
                        <div>
                            <x-input-label value="Blood Group" />
                            <x-text-input type="text" name="blood_group" value="{{ old('blood_group', $appointment->testResult->blood_group ?? '') }}" />
                        </div>
                        <div>
                            <x-input-label value="Urine Test" />
                            <x-text-input type="text" name="urine_test" value="{{ old('urine_test', $appointment->testResult->urine_test ?? 'Normal') }}" />
                        </div>
                    </div>
                    <div>
                        <x-input-label value="X-Ray Findings" />
                        <x-text-input type="text" name="xray_findings" value="{{ old('xray_findings', $appointment->testResult->xray_findings ?? 'Clear') }}" />
                    </div>
                    <div>
                        <x-input-label value="Report Upload (PDF or Image)" />
                        @if ($appointment->testResult && $appointment->testResult->report_path)
                            <p class="text-xs text-ink/50 mb-1">
                                Current: <a href="{{ asset('storage/' . $appointment->testResult->report_path) }}" target="_blank" class="text-primary-600 underline">View uploaded report</a>
                            </p>
                        @endif
                        <input type="file" name="report" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm text-ink/70">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="flagged_abnormal" value="1" id="flagged" class="rounded border-line text-primary-600 focus:ring-primary-600/30" {{ ($appointment->testResult->flagged_abnormal ?? false) ? "checked" : "" }}>
                        <label for="flagged" class="ml-2 text-sm text-ink/70">Flag for further examination (abnormal result)</label>
                    </div>
                    <x-primary-button>Save Results & Mark Complete</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
