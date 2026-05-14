<x-layouts.dashboard>
    <x-slot:title>Medical Records</x-slot:title>
    <x-slot:header>My Medical Records</x-slot:header>

    <div class="grid lg:grid-cols-2 gap-6">
        {{-- Prescriptions --}}
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5"><h3 class="text-sm font-semibold text-white">Prescription History</h3></div>
            <div class="divide-y divide-white/5">
                @forelse($prescriptions as $p)
                <div class="px-6 py-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="font-medium text-white">{{ $p->diagnosis ?? 'Prescription #' . $p->id }}</div>
                            <div class="text-xs text-slate-400">by {{ $p->doctor->name }} · {{ $p->created_at->format('d M Y') }}</div>
                        </div>
                        <span class="text-xs text-blue-400">{{ $p->items->count() }} medicines</span>
                    </div>
                    <div class="mt-2 space-y-1">
                        @foreach($p->items as $item)
                        <div class="text-xs text-slate-400">• {{ $item->medicine->name }} — {{ $item->dosage }}, {{ $item->frequency }}, {{ $item->duration }}</div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-slate-500 text-sm">No prescriptions yet.</div>
                @endforelse
            </div>
            @if($prescriptions->hasPages())
            <div class="px-6 py-4 border-t border-white/5">{{ $prescriptions->links() }}</div>
            @endif
        </div>

        {{-- Appointment History --}}
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5"><h3 class="text-sm font-semibold text-white">Appointment History</h3></div>
            <div class="divide-y divide-white/5">
                @forelse($appointmentHistory as $apt)
                <div class="px-6 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-sm text-white">{{ $apt->doctor->name }}</div>
                        <div class="text-xs text-slate-400">{{ $apt->appointment_date->format('d M Y') }}</div>
                    </div>
                    <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-500/15 text-{{ $apt->status->color() }}-400">{{ $apt->status->label() }}</span>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-slate-500 text-sm">No appointment history.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.dashboard>
