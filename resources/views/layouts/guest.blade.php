<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'MedCare') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>*, *::before, *::after { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-slate-50 via-white to-sky-50 relative overflow-hidden">
            <div class="absolute top-20 right-10 w-72 h-72 bg-sky-100/40 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-20 left-10 w-80 h-80 bg-blue-100/30 rounded-full blur-[100px]"></div>

            <div class="mb-6 relative z-10">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 bg-[#001B3D] rounded-2xl flex items-center justify-center shadow-lg shadow-[#001B3D]/15 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </div>
                    <span class="text-2xl font-bold text-[#001B3D]">Med<span class="text-sky-500">Care</span></span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white border border-slate-100 shadow-xl shadow-slate-200/40 sm:rounded-3xl relative z-10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
