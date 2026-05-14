{{-- Hero Section — Clean, Professional, Light --}}
<section id="home" class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-slate-50 via-white to-sky-50">
    {{-- Decorative shapes --}}
    <div class="absolute top-20 right-0 w-96 h-96 bg-sky-100/40 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-100/30 rounded-full blur-[100px]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-radial from-sky-50 to-transparent rounded-full opacity-60"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-32 lg:py-20">
        <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
            {{-- Left — Content --}}
            <div class="max-w-xl">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-50 border border-sky-100 mb-8">
                    <div class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></div>
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Platform Kesehatan #1</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-[#001B3D] leading-[1.1] tracking-tight">
                    Sistem Manajemen
                    <span class="text-sky-500 block">Klinik Terpadu</span>
                </h1>

                <p class="mt-6 text-lg text-slate-500 leading-relaxed max-w-md">
                    Kelola janji temu, konsultasi dokter, dan apotek digital dalam satu platform modern yang aman dan terpercaya.
                </p>

                {{-- Dual CTAs --}}
                <div class="flex flex-wrap items-center gap-4 mt-10">
                    <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 px-8 py-4 bg-[#001B3D] text-white font-semibold rounded-2xl shadow-xl shadow-[#001B3D]/15 hover:bg-[#002851] transition-all duration-300 hover:-translate-y-1">
                        Mulai Konsultasi
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#services" class="inline-flex items-center gap-2 px-7 py-4 text-slate-600 font-medium border border-slate-200 rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all">
                        Lihat Layanan
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-8 mt-14">
                    @php $stats = [
                        ['value' => '50+', 'label' => 'Dokter Ahli'],
                        ['value' => '10K+', 'label' => 'Pasien Aktif'],
                        ['value' => '24/7', 'label' => 'Layanan Online'],
                    ]; @endphp
                    @foreach($stats as $s)
                    <div>
                        <div class="text-2xl font-extrabold text-[#001B3D]">{{ $s['value'] }}</div>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $s['label'] }}</div>
                    </div>
                    @if(!$loop->last)<div class="w-px h-10 bg-slate-200"></div>@endif
                    @endforeach
                </div>
            </div>

            {{-- Right — Visual --}}
            <div class="relative hidden lg:flex justify-center">
                <div class="relative w-full max-w-md">
                    {{-- Main card --}}
                    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 p-6 relative z-10">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-12 h-12 bg-[#001B3D] rounded-2xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-[#001B3D]">MedCare Dashboard</div>
                                <div class="text-xs text-slate-400">Monitoring kesehatan real-time</div>
                            </div>
                        </div>
                        {{-- Mini chart visual --}}
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            @foreach([['Pasien', '1,234', 'sky'], ['Janji', '89', 'emerald'], ['Obat', '456', 'violet']] as $m)
                            <div class="p-3 rounded-xl bg-{{ $m[2] }}-50 border border-{{ $m[2] }}-100">
                                <div class="text-lg font-bold text-[#001B3D]">{{ $m[1] }}</div>
                                <div class="text-[10px] text-slate-400">{{ $m[0] }}</div>
                            </div>
                            @endforeach
                        </div>
                        {{-- Progress bars --}}
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs mb-1"><span class="text-slate-500">Konsultasi Hari Ini</span><span class="font-semibold text-[#001B3D]">78%</span></div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full w-[78%] bg-sky-500 rounded-full"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1"><span class="text-slate-500">Stok Obat Tersedia</span><span class="font-semibold text-[#001B3D]">92%</span></div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full w-[92%] bg-emerald-500 rounded-full"></div></div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating cards --}}
                    <div class="absolute -top-4 -right-8 p-3 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 z-20 animate-[float_6s_ease-in-out_infinite]">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <div class="text-xs"><div class="font-semibold text-[#001B3D]">Janji Dikonfirmasi</div><div class="text-slate-400 text-[10px]">Dr. Sarah · 10:00</div></div>
                        </div>
                    </div>
                    <div class="absolute -bottom-4 -left-6 p-3 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 z-20 animate-[float_6s_ease-in-out_2s_infinite]">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-sky-50 rounded-lg flex items-center justify-center"><svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></div>
                            <div class="text-xs"><div class="font-semibold text-[#001B3D]">Konsultasi Aktif</div><div class="text-slate-400 text-[10px]">3 percakapan baru</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
