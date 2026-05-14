<x-layouts.dashboard>
    <x-slot:title>Book Appointment</x-slot:title>
    <x-slot:header>Book an Appointment</x-slot:header>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-6">
            @csrf
            <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Select Doctor</label>
                    <select name="doctor_id" onchange="this.form.action='{{ route('patient.appointments.create') }}'; this.form.method='GET'; this.form.submit();" class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                        <option value="">Choose a doctor...</option>
                        @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ request('doctor_id') == $doc->id ? 'selected' : '' }}>{{ $doc->name }} — {{ $doc->doctorProfile?->specialization ?? 'General' }} (Rp {{ number_format($doc->doctorProfile?->consultation_fee ?? 0, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>

                @if($selectedDoctor)
                <div class="p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl">
                    <div class="text-sm font-medium text-white">{{ $selectedDoctor->name }}</div>
                    <div class="text-xs text-slate-400 mt-1">{{ $selectedDoctor->doctorProfile?->specialization }} · {{ $selectedDoctor->doctorProfile?->experience_years }} years exp.</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Select Schedule</label>
                    <select name="schedule_id" required class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                        <option value="">Choose a schedule...</option>
                        @foreach($schedules as $s)
                        <option value="{{ $s->id }}">{{ $s->day_of_week->label() }} · {{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}—{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }} (Max: {{ $s->max_patients }})</option>
                        @endforeach
                    </select>
                    @error('schedule_id') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Appointment Date</label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                    @error('appointment_date') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Complaints / Notes</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none resize-none" placeholder="Describe your symptoms...">{{ old('notes') }}</textarea>
                </div>
                @endif
            </div>

            @if($selectedDoctor)
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold rounded-xl">Book Appointment</button>
                <a href="{{ route('patient.appointments.index') }}" class="px-6 py-2.5 border border-slate-600 text-slate-300 text-sm rounded-xl hover:bg-white/5">Cancel</a>
            </div>
            @endif
        </form>
    </div>
</x-layouts.dashboard>
