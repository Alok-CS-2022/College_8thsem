<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-status-unfit border border-transparent rounded-lg font-semibold text-sm text-white hover:opacity-90 focus:outline-none focus:ring-4 focus:ring-status-unfit/20 active:scale-[0.98] transition']) }}>
    {{ $slot }}
</button>
