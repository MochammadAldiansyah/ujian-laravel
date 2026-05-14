@props(['featuredDoctors' => collect()])
{{-- Doctors Section — Light Theme --}}
<section id="doctors" class="relative py-24 lg:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-14">
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-50 border border-sky-100 mb-6">
                    <span class="text-xs font-semibold text-sky-600 uppercase tracking-wider">Tim Spesialis</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#001B3D] tracking-tight">
                    Temui <span class="text-sky-500">dokter Anda</span>
                </h2>
                <p class="mt-3 text-slate-500 max-w-md">Spesialis berpengalaman dan tersertifikasi siap memberikan perawatan medis personal.</p>
            </div>
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-[#001B3D] border border-slate-200 rounded-xl hover:bg-slate-50 transition-all shrink-0">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($featuredDoctors as $profile)
            <div class="group rounded-3xl bg-white border border-slate-100 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-100/40 transition-all duration-500 overflow-hidden hover:-translate-y-2">
                <div class="relative h-48 bg-gradient-to-br from-sky-50 to-slate-50 flex items-center justify-center overflow-hidden">
                    @if($profile->user->avatar)
                    <img src="{{ Storage::url($profile->user->avatar) }}" alt="{{ $profile->user->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-24 h-24 bg-[#001B3D] rounded-3xl flex items-center justify-center text-2xl font-bold text-white shadow-lg shadow-[#001B3D]/15">
                        {{ substr($profile->user->name, 0, 2) }}
                    </div>
                    @endif
                    <div class="absolute top-4 right-4 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm border border-slate-100 shadow-sm">
                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[10px] font-medium text-emerald-600">Online</span>
                    </div>
                </div>
                <div class="p-5">
                    <h3 class="font-bold text-[#001B3D] group-hover:text-sky-600 transition-colors">{{ $profile->user->name }}</h3>
                    <p class="text-sm text-sky-500 mt-0.5">{{ $profile->specialization }}</p>
                    <div class="flex items-center gap-3 mt-4 text-xs text-slate-400">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $profile->experience_years }} thn
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            4.9
                        </span>
                    </div>
                    <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-100">
                        <span class="text-sm font-semibold text-[#001B3D]">Rp {{ number_format($profile->consultation_fee, 0, ',', '.') }}</span>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-semibold text-white bg-[#001B3D] rounded-xl hover:bg-[#002851] transition-colors">Booking</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12 text-slate-400">Dokter akan ditampilkan di sini.</div>
            @endforelse
        </div>
    </div>
</section>
