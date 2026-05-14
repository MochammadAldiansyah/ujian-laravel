<x-layouts.dashboard>
    <x-slot:title>Chat with {{ $consultation->doctor->name }}</x-slot:title>
    <x-slot:header>Chat with {{ $consultation->doctor->name }}</x-slot:header>

    <div class="max-w-3xl space-y-4">
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-4 max-h-[500px] overflow-y-auto" id="chatBox">
            @forelse($consultation->messages as $msg)
            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%] px-4 py-3 rounded-2xl {{ $msg->sender_id === auth()->id() ? 'bg-blue-500/20 text-blue-100' : 'bg-slate-800 text-slate-200' }}">
                    <div class="text-xs font-medium {{ $msg->sender_id === auth()->id() ? 'text-blue-300' : 'text-slate-400' }} mb-1">{{ $msg->sender->name }}</div>
                    <p class="text-sm leading-relaxed">{{ $msg->body }}</p>
                    @if($msg->attachment)
                    <a href="{{ Storage::url($msg->attachment) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-xs text-cyan-400 hover:underline">📎 Attachment</a>
                    @endif
                    <div class="text-[10px] {{ $msg->sender_id === auth()->id() ? 'text-blue-400/60' : 'text-slate-500' }} mt-1">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-8 text-slate-500 text-sm">No messages yet.</div>
            @endforelse
        </div>

        {{-- Prescriptions --}}
        @if($consultation->prescriptions->isNotEmpty())
        <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-4">
            <h4 class="text-sm font-semibold text-emerald-400 mb-2">📋 Prescriptions</h4>
            @foreach($consultation->prescriptions as $p)
            <div class="text-sm text-slate-300">
                <span class="font-medium">{{ $p->diagnosis ?? 'Prescription' }}</span> — {{ $p->items->count() }} medicines
                <span class="text-xs text-slate-400 ml-2">{{ $p->created_at->format('d M Y') }}</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($consultation->status->value === 'active')
        <form method="POST" action="{{ route('patient.consultations.message', $consultation) }}" enctype="multipart/form-data" class="flex items-end gap-3">
            @csrf
            <textarea name="body" rows="2" placeholder="Type your message..." required class="flex-1 px-4 py-3 bg-slate-800 border border-white/10 rounded-xl text-sm text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none resize-none"></textarea>
            <button type="submit" class="p-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
        @else
        <div class="p-4 bg-slate-800/50 border border-white/5 rounded-xl text-center text-sm text-slate-400">This consultation has been {{ $consultation->status->label() }}.</div>
        @endif
    </div>
    <script>document.getElementById('chatBox')?.scrollTo(0, 999999);</script>
</x-layouts.dashboard>
