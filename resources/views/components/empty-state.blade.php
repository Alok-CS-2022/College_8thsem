@props(["message" => "Nothing here yet."])

<div class="flex flex-col items-center justify-center py-12 text-center">
    <svg class="h-10 w-10 text-ink/20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
    </svg>
    <p class="text-sm text-ink/40">{{ $message }}</p>
</div>
