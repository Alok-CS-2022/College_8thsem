<div x-data="{ open: false }" class="relative">
    <button @click="open = !open" class="relative p-2 text-gray-500 hover:text-gray-700">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold text-white bg-red-500 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div x-show="open" @click.away="open = false" x-cloak
         class="absolute right-0 mt-2 w-80 bg-white rounded shadow-lg border z-50 max-h-96 overflow-y-auto">
        <div class="p-3 border-b font-semibold text-sm text-gray-700">Notifications</div>
        @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notification)
            <div class="p-3 border-b text-sm {{ $notification->read_at ? 'bg-white' : 'bg-blue-50' }}">
                <p class="font-medium text-gray-800">{{ $notification->data['title'] ?? 'Notification' }}</p>
                <p class="text-gray-600 text-xs mt-1">{{ $notification->data['message'] ?? '' }}</p>
                <p class="text-gray-400 text-xs mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <div class="p-4 text-sm text-gray-500 text-center">No notifications yet.</div>
        @endforelse
    </div>
</div>
