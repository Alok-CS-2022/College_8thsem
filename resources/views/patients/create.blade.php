<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Registry</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Register Patient</h2>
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
                <form method="POST" action="{{ route("patients.store") }}" class="space-y-4">
                    @csrf
                    <div>
                        <x-input-label value="Passport Number" />
                        <x-text-input type="text" name="passport_number" value="{{ old('passport_number') }}" required />
                    </div>
                    <div>
                        <x-input-label value="Full Name" />
                        <x-text-input type="text" name="full_name" value="{{ old('full_name') }}" required />
                    </div>
                    <div>
                        <x-input-label value="Date of Birth" />
                        <x-text-input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required />
                    </div>
                    <div>
                        <x-input-label value="Gender" />
                        <select name="gender" class="w-full rounded-lg border-line bg-white text-ink focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4 transition" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label value="Address" />
                        <x-text-input type="text" name="address" value="{{ old('address') }}" required />
                    </div>
                    <div>
                        <x-input-label value="Phone" />
                        <x-text-input type="text" name="phone" value="{{ old('phone') }}" required />
                    </div>
                    @if ($clinics->isNotEmpty())
                    <div>
                        <x-input-label value="Clinic" />
                        <select name="clinic_id" class="w-full rounded-lg border border-line bg-white text-ink focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4 transition" required>
                            <option value="">-- Select Clinic --</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}">{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div>
                        <x-input-label value="Destination Country" />
                        <x-text-input type="text" name="destination_country" value="{{ old('destination_country') }}" required />
                    </div>
                    <div>
                        <x-input-label value="Manpower Agency (optional)" />
                        <x-text-input type="text" name="manpower_agency" value="{{ old('manpower_agency') }}" />
                    </div>
                    <x-primary-button>Register & Continue to Appointment</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
