<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-primary-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-primary-700 focus:outline-none focus:ring-4 focus:ring-primary-600/20 active:scale-[0.98] transition']) }}>
    {{ $slot }}
</button>
