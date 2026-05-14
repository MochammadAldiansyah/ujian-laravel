<x-layouts.dashboard>
    <x-slot:title>My Appointments</x-slot:title>
    <x-slot:header>My Appointments</x-slot:header>

    <div class="flex justify-end mb-6">
        <a href="{{ route('patient.appointments.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Book Appointment
        </a>
    </div>

    <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
        <div class="divide-y divide-white/5">
            @forelse($appointments as $apt)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-white/[0.02] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-500/15 rounded-xl flex items-center justify-center text-sm font-bold text-blue-400">#{{ $apt->queue_number }}</div>
                    <div>
                        <div class="font-medium text-white">{{ $apt->doctor->name }}</div>
                        <div class="text-xs text-slate-400">{{ $apt->appointment_date->format('l, d M Y') }}</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-500/15 text-{{ $apt->status->color() }}-400">{{ $apt->status->label() }}</span>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">No appointments yet. <a href="{{ route('patient.appointments.create') }}" class="text-blue-400 hover:underline">Book one now!</a></div>
            @endforelse
        </div>
        @if($appointments->hasPages())
        <div class="px-6 py-4 border-t border-white/5">{{ $appointments->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
