@props(["active"])
@php
$classes = ($active ?? false)
            ? "inline-flex items-center px-1 pt-1 border-b-2 border-primary-600 text-sm font-medium leading-5 text-ink transition"
            : "inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-ink/50 hover:text-ink hover:border-line transition";
@endphp
<a {{ $attributes->merge(["class" => $classes]) }}>
    {{ $slot }}
</a>
