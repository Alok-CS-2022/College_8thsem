<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit Trail</h2>
    </x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6">
        <form method="GET" class="mb-4 flex gap-2">
            <select name="action" class="border rounded text-sm px-2 py-1">
                <option value="">All Actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                @endforeach
            </select>
            <button type="submit" class="text-sm bg-gray-800 text-white px-3 py-1 rounded">Filter</button>
            @if(request('action'))
                <a href="{{ route('audit-logs.index') }}" class="text-sm text-gray-500 px-3 py-1">Clear</a>
            @endif
        </form>

        <div class="bg-white shadow rounded p-4">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Date/Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Changes</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr class="border-b align-top">
                            <td class="py-2 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td>{{ $log->user->name ?? 'System' }}</td>
                            <td>
                                <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">{{ $log->action }}</span>
                            </td>
                            <td class="text-xs text-gray-600">
                                {{ $log->entity_type ? class_basename($log->entity_type) . ' #' . $log->entity_id : '-' }}
                            </td>
                            <td class="text-xs text-gray-600 max-w-xs">
                                @if($log->old_values)
                                    <div><span class="font-semibold">Old:</span> {{ json_encode($log->old_values) }}</div>
                                @endif
                                @if($log->new_values)
                                    <div><span class="font-semibold">New:</span> {{ json_encode($log->new_values) }}</div>
                                @endif
                            </td>
                            <td class="text-xs text-gray-500">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-center text-gray-500">No audit records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
