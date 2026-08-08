@props(["type" => "submit"])

<button
    x-data="{ loading: false }"
    x-on:click="if ({{ $type === 'submit' ? 'true' : 'false' }} && $el.closest('form')) { loading = true }"
    :disabled="loading"
    {{ $attributes->merge(['type' => $type, 'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-primary-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-primary-600/20 active:scale-[0.98] transition disabled:opacity-60 disabled:cursor-not-allowed']) }}
>
    <svg x-show="loading" x-cloak class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg>
    <span x-text="loading ? 'Please wait…' : null" x-show="loading" x-cloak></span>
    <span x-show="!loading">{{ $slot }}</span>
</button>
