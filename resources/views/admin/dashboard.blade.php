<x-layouts.dashboard>
    <x-slot:title>Admin Dashboard</x-slot:title>
    <x-slot:header>Dashboard Overview</x-slot:header>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php $cards = [
            ['label' => 'Total Pasien', 'value' => $stats['totalPatients'], 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'sky', 'trend' => '+12%'],
            ['label' => 'Total Dokter', 'value' => $stats['totalDoctors'], 'icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'teal', 'trend' => '+2'],
            ['label' => 'Total Obat', 'value' => $stats['totalMedicines'], 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z', 'color' => 'emerald', 'trend' => 'Tersedia'],
            ['label' => 'Total Pesanan', 'value' => $stats['totalOrders'], 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'color' => 'violet', 'trend' => 'Bulan ini'],
        ]; @endphp
        @foreach($cards as $card)
        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-{{ $card['color'] }}-200 hover:shadow-lg hover:shadow-{{ $card['color'] }}-50 transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 bg-{{ $card['color'] }}-50 border border-{{ $card['color'] }}-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-{{ $card['color'] }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/></svg>
                </div>
                <span class="text-[11px] font-medium text-{{ $card['color'] }}-600 px-2 py-0.5 rounded-md bg-{{ $card['color'] }}-50 border border-{{ $card['color'] }}-100">{{ $card['trend'] }}</span>
            </div>
            <div class="text-3xl font-extrabold text-[#001B3D]">{{ number_format($card['value']) }}</div>
            <div class="text-sm text-slate-400 mt-1">{{ $card['label'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-5">
        <div class="rounded-2xl bg-white border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-[#001B3D]">Janji Temu Terbaru</h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs text-sky-500 hover:text-sky-600">Lihat Semua</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($stats['recentAppointments'] as $apt)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-[#001B3D] rounded-lg flex items-center justify-center text-[10px] font-bold text-white">{{ substr($apt->patient->name, 0, 2) }}</div>
                        <div><div class="text-sm font-medium text-[#001B3D]">{{ $apt->patient->name }}</div><div class="text-xs text-slate-400">dengan {{ $apt->doctor->name }}</div></div>
                    </div>
                    <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-50 text-{{ $apt->status->color() }}-600 border border-{{ $apt->status->color() }}-100">{{ $apt->status->label() }}</span>
                </div>
                @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada janji temu.</div>
                @endforelse
            </div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100"><h3 class="text-sm font-semibold text-[#001B3D]">Pesanan Terbaru</h3></div>
            <div class="divide-y divide-slate-50">
                @forelse($stats['recentOrders'] as $order)
                <div class="px-6 py-3.5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div><div class="text-sm font-medium text-[#001B3D]">{{ $order->order_number }}</div><div class="text-xs text-slate-400">{{ $order->patient->name }}</div></div>
                    <div class="text-sm font-semibold text-emerald-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                </div>
                @empty
                <div class="px-6 py-10 text-center text-sm text-slate-400">Belum ada pesanan.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.dashboard>
