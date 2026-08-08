<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'FEMEMS') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-ink antialiased bg-paper">
        <div class="min-h-screen flex flex-col items-center justify-center px-4">
            <div class="mb-8 text-center">
                <div class="font-serif text-2xl font-semibold text-primary-600 tracking-tight">FEMEMS</div>
                <div class="text-xs text-ink/50 mt-1 tracking-wide uppercase">Foreign Employment Medical Examination</div>
            </div>
            <div class="w-full sm:max-w-md bg-white border border-line rounded-xl shadow-sm px-8 py-8">
                {{ $slot }}
            </div>
            <p class="text-xs text-ink/40 mt-6">&copy; {{ date('Y') }} FEMEMS. Official medical examination platform.</p>
        </div>
    </body>
</html>
