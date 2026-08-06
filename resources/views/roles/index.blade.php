<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Roles & Permissions</h2>
    </x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        @foreach ($roles as $role)
            <div class="bg-white shadow rounded p-4 mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $role->name }}</h3>
                        <p class="text-xs text-gray-500">{{ $role->users->count() }} user(s) with this role</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('roles.permissions', $role) }}">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-3">
                        @foreach ($permissions as $permission)
                            <label class="flex items-center gap-2 text-sm">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                    @checked($role->permissions->contains($permission->id))
                                    class="rounded border-gray-300">
                                {{ $permission->name }}
                            </label>
                        @endforeach
                    </div>
                    <button type="submit" class="text-xs bg-gray-800 text-white px-3 py-1.5 rounded">Save Permissions</button>
                </form>
            </div>
        @endforeach
    </div>
</x-app-layout>
