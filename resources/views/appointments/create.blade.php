<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Scheduling</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Book Appointment</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-line rounded-xl p-6">

                @if (session("success"))
                    <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session("success") }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-status-unfit-bg text-status-unfit rounded-lg text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route("appointments.store") }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label value="Patient" />
                        <select name="patient_id" class="w-full rounded-lg border-line bg-white text-ink focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4 transition" required>
                            <option value="">-- Select Patient --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" {{ (string) $selectedPatientId === (string) $patient->id ? "selected" : "" }}>
                                    {{ $patient->full_name }} ({{ $patient->passport_number }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label value="Appointment Date" />
                        <x-text-input type="date" name="appointment_date" required />
                    </div>

                    <div>
                        <x-input-label value="Appointment Time" />
                        <x-text-input type="time" name="appointment_time" required />
                    </div>

                    <x-primary-button>Book Appointment</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
