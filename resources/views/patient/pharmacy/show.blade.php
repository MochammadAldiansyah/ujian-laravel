<x-layouts.dashboard>
    <x-slot:title>{{ $medicine->name }}</x-slot:title>
    <x-slot:header>Medicine Detail</x-slot:header>

    <div class="max-w-3xl">
        <div class="grid sm:grid-cols-2 gap-6">
            <div class="h-64 bg-gradient-to-br from-blue-500/10 to-cyan-500/10 rounded-2xl flex items-center justify-center border border-white/5">
                @if($medicine->image)
                <img src="{{ Storage::url($medicine->image) }}" alt="{{ $medicine->name }}" class="w-full h-full object-cover rounded-2xl">
                @else
                <svg class="w-20 h-20 text-blue-400/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                @endif
            </div>
            <div class="space-y-4">
                <span class="px-2.5 py-1 text-xs bg-slate-700/50 text-slate-300 rounded-full">{{ $medicine->category->name }}</span>
                <h2 class="text-2xl font-bold text-white">{{ $medicine->name }}</h2>
                <p class="text-sm text-slate-400 leading-relaxed">{{ $medicine->description }}</p>
                <div class="text-2xl font-bold text-emerald-400">Rp {{ number_format($medicine->price, 0, ',', '.') }}</div>
                <div class="text-sm {{ $medicine->stock > 0 ? 'text-emerald-400' : 'text-red-400' }}">{{ $medicine->stock > 0 ? $medicine->stock . ' in stock' : 'Out of stock' }}</div>

                @if($medicine->stock > 0)
                <form method="POST" action="{{ route('patient.orders.store') }}" class="pt-4 border-t border-white/5 space-y-3">
                    @csrf
                    <input type="hidden" name="items[0][medicine_id]" value="{{ $medicine->id }}">
                    <div class="flex items-center gap-3">
                        <label class="text-sm text-slate-300">Qty:</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" max="{{ $medicine->stock }}" class="w-20 px-3 py-2 bg-slate-800 border border-white/10 rounded-xl text-sm text-white text-center focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="text-sm text-slate-300">Shipping Address:</label>
                        <textarea name="shipping_address" rows="2" required placeholder="Enter your delivery address..." class="w-full mt-1 px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:border-blue-500 focus:outline-none resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white font-semibold rounded-xl hover:shadow-lg hover:shadow-blue-500/25 transition-all">Buy Now</button>
                </form>
                @endif
            </div>
        </div>

        @if($relatedMedicines->isNotEmpty())
        <div class="mt-12">
            <h3 class="text-sm font-semibold text-white mb-4">Related Medicines</h3>
            <div class="grid sm:grid-cols-4 gap-4">
                @foreach($relatedMedicines as $rel)
                <a href="{{ route('patient.pharmacy.show', $rel) }}" class="p-4 rounded-2xl bg-slate-900/50 border border-white/5 hover:border-blue-500/20 transition-all">
                    <div class="font-medium text-white text-sm">{{ $rel->name }}</div>
                    <div class="text-xs text-emerald-400 mt-1">Rp {{ number_format($rel->price, 0, ',', '.') }}</div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-layouts.dashboard>
