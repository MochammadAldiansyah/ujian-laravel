{{-- Services Bento Grid — Light Theme --}}
<section id="services" class="relative py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-50 border border-sky-100 mb-6">
                <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Layanan Kami</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#001B3D] tracking-tight">
                Semua yang Anda butuhkan <br>untuk <span class="text-sky-500">kesehatan modern</span>
            </h2>
            <p class="mt-4 text-slate-500 leading-relaxed">Layanan medis komprehensif yang dirancang untuk kehidupan Anda, kapan saja, di mana saja.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            {{-- Large — Appointments --}}
            <div class="md:col-span-4 group relative p-8 rounded-3xl bg-gradient-to-br from-slate-50 to-white border border-slate-100 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-100/50 transition-all duration-500">
                <div class="w-14 h-14 bg-[#001B3D] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#001B3D] mb-2">Janji Temu Pintar</h3>
                <p class="text-slate-500 text-sm leading-relaxed max-w-md">Buat janji temu berdasarkan jadwal dokter secara real-time. Sistem antrian otomatis menghilangkan kebingungan di ruang tunggu.</p>
                <div class="flex items-center gap-3 mt-6">
                    <span class="px-3 py-1.5 rounded-lg bg-sky-50 text-xs font-medium text-sky-600 border border-sky-100">Auto Queue</span>
                    <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-xs font-medium text-emerald-600 border border-emerald-100">Real-time</span>
                    <span class="px-3 py-1.5 rounded-lg bg-slate-50 text-xs font-medium text-slate-500 border border-slate-100">Pengingat</span>
                </div>
            </div>

            {{-- Small — Chat --}}
            <div class="md:col-span-2 group p-6 rounded-3xl bg-gradient-to-br from-sky-50 to-white border border-sky-100 hover:shadow-lg hover:shadow-sky-100/40 transition-all duration-500 flex flex-col justify-between">
                <div class="w-12 h-12 bg-sky-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[#001B3D] mb-1">Chat Langsung</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Konsultasi real-time dengan dokter. Kirim file, dapatkan saran instan.</p>
                </div>
            </div>

            {{-- Small — Pharmacy --}}
            <div class="md:col-span-2 group p-6 rounded-3xl bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 hover:shadow-lg hover:shadow-emerald-100/40 transition-all duration-500 flex flex-col justify-between">
                <div class="w-12 h-12 bg-emerald-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[#001B3D] mb-1">Apotek Online</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Cari obat, pesan online, dan pantau status pengiriman.</p>
                </div>
            </div>

            {{-- Large — Prescriptions --}}
            <div class="md:col-span-4 group relative p-8 rounded-3xl bg-gradient-to-br from-violet-50 to-white border border-violet-100 hover:border-violet-200 hover:shadow-xl hover:shadow-violet-100/50 transition-all duration-500">
                <div class="w-14 h-14 bg-violet-500 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#001B3D] mb-2">E-Resep Digital</h3>
                <p class="text-slate-500 text-sm leading-relaxed max-w-md">Dokter membuat e-resep saat konsultasi dengan detail dosis, frekuensi, dan durasi. Semua tercatat dalam riwayat medis Anda.</p>
                <div class="flex items-center gap-3 mt-6">
                    <span class="px-3 py-1.5 rounded-lg bg-violet-50 text-xs font-medium text-violet-600 border border-violet-100">E-Records</span>
                    <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-xs font-medium text-emerald-600 border border-emerald-100">Aman</span>
                </div>
            </div>

            {{-- Stat Cards --}}
            <div class="md:col-span-2 p-6 rounded-3xl bg-[#001B3D] text-center">
                <div class="text-3xl font-extrabold text-white mb-1">99.9%</div>
                <div class="text-sm text-sky-300">Uptime</div>
            </div>
            <div class="md:col-span-2 p-6 rounded-3xl bg-sky-500 text-center">
                <div class="text-3xl font-extrabold text-white mb-1">&lt; 3min</div>
                <div class="text-sm text-sky-100">Respons Cepat</div>
            </div>
            <div class="md:col-span-2 p-6 rounded-3xl bg-[#001B3D] text-center">
                <div class="text-3xl font-extrabold text-white mb-1">HIPAA</div>
                <div class="text-sm text-sky-300">Compliant</div>
            </div>
        </div>
    </div>
</section>
