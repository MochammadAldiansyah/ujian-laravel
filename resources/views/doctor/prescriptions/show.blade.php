<x-layouts.dashboard>
    <x-slot:title>Prescription</x-slot:title>
    <x-slot:header>Prescription Detail</x-slot:header>

    <div class="max-w-2xl space-y-6">
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6">
            <div class="flex justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-white">Prescription #{{ $prescription->id }}</h3>
                    <p class="text-sm text-slate-400">{{ $prescription->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="text-right text-sm text-slate-400">
                    <div>Patient: <span class="text-white">{{ $prescription->patient->name }}</span></div>
                    <div>Doctor: <span class="text-white">{{ $prescription->doctor->name }}</span></div>
                </div>
            </div>
            @if($prescription->diagnosis)
            <div class="mb-4 p-3 bg-blue-500/10 border border-blue-500/20 rounded-xl">
                <div class="text-xs text-blue-400 font-semibold mb-1">Diagnosis</div>
                <p class="text-sm text-slate-200">{{ $prescription->diagnosis }}</p>
            </div>
            @endif
            @if($prescription->notes)
            <div class="text-sm text-slate-400 mb-4">{{ $prescription->notes }}</div>
            @endif
        </div>

        <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-white/5"><h3 class="text-sm font-semibold text-white">Prescribed Medicines</h3></div>
            <div class="divide-y divide-white/5">
                @foreach($prescription->items as $item)
                <div class="px-6 py-4">
                    <div class="font-medium text-white">{{ $item->medicine->name }}</div>
                    <div class="text-sm text-slate-400 mt-1">{{ $item->dosage }} · {{ $item->frequency }} · {{ $item->duration }}</div>
                    @if($item->instructions)
                    <div class="text-xs text-cyan-400 mt-1">{{ $item->instructions }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.dashboard>
