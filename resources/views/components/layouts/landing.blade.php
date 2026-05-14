<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MedCare — Platform Manajemen Klinik Terpadu. Kelola janji temu, konsultasi online, dan apotek digital.">

    <title>{{ $title ?? 'MedCare' }} — Professional Healthcare</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        html { scroll-behavior: smooth; }
        section { scroll-margin-top: 80px; }
    </style>
</head>
<body class="antialiased bg-white text-slate-700 overflow-x-hidden">

    <x-landing.navbar />

    <main>
        {{ $slot }}
    </main>

    <x-landing.footer />

</body>
</html>
