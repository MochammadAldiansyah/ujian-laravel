<x-layouts.dashboard>
    <x-slot:title>Consultation Chat</x-slot:title>
    <x-slot:header>Chat with {{ $consultation->patient->name }}</x-slot:header>

    <div class="max-w-3xl space-y-4">
        {{-- Chat Messages --}}
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-4 max-h-[500px] overflow-y-auto" id="chatBox">
            @forelse($consultation->messages as $msg)
            <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%] px-4 py-3 rounded-2xl {{ $msg->sender_id === auth()->id() ? 'bg-blue-500/20 text-blue-100' : 'bg-slate-800 text-slate-200' }}">
                    <div class="text-xs font-medium {{ $msg->sender_id === auth()->id() ? 'text-blue-300' : 'text-slate-400' }} mb-1">{{ $msg->sender->name }}</div>
                    <p class="text-sm leading-relaxed">{{ $msg->body }}</p>
                    @if($msg->attachment)
                    <a href="{{ Storage::url($msg->attachment) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-xs text-cyan-400 hover:underline">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        Attachment
                    </a>
                    @endif
                    <div class="text-[10px] {{ $msg->sender_id === auth()->id() ? 'text-blue-400/60' : 'text-slate-500' }} mt-1">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-8 text-slate-500 text-sm">No messages yet. Start the conversation.</div>
            @endforelse
        </div>

        {{-- Send Message Form --}}
        @if($consultation->status->value === 'active')
        <form method="POST" action="{{ route('doctor.consultations.message', $consultation) }}" enctype="multipart/form-data" class="flex items-end gap-3">
            @csrf
            <div class="flex-1">
                <textarea name="body" rows="2" placeholder="Type your message..." required class="w-full px-4 py-3 bg-slate-800 border border-white/10 rounded-xl text-sm text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none resize-none"></textarea>
            </div>
            <div class="flex gap-2">
                <label class="cursor-pointer p-3 rounded-xl bg-slate-800 border border-white/10 text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <input type="file" name="attachment" class="hidden">
                </label>
                <button type="submit" class="p-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 text-white hover:shadow-lg hover:shadow-blue-500/25 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        </form>

        {{-- Actions --}}
        <div class="flex gap-3">
            <a href="{{ route('doctor.prescriptions.create', ['consultation_id' => $consultation->id]) }}" class="px-5 py-2.5 bg-emerald-500/15 text-emerald-400 text-sm font-medium rounded-xl hover:bg-emerald-500/25 transition-colors">Write Prescription</a>
            <form method="POST" action="{{ route('doctor.consultations.update', $consultation) }}">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="completed">
                <button class="px-5 py-2.5 bg-slate-800 border border-white/10 text-slate-300 text-sm rounded-xl hover:bg-white/5 transition-colors">End Consultation</button>
            </form>
        </div>
        @else
        <div class="p-4 bg-slate-800/50 border border-white/5 rounded-xl text-center text-sm text-slate-400">This consultation has been {{ $consultation->status->label() }}.</div>
        @endif
    </div>

    <script>document.getElementById('chatBox')?.scrollTo(0, 999999);</script>
</x-layouts.dashboard>
