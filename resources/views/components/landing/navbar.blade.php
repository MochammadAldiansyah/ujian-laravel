{{-- MedCore Pro Navbar — Light, Professional --}}
<nav x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 30)"
     :class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-sm shadow-slate-200/50' : 'bg-transparent'"
     class="fixed top-0 inset-x-0 z-50 transition-all duration-500">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-[#001B3D] rounded-xl flex items-center justify-center shadow-lg shadow-[#001B3D]/10 group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </div>
                <span class="text-xl font-bold text-[#001B3D]">Med<span class="text-sky-500">Care</span></span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-1">
                @php $links = [
                    ['href' => '#home', 'label' => 'Beranda'],
                    ['href' => '#services', 'label' => 'Layanan'],
                    ['href' => '#about', 'label' => 'Tentang'],
                    ['href' => '#doctors', 'label' => 'Dokter'],
                    ['href' => '#testimonials', 'label' => 'Testimoni'],
                ]; @endphp
                @foreach($links as $link)
                <a href="{{ $link['href'] }}" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-[#001B3D] rounded-lg hover:bg-slate-50 transition-all">{{ $link['label'] }}</a>
                @endforeach
            </div>

            {{-- CTA --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#001B3D] rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/15 transition-all hover:-translate-y-0.5">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-[#001B3D]">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-semibold text-white bg-[#001B3D] rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/15 transition-all hover:-translate-y-0.5">Daftar Sekarang</a>
                @endauth
            </div>

            {{-- Mobile --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-slate-500 hover:text-[#001B3D] hover:bg-slate-50">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden pb-4 space-y-1 bg-white rounded-2xl shadow-xl border border-slate-100 mt-2 p-4">
            @foreach($links as $link)
            <a href="{{ $link['href'] }}" @click="open = false" class="block px-4 py-2.5 text-sm font-medium text-slate-600 hover:text-[#001B3D] hover:bg-slate-50 rounded-lg">{{ $link['label'] }}</a>
            @endforeach
            <div class="pt-3 mt-3 border-t border-slate-100 flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-semibold text-white bg-[#001B3D] rounded-xl">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-slate-600 border border-slate-200 rounded-xl">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 text-sm font-semibold text-white bg-[#001B3D] rounded-xl">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
