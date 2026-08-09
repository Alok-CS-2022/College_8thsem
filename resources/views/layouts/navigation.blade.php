<nav x-data="{ open: false }" class="bg-white border-b border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="block h-8 w-auto fill-current text-primary-600" />
                        <span class="font-serif text-lg font-semibold text-primary-600 hidden sm:block">FEMEMS</span>
                    </a>
                </div>

                @php
                    $roleName = Auth::user()->role->name ?? null;
                    $user = Auth::user();
                @endphp

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if ($user->hasPermission('patient.view'))
                        <x-nav-link :href="route('patients.index')" :active="request()->routeIs('patients.*')">Patients</x-nav-link>
                        <x-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')">Appointments</x-nav-link>
                    @endif
                    @if ($user->hasPermission('medical.enter'))
                        <x-nav-link :href="route('test-results.index')" :active="request()->routeIs('test-results.*')">Test Results</x-nav-link>
                    @endif
                    @if ($user->hasPermission('medical.review'))
                        <x-nav-link :href="route('certificates.index')" :active="request()->routeIs('certificates.*')">Certificates</x-nav-link>
                    @endif
                    <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">Reports</x-nav-link>
                    @if ($user->hasPermission('user.manage'))
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">Users</x-nav-link>
                        <x-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">Settings</x-nav-link>
                        <x-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">Roles</x-nav-link>
                        <x-nav-link :href="route('audit-logs.index')" :active="request()->routeIs('audit-logs.*')">Audit Log</x-nav-link>
                    @endif
                    @if ($user->hasPermission('clinic.approve'))
                        <x-nav-link :href="route('clinics.index')" :active="request()->routeIs('clinics.*')">Clinics</x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-1">
                <x-notification-bell />
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-lg text-ink/60 bg-white hover:bg-paper-2 hover:text-ink focus:outline-none transition">
                            <div>{{ Auth::user()->name }} <span class="text-xs text-ink/40">({{ $roleName }})</span></div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-ink/40 hover:text-ink/70 hover:bg-paper-2 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if ($user->hasPermission('patient.view'))
                <x-responsive-nav-link :href="route('patients.index')">Patients</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('appointments.index')">Appointments</x-responsive-nav-link>
            @endif
            @if ($user->hasPermission('medical.enter'))
                <x-responsive-nav-link :href="route('test-results.index')">Test Results</x-responsive-nav-link>
            @endif
            @if ($user->hasPermission('medical.review'))
                <x-responsive-nav-link :href="route('certificates.index')">Certificates</x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('reports.index')">Reports</x-responsive-nav-link>
            @if ($user->hasPermission('user.manage'))
                <x-responsive-nav-link :href="route('users.index')">Users</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('settings.edit')">Settings</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('roles.index')">Roles</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('audit-logs.index')">Audit Log</x-responsive-nav-link>
            @endif
            @if ($user->hasPermission('clinic.approve'))
                <x-responsive-nav-link :href="route('clinics.index')">Clinics</x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-line">
            <div class="px-4">
                <div class="font-medium text-base text-ink">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-ink/50">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
