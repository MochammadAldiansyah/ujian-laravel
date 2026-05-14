@props(['title' => 'Dashboard', 'header' => 'Dashboard'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — {{ config('app.name', 'MedCare') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>*, *::before, *::after { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }</style>
</head>
<body class="antialiased bg-slate-50 text-slate-700" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <x-dashboard.sidebar />

        <div class="flex-1 flex flex-col min-h-screen lg:ml-64">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-white/80 backdrop-blur-xl border-b border-slate-100 flex items-center justify-between px-6">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-400 hover:text-[#001B3D] hover:bg-slate-50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="text-lg font-bold text-[#001B3D]">{{ $header }}</h1>
                <div class="flex items-center gap-3" x-data="{ userMenu: false }">
                    @php $roleColors = ['admin' => 'sky', 'doctor' => 'teal', 'patient' => 'emerald']; $c = $roleColors[auth()->user()->role->value] ?? 'sky'; @endphp
                    <span class="hidden sm:inline-block px-3 py-1 text-xs font-semibold rounded-full bg-{{ $c }}-50 text-{{ $c }}-600 border border-{{ $c }}-100">{{ auth()->user()->role->label() }}</span>
                    <div class="relative">
                        <button @click="userMenu = !userMenu" class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-slate-50 transition-colors">
                            <div class="w-8 h-8 bg-[#001B3D] rounded-lg flex items-center justify-center text-xs font-bold text-white">{{ substr(auth()->user()->name, 0, 1) }}</div>
                            <span class="hidden sm:block text-sm font-medium text-[#001B3D] max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="userMenu" @click.away="userMenu = false" x-cloak x-transition class="absolute right-0 mt-2 w-48 rounded-xl bg-white border border-slate-100 shadow-xl shadow-slate-200/50 py-2 z-50">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:text-[#001B3D] hover:bg-slate-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>Profil</a>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:text-red-500 hover:bg-slate-50"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>Keluar</button></form>
                        </div>
                    </div>
                </div>
            </header>

            @if(session('success'))
            <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-100 text-sm text-emerald-600 flex items-center gap-2" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="mx-6 mt-4 px-4 py-3 rounded-xl bg-red-50 border border-red-100 text-sm text-red-600" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>{{ session('error') }}</div>
            @endif

            <main class="flex-1 p-6">{{ $slot }}</main>
        </div>
    </div>
</body>
</html>
