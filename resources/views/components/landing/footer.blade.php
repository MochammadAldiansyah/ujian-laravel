{{-- Footer — Light Theme with Navy CTA --}}
<footer class="relative bg-[#001B3D] pt-20 pb-8">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        {{-- CTA Banner --}}
        <div class="relative -mt-36 mb-16 p-10 rounded-3xl bg-gradient-to-r from-sky-500 to-sky-400 text-center shadow-2xl shadow-sky-500/20">
            <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-3">Siap Memulai Perjalanan Kesehatan Anda?</h3>
            <p class="text-sky-100 max-w-md mx-auto mb-6">Daftar gratis dan dapatkan akses ke dokter terbaik, apotek online, dan rekam medis digital.</p>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-[#001B3D] font-bold rounded-2xl hover:shadow-lg transition-all hover:-translate-y-0.5">
                Daftar Gratis
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid md:grid-cols-4 gap-12 mb-16">
            <div class="md:col-span-1">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </div>
                    <span class="text-xl font-bold text-white">Med<span class="text-sky-400">Care</span></span>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed">Platform kesehatan premium yang menghubungkan pasien dengan profesional medis terpercaya.</p>
            </div>

            @php $footerLinks = [
                'Platform' => ['Layanan', 'Janji Temu', 'Apotek', 'Konsultasi'],
                'Perusahaan' => ['Tentang Kami', 'Karier', 'Kontak', 'Press'],
                'Bantuan' => ['Pusat Bantuan', 'Kebijakan Privasi', 'Syarat Layanan', 'FAQ'],
            ]; @endphp
            @foreach($footerLinks as $title => $links)
            <div>
                <h4 class="text-sm font-semibold text-white mb-4">{{ $title }}</h4>
                <ul class="space-y-3">
                    @foreach($links as $link)
                    <li><a href="#" class="text-sm text-slate-400 hover:text-sky-400 transition-colors">{{ $link }}</a></li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>

        <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} MedCare. Seluruh hak dilindungi.</p>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-xs text-slate-500">Semua sistem beroperasi</span>
            </div>
        </div>
    </div>
</footer>
