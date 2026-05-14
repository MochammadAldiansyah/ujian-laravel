{{-- About Section — Light Theme --}}
<section id="about" class="relative py-24 lg:py-32 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            {{-- Left — Visual --}}
            <div class="relative">
                <div class="relative max-w-md mx-auto">
                    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 relative z-10">
                        <div class="w-16 h-16 mx-auto bg-[#001B3D] rounded-3xl flex items-center justify-center shadow-lg shadow-[#001B3D]/15 mb-6">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z"/></svg>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-[#001B3D] mb-2">Misi Kami</div>
                            <p class="text-sm text-slate-500 leading-relaxed">Menjadikan layanan kesehatan berkualitas dapat diakses, terjangkau, dan berpusat pada manusia untuk semua.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mt-6">
                            <div class="p-4 rounded-xl bg-sky-50 border border-sky-100 text-center">
                                <div class="text-xl font-bold text-[#001B3D]">8+</div>
                                <div class="text-[11px] text-slate-400">Tahun Aktif</div>
                            </div>
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-100 text-center">
                                <div class="text-xl font-bold text-[#001B3D]">15</div>
                                <div class="text-[11px] text-slate-400">Spesialisasi</div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute inset-0 rounded-3xl bg-sky-100/50 rotate-3 -z-10 scale-[1.02]"></div>
                </div>
            </div>

            {{-- Right — Content --}}
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-50 border border-sky-100 mb-6">
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Tentang MedCare</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#001B3D] tracking-tight leading-tight">
                    Dibangun untuk manusia,<br>
                    <span class="text-sky-500">didukung oleh kepedulian.</span>
                </h2>

                <p class="mt-6 text-slate-500 leading-relaxed">
                    MedCare mengubah pengalaman kesehatan Anda. Kami menghubungkan pasien dengan profesional medis terpercaya melalui platform cerdas yang mengutamakan kesejahteraan manusia — bukan birokrasi.
                </p>

                <div class="mt-8 space-y-4">
                    @php $features = [
                        ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Profesional Terverifikasi', 'desc' => 'Setiap dokter memiliki kredensial dan telah diverifikasi', 'color' => 'sky'],
                        ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'title' => 'Enkripsi End-to-End', 'desc' => 'Data medis Anda selalu terlindungi', 'color' => 'emerald'],
                        ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Akses Instan', 'desc' => 'Pesan, konsultasi, dan dapatkan resep dalam hitungan menit', 'color' => 'violet'],
                    ]; @endphp
                    @foreach($features as $f)
                    <div class="flex items-start gap-4 p-4 rounded-2xl hover:bg-white transition-colors group border border-transparent hover:border-slate-100 hover:shadow-sm">
                        <div class="w-10 h-10 shrink-0 bg-{{ $f['color'] }}-50 border border-{{ $f['color'] }}-100 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-{{ $f['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/></svg>
                        </div>
                        <div>
                            <h4 class="font-semibold text-[#001B3D] text-sm">{{ $f['title'] }}</h4>
                            <p class="text-sm text-slate-500 mt-0.5">{{ $f['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
