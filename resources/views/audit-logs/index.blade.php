<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold text-primary-600 uppercase tracking-widest mb-1">Compliance</p>
        <h2 class="font-serif text-2xl font-semibold text-ink">Audit Trail</h2>
    </x-slot>
    <div class="py-10 max-w-6xl mx-auto sm:px-6">
        <form method="GET" class="mb-4 flex gap-2">
            <select name="action" class="border-line rounded-lg text-sm">
                <option value="">All Actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
                @endforeach
            </select>
            <button type="submit" class="text-sm bg-ink/80 text-white px-4 py-1.5 rounded-lg hover:bg-ink transition">Filter</button>
            @if(request('action'))
                <a href="{{ route('audit-logs.index') }}" class="text-sm text-ink/50 px-3 py-1.5">Clear</a>
            @endif
        </form>

        <div class="bg-white border border-line rounded-xl p-6">
            <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-line">
                        <th class="py-2 text-xs uppercase tracking-wide text-ink/50">Date/Time</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">User</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Action</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Entity</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">Changes</th>
                        <th class="text-xs uppercase tracking-wide text-ink/50">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($logs as $log)
                        <tr class="align-top">
                            <td class="py-3 font-mono text-xs text-ink/60 whitespace-nowrap">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="text-sm">{{ $log->user->name ?? 'System' }}</td>
                            <td>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border text-primary-600 bg-primary-50 border-primary-600/20">{{ $log->action }}</span>
                            </td>
                            <td class="text-xs text-ink/50">
                                {{ $log->entity_type ? class_basename($log->entity_type) . ' #' . $log->entity_id : '-' }}
                            </td>
                            <td class="text-xs text-ink/50 max-w-xs">
                                @if($log->old_values)
                                    <div><span class="font-medium">Old:</span> {{ json_encode($log->old_values) }}</div>
                                @endif
                                @if($log->new_values)
                                    <div><span class="font-medium">New:</span> {{ json_encode($log->new_values) }}</div>
                                @endif
                            </td>
                            <td class="text-xs text-ink/40 font-mono">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><x-empty-state message="No audit records yet." /></td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>

