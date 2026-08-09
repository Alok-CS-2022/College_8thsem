@props(['disabled' => false])
<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border border-line bg-white text-ink placeholder:text-ink/30 focus:border-primary-600 focus:ring-primary-600/20 focus:ring-4 transition']) }}>
