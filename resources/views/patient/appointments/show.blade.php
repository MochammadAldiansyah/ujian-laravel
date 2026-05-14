<x-layouts.dashboard>
    <x-slot:title>Appointment Detail</x-slot:title>
    <x-slot:header>Appointment #{{ $appointment->id }}</x-slot:header>

    <div class="max-w-2xl">
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-4">
            <div class="flex items-start justify-between">
                <h3 class="text-lg font-bold text-white">{{ $appointment->doctor->name }}</h3>
                <span class="px-3 py-1 text-xs rounded-full font-medium bg-{{ $appointment->status->color() }}-500/15 text-{{ $appointment->status->color() }}-400">{{ $appointment->status->label() }}</span>
            </div>
            <div class="text-sm text-slate-400">{{ $appointment->doctor->doctorProfile?->specialization }}</div>
            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-white/5 text-sm">
                <div><span class="text-xs text-slate-500">Date</span><div class="text-white font-medium">{{ $appointment->appointment_date->format('d M Y') }}</div></div>
                <div><span class="text-xs text-slate-500">Queue</span><div class="text-white font-medium">#{{ $appointment->queue_number }}</div></div>
                <div><span class="text-xs text-slate-500">Schedule</span><div class="text-white font-medium">{{ $appointment->schedule ? \Carbon\Carbon::parse($appointment->schedule->start_time)->format('H:i') . '—' . \Carbon\Carbon::parse($appointment->schedule->end_time)->format('H:i') : '—' }}</div></div>
            </div>
            @if($appointment->notes)
            <div class="pt-4 border-t border-white/5">
                <span class="text-xs text-slate-500">Notes</span>
                <p class="text-sm text-slate-300 mt-1">{{ $appointment->notes }}</p>
            </div>
            @endif
        </div>
        <div class="mt-4"><a href="{{ route('patient.appointments.index') }}" class="text-sm text-blue-400 hover:text-blue-300">← Back to appointments</a></div>
    </div>
</x-layouts.dashboard>
