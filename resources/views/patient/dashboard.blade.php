<x-layouts.dashboard>
    <x-slot:title>Dashboard Pasien</x-slot:title>
    <x-slot:header>Dashboard Saya</x-slot:header>

    <div class="relative rounded-3xl overflow-hidden mb-8 p-8 bg-gradient-to-br from-sky-50 via-white to-emerald-50 border border-sky-100">
        <div class="absolute top-0 right-0 w-72 h-72 bg-sky-100/40 rounded-full blur-[80px]"></div>
        <div class="relative z-10">
            <h2 class="text-2xl font-bold text-[#001B3D] mb-2">Selamat datang, {{ auth()->user()->name }} 👋</h2>
            <p class="text-slate-500 max-w-lg">Kesehatan Anda penting. Berikut ringkasan terbaru.</p>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php $statCards = [
            ['label' => 'Janji Mendatang', 'value' => $stats['upcomingAppointments'], 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'sky'],
            ['label' => 'Konsultasi Aktif', 'value' => $stats['activeConsultations'], 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'color' => 'teal'],
            ['label' => 'Total Pesanan', 'value' => $stats['totalOrders'], 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'color' => 'emerald'],
            ['label' => 'Total Resep', 'value' => $stats['totalPrescriptions'], 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'violet'],
        ]; @endphp
        @foreach($statCards as $card)
        <div class="p-5 rounded-2xl bg-white border border-slate-100 hover:border-{{ $card['color'] }}-200 hover:shadow-lg hover:shadow-{{ $card['color'] }}-50 transition-all duration-300 group">
            <div class="w-10 h-10 bg-{{ $card['color'] }}-50 border border-{{ $card['color'] }}-100 rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5 text-{{ $card['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/></svg>
            </div>
            <div class="text-2xl font-extrabold text-[#001B3D]">{{ $card['value'] }}</div>
            <div class="text-sm text-slate-400 mt-0.5">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    <h3 class="text-sm font-semibold text-[#001B3D] mb-4">Aksi Cepat</h3>
    <div class="grid sm:grid-cols-3 gap-4 mb-8">
        @php $actions = [
            ['route' => 'patient.appointments.create', 'label' => 'Buat Janji', 'desc' => 'Jadwalkan kunjungan ke dokter', 'icon' => 'M12 6v6m0 0v6m0-6h6m-6 0H6', 'color' => 'sky'],
            ['route' => 'patient.pharmacy.index', 'label' => 'Apotek Online', 'desc' => 'Pesan obat dari rumah', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'color' => 'emerald'],
            ['route' => 'patient.records.index', 'label' => 'Rekam Medis', 'desc' => 'Lihat riwayat kesehatan', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'violet'],
        ]; @endphp
        @foreach($actions as $action)
        <a href="{{ route($action['route']) }}" class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-{{ $action['color'] }}-200 hover:shadow-lg hover:shadow-{{ $action['color'] }}-50 transition-all duration-300 hover:-translate-y-1">
            <div class="w-12 h-12 bg-{{ $action['color'] }}-50 border border-{{ $action['color'] }}-100 rounded-2xl flex items-center justify-center mb-3"><svg class="w-6 h-6 text-{{ $action['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $action['icon'] }}"/></svg></div>
            <h4 class="font-semibold text-[#001B3D] group-hover:text-{{ $action['color'] }}-600 transition-colors">{{ $action['label'] }}</h4>
            <p class="text-xs text-slate-400 mt-1">{{ $action['desc'] }}</p>
        </a>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-[#001B3D]">Janji Temu Terbaru</h3>
            <a href="{{ route('patient.appointments.index') }}" class="text-xs text-sky-500 hover:text-sky-600">Lihat Semua</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($stats['recentAppointments'] as $apt)
            <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-[#001B3D] rounded-lg flex items-center justify-center text-[10px] font-bold text-white">{{ substr($apt->doctor->name, 0, 2) }}</div>
                    <div><div class="text-sm font-medium text-[#001B3D]">{{ $apt->doctor->name }}</div><div class="text-xs text-slate-400">{{ $apt->appointment_date->format('d M Y') }}</div></div>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-50 text-{{ $apt->status->color() }}-600 border border-{{ $apt->status->color() }}-100">{{ $apt->status->label() }}</span>
            </div>
            @empty
            <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada janji temu. <a href="{{ route('patient.appointments.create') }}" class="text-sky-500">Buat sekarang!</a></div>
            @endforelse
        </div>
    </div>
</x-layouts.dashboard>
