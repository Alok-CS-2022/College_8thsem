<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-white border border-line rounded-lg font-semibold text-sm text-ink/70 hover:bg-paper-2 focus:outline-none focus:ring-4 focus:ring-primary-600/10 disabled:opacity-40 transition']) }}>
    {{ $slot }}
</button>
