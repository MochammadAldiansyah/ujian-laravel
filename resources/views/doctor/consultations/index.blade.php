<x-layouts.dashboard>
    <x-slot:title>Consultations</x-slot:title>
    <x-slot:header>My Consultations</x-slot:header>

    <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
        <div class="divide-y divide-white/5">
            @forelse($consultations as $c)
            <a href="{{ route('doctor.consultations.show', $c) }}" class="px-6 py-4 flex items-center justify-between hover:bg-white/[0.02] transition-colors block">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg flex items-center justify-center text-sm font-bold text-white">{{ substr($c->patient->name, 0, 2) }}</div>
                    <div>
                        <div class="font-medium text-white">{{ $c->patient->name }}</div>
                        <div class="text-xs text-slate-400">Started {{ $c->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $c->status->color() }}-500/15 text-{{ $c->status->color() }}-400">{{ $c->status->label() }}</span>
            </a>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">No consultations yet.</div>
            @endforelse
        </div>
        @if($consultations->hasPages())
        <div class="px-6 py-4 border-t border-white/5">{{ $consultations->links() }}</div>
        @endif
    </div>
</x-layouts.dashboard>
