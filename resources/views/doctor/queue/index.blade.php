<x-layouts.dashboard>
    <x-slot:title>Patient Queue</x-slot:title>
    <x-slot:header>Patient Queue</x-slot:header>

    <div class="mb-6">
        <form method="GET" class="flex items-center gap-3">
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
        </form>
    </div>

    <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
        <div class="divide-y divide-white/5">
            @forelse($queue as $apt)
            <div class="px-6 py-4 flex items-center justify-between hover:bg-white/[0.02] transition-colors">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-500/15 rounded-xl flex items-center justify-center text-lg font-bold text-blue-400">#{{ $apt->queue_number }}</div>
                    <div>
                        <div class="font-medium text-white">{{ $apt->patient->name }}</div>
                        <div class="text-xs text-slate-400">{{ $apt->notes ? Str::limit($apt->notes, 60) : 'No complaints noted' }}</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $apt->status->color() }}-500/15 text-{{ $apt->status->color() }}-400">{{ $apt->status->label() }}</span>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">No patients in queue for this date.</div>
            @endforelse
        </div>
        @if($queue->hasPages())
        <div class="px-6 py-4 border-t border-white/5">{{ $queue->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
