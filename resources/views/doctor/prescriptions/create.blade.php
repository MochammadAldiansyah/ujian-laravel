<x-layouts.dashboard>
    <x-slot:title>Write Prescription</x-slot:title>
    <x-slot:header>E-Prescription for {{ $consultation->patient->name }}</x-slot:header>

    <div class="max-w-3xl" x-data="{ items: [{ medicine_id: '', dosage: '', frequency: '', duration: '', instructions: '' }] }">
        <form method="POST" action="{{ route('doctor.prescriptions.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">

            <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Diagnosis</label>
                    <textarea name="diagnosis" rows="2" class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none resize-none" placeholder="Enter diagnosis...">{{ old('diagnosis') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Notes</label>
                    <textarea name="notes" rows="2" class="w-full px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none resize-none" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-white">Prescribed Medicines</h3>
                    <button type="button" @click="items.push({ medicine_id: '', dosage: '', frequency: '', duration: '', instructions: '' })" class="text-xs text-blue-400 hover:text-blue-300">+ Add Medicine</button>
                </div>

                <template x-for="(item, index) in items" :key="index">
                    <div class="p-4 bg-slate-800/50 rounded-xl mb-3 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-400" x-text="'Medicine #' + (index + 1)"></span>
                            <button type="button" @click="items.length > 1 && items.splice(index, 1)" x-show="items.length > 1" class="text-xs text-red-400 hover:text-red-300">Remove</button>
                        </div>
                        <select :name="'items['+index+'][medicine_id]'" required class="w-full px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                            <option value="">Select Medicine</option>
                            @foreach($medicines as $med)
                            <option value="{{ $med->id }}">{{ $med->name }} (Stock: {{ $med->stock }})</option>
                            @endforeach
                        </select>
                        <div class="grid grid-cols-3 gap-3">
                            <input :name="'items['+index+'][dosage]'" placeholder="e.g. 500mg" required class="px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                            <input :name="'items['+index+'][frequency]'" placeholder="e.g. 3x daily" required class="px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                            <input :name="'items['+index+'][duration]'" placeholder="e.g. 7 days" required class="px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                        </div>
                        <input :name="'items['+index+'][instructions]'" placeholder="Instructions (e.g. After meals)" class="w-full px-3 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none">
                    </div>
                </template>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold rounded-xl">Create Prescription</button>
                <a href="{{ route('doctor.consultations.show', $consultation) }}" class="px-6 py-2.5 border border-slate-600 text-slate-300 text-sm rounded-xl hover:bg-white/5">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
