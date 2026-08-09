<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Administration</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">System Settings</h2>
    </x-slot>

    <div class="py-10 max-w-4xl mx-auto sm:px-6 space-y-6">

        @if (session("status"))
            <div class="bg-status-fit-bg border border-status-fit/30 text-status-fit rounded-lg px-4 py-3 text-sm font-medium">
                {{ session("status") }}
            </div>
        @endif

        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">General</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink/60 uppercase tracking-wide mb-1">Organization Name</label>
                        <input type="text" name="clinic_name" value="{{ old('clinic_name', $settings['clinic_name']) }}" class="w-full rounded-lg border-line text-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink/60 uppercase tracking-wide mb-1">Support Email</label>
                        <input type="email" name="support_email" value="{{ old('support_email', $settings['support_email']) }}" class="w-full rounded-lg border-line text-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink/60 uppercase tracking-wide mb-1">Support Phone</label>
                        <input type="text" name="support_phone" value="{{ old('support_phone', $settings['support_phone']) }}" class="w-full rounded-lg border-line text-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">Security</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink/60 uppercase tracking-wide mb-1">Session Timeout (minutes)</label>
                        <input type="number" name="session_timeout_minutes" min="5" max="180" value="{{ old('session_timeout_minutes', $settings['session_timeout_minutes']) }}" class="w-full rounded-lg border-line text-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink/60 uppercase tracking-wide mb-1">Minimum Password Length</label>
                        <input type="number" name="password_min_length" min="6" max="32" value="{{ old('password_min_length', $settings['password_min_length']) }}" class="w-full rounded-lg border-line text-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-ink">
                    <input type="checkbox" name="require_mfa_admins" value="1" {{ $settings['require_mfa_admins'] == '1' ? 'checked' : '' }} class="rounded border-line text-primary-600 focus:ring-primary-500">
                    Require MFA for admin and government accounts
                </label>
            </div>

            <div class="bg-white border border-line rounded-xl p-6">
                <h3 class="font-serif font-semibold text-lg text-ink mb-4">Notifications</h3>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" name="notify_appointment_confirmed" value="1" {{ $settings['notify_appointment_confirmed'] == '1' ? 'checked' : '' }} class="rounded border-line text-primary-600 focus:ring-primary-500">
                        Notify patients when appointment is confirmed
                    </label>
                    <label class="flex items-center gap-2 text-sm text-ink">
                        <input type="checkbox" name="notify_certificate_ready" value="1" {{ $settings['notify_certificate_ready'] == '1' ? 'checked' : '' }} class="rounded border-line text-primary-600 focus:ring-primary-500">
                        Notify patients when certificate is ready
                    </label>
                </div>
            </div>

            <div>
                <x-primary-button>Save Settings</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
