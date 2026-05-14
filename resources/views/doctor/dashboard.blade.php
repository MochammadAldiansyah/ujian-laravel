<x-layouts.dashboard>
    <x-slot:title>Dashboard Dokter</x-slot:title>
    <x-slot:header>Ruang Kerja Klinis</x-slot:header>

    <div class="flex flex-wrap gap-4 mb-8 p-4 rounded-2xl bg-gradient-to-r from-teal-50 via-white to-white border border-teal-100">
        @php $strips = [
            ['label' => 'Pasien Hari Ini', 'value' => $stats['todayPatients'], 'color' => 'teal'],
            ['label' => 'Antrian Menunggu', 'value' => $stats['pendingQueue'], 'color' => 'amber'],
            ['label' => 'Konsultasi Aktif', 'value' => $stats['activeConsultations'], 'color' => 'emerald'],
            ['label' => 'Selesai Hari Ini', 'value' => $stats['completedToday'], 'color' => 'sky'],
        ]; @endphp
        @foreach($strips as $s)
        <div class="flex items-center gap-3 px-4 py-2">
            <div class="w-2 h-2 rounded-full bg-{{ $s['color'] }}-500"></div>
            <div><div class="text-xl font-extrabold text-[#001B3D]">{{ $s['value'] }}</div><div class="text-[11px] text-slate-400">{{ $s['label'] }}</div></div>
        </div>
        @if(!$loop->last)<div class="w-px h-10 bg-slate-200 hidden sm:block"></div>@endif
        @endforeach
    </div>

    <div class="grid lg:grid-cols-5 gap-5">
        <div class="lg:col-span-3 rounded-2xl bg-white border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#001B3D] flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></div>Antrian Pasien Hari Ini</h3>
                <a href="{{ route('doctor.queue.index') }}" class="text-xs text-teal-500 hover:text-teal-600">Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($stats['todayQueue'] as $apt)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-teal-50 border border-teal-100 flex items-center justify-center text-xs font-bold text-teal-600">{{ str_pad($apt->queue_number, 2, '0', STR_PAD_LEFT) }}</div>
                        <div><div class="text-sm font-medium text-[#001B3D]">{{ $apt->patient->name }}</div><div class="text-xs text-slate-400">{{ $apt->notes ? Str::limit($apt->notes, 30) : 'Tanpa catatan' }}</div></div>
                    </div>
                    <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-50 text-{{ $apt->status->color() }}-600 border border-{{ $apt->status->color() }}-100">{{ $apt->status->label() }}</span>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-sm text-slate-400">Tidak ada pasien dalam antrian hari ini.</div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="p-5 rounded-2xl bg-white border border-slate-100">
                <h4 class="text-sm font-semibold text-[#001B3D] mb-4">Link Cepat</h4>
                <div class="space-y-2">
                    <a href="{{ route('doctor.consultations.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                        <div class="w-9 h-9 bg-teal-50 border border-teal-100 rounded-xl flex items-center justify-center"><svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></div>
                        <div><div class="text-sm font-medium text-[#001B3D] group-hover:text-teal-600 transition-colors">Konsultasi</div><div class="text-xs text-slate-400">Lihat chat aktif</div></div>
                    </a>
                    <a href="{{ route('doctor.schedules.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group">
                        <div class="w-9 h-9 bg-sky-50 border border-sky-100 rounded-xl flex items-center justify-center"><svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        <div><div class="text-sm font-medium text-[#001B3D] group-hover:text-sky-600 transition-colors">Jadwal Saya</div><div class="text-xs text-slate-400">Atur ketersediaan</div></div>
                    </a>
                </div>
            </div>
            <div class="p-5 rounded-2xl bg-gradient-to-br from-teal-50 to-white border border-teal-100">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 bg-teal-50 border border-teal-200 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                    <h4 class="text-sm font-semibold text-[#001B3D]">Ringkasan Hari Ini</h4>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Anda memiliki {{ $stats['pendingQueue'] }} pasien menunggu dan {{ $stats['activeConsultations'] }} konsultasi aktif. Tetap semangat! 💪</p>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
