<x-layouts.dashboard>
    <x-slot:title>My Schedule</x-slot:title>
    <x-slot:header>Manage Schedule</x-slot:header>

    {{-- Add Schedule --}}
    <div class="mb-8">
        <form method="POST" action="{{ route('doctor.schedules.store') }}" class="rounded-2xl bg-slate-900/50 border border-white/5 p-6">
            @csrf
            <h3 class="text-sm font-semibold text-white mb-4">Add New Schedule Slot</h3>
            <div class="grid sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Day</label>
                    <select name="day_of_week" required class="w-full px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                        @foreach($daysOfWeek as $day)
                        <option value="{{ $day->value }}">{{ $day->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Start Time</label>
                    <input type="time" name="start_time" value="08:00" required class="w-full px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">End Time</label>
                    <input type="time" name="end_time" value="16:00" required class="w-full px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1.5">Max Patients</label>
                    <div class="flex gap-2">
                        <input type="number" name="max_patients" value="15" min="1" required class="flex-1 px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                        <button type="submit" class="px-4 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold rounded-xl">Add</button>
                    </div>
                </div>
            </div>
            @if($errors->any())
            <div class="mt-3 text-xs text-red-400">{{ $errors->first() }}</div>
            @endif
        </form>
    </div>

    {{-- Current Schedule --}}
    <div class="rounded-2xl bg-slate-900/50 border border-white/5 overflow-hidden">
        <div class="px-6 py-4 border-b border-white/5"><h3 class="text-sm font-semibold text-white">Current Schedule</h3></div>
        <div class="divide-y divide-white/5">
            @forelse($schedules as $s)
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-blue-500/15 rounded-xl flex items-center justify-center text-xs font-bold text-blue-400">{{ $s->day_of_week->shortLabel() }}</div>
                    <div>
                        <div class="font-medium text-white">{{ $s->day_of_week->label() }}</div>
                        <div class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }} — {{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }} · Max {{ $s->max_patients }} patients</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 text-xs rounded-full {{ $s->is_available ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400' }}">{{ $s->is_available ? 'Active' : 'Off' }}</span>
                    <form method="POST" action="{{ route('doctor.schedules.destroy', $s) }}" onsubmit="return confirm('Remove?')">
                        @csrf @method('DELETE')
                        <button class="p-1.5 rounded-lg hover:bg-white/5 text-slate-400 hover:text-red-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">No schedule set. Add your first slot above.</div>
            @endforelse
        </div>
    </div>
</x-layouts.dashboard>
