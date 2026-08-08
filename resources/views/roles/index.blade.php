<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Access Control</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Roles & Permissions</h2>
    </x-slot>
    <div class="py-10 max-w-6xl mx-auto sm:px-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-status-fit-bg text-status-fit rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        @foreach ($roles as $role)
            <div class="bg-white border border-line rounded-xl p-5 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="font-serif font-semibold text-ink">{{ $role->name }}</h3>
                        <p class="text-xs text-ink/50">{{ $role->users->count() }} user(s) with this role</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('roles.permissions', $role) }}">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-4">
                        @foreach ($permissions as $permission)
                            <label class="flex items-center gap-2 text-sm text-ink/70">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                    @checked($role->permissions->contains($permission->id))
                                    class="rounded border-line text-primary-600 focus:ring-primary-600/30">
                                {{ $permission->name }}
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="text-xs bg-primary-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">Save Permissions</button>
                </form>
            </div>
        @endforeach
    </div>
</x-app-layout>
