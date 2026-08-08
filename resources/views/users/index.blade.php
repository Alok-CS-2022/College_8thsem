<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Administration</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">User Management</h2>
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
                        <th class="text-xs uppercase tracking-wide text-ink/50">Email</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Role</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Status</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Change Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($users as $user)
                        <tr class="hover:bg-paper-2/50 transition">
                            <td class="py-3 font-medium">{{ $user->name }}</td>
                            <td class="text-ink/60">{{ $user->email }}</td>
                            <td class="text-ink/60">{{ $user->role->name ?? 'None' }}</td>
                            <td>
                                <x-status-badge :status="$user->status" />
                            </td>
                            <td>
                                <form method="POST" action="{{ route('users.status', $user) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border-line rounded-lg text-xs">
                                        @foreach (['pending', 'active', 'suspended', 'blocked'] as $status)
                                            <option value="{{ $status }}" @selected($user->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="text-xs bg-ink/80 text-white px-3 py-1 rounded-lg hover:bg-ink transition">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>
    </div>
</x-app-layout>
