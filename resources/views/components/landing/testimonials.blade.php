{{-- Testimonials — Light Theme Masonry --}}
<section id="testimonials" class="relative py-24 lg:py-32 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-50 border border-sky-100 mb-6">
                <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Testimoni Pasien</span>
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#001B3D] tracking-tight">
                Dipercaya oleh <span class="text-sky-500">ribuan pasien</span>
            </h2>
            <p class="mt-4 text-slate-500">Cerita nyata dari pasien nyata tentang pengalaman mereka bersama MedCare.</p>
        </div>

        @php $testimonials = [
            ['name' => 'Ahmad Yusuf', 'role' => 'Pasien · 2 tahun', 'text' => 'MedCare mengubah cara saya mengelola kesehatan. Membuat janji temu sangat mudah, dan konsultasi chat menghemat banyak perjalanan ke klinik. E-resepnya sangat praktis.', 'rating' => 5, 'verified' => true],
            ['name' => 'Siti Nurhaliza', 'role' => 'Pasien', 'text' => 'Dokter di sini benar-benar peduli. Dr. Sarah meluangkan waktu untuk menjelaskan semuanya. Sangat suka platformnya!', 'rating' => 5, 'verified' => true],
            ['name' => 'Budi Santoso', 'role' => 'Pasien · 1 tahun', 'text' => 'Akhirnya ada platform medis yang tidak terasa klinis dan dingin. Fitur apotek benar-benar game-changer — saya bisa memesan obat rutin tanpa keluar rumah.', 'rating' => 5, 'verified' => true],
            ['name' => 'Dewi Lestari', 'role' => 'Pasien', 'text' => 'Respon cepat, dokter profesional, dan aplikasi yang indah. Apa lagi yang bisa diminta?', 'rating' => 4, 'verified' => false],
            ['name' => 'Riko Firmansyah', 'role' => 'Pasien · 3 tahun', 'text' => 'Saya merekomendasikan MedCare ke seluruh keluarga saya. Sistem antrian berarti tidak ada waktu menunggu. Fitur rekam medis memberi ketenangan pikiran.', 'rating' => 5, 'verified' => true],
            ['name' => 'Maya Indah', 'role' => 'Pasien', 'text' => 'Chat konsultasinya terasa natural dan aman. Dokter saya sangat teliti dan resep tiba di apotek dalam satu jam.', 'rating' => 5, 'verified' => true],
        ]; @endphp

        <div class="columns-1 md:columns-2 lg:columns-3 gap-5 space-y-5">
            @foreach($testimonials as $t)
            <div class="break-inside-avoid rounded-3xl bg-white border border-slate-100 p-6 hover:shadow-lg hover:shadow-slate-100/60 transition-all duration-300">
                <div class="flex items-center gap-0.5 mb-4">
                    @for($i = 0; $i < $t['rating']; $i++)
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    @endfor
                    @for($i = $t['rating']; $i < 5; $i++)
                    <svg class="w-4 h-4 text-slate-200" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    @endfor
                </div>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $t['text'] }}</p>
                <div class="flex items-center gap-3 mt-5 pt-4 border-t border-slate-100">
                    <div class="w-9 h-9 bg-[#001B3D] rounded-xl flex items-center justify-center text-xs font-bold text-white">{{ substr($t['name'], 0, 1) }}</div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-[#001B3D] flex items-center gap-2">
                            {{ $t['name'] }}
                            @if($t['verified'])
                            <svg class="w-4 h-4 text-sky-500" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>
                        <div class="text-xs text-slate-400">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
