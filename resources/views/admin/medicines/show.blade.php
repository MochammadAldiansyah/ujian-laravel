<x-layouts.dashboard>
    <x-slot:title>{{ $medicine->name }}</x-slot:title>
    <x-slot:header>Medicine Detail</x-slot:header>

    <div class="max-w-2xl">
        <div class="rounded-2xl bg-slate-900/50 border border-white/5 p-6 space-y-4">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-xl font-bold text-white">{{ $medicine->name }}</h2>
                    <span class="px-2.5 py-1 text-xs bg-slate-700/50 text-slate-300 rounded-full">{{ $medicine->category->name }}</span>
                </div>
                <span class="px-3 py-1 text-xs rounded-full font-medium {{ $medicine->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400' }}">{{ $medicine->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
            <p class="text-sm text-slate-400 leading-relaxed">{{ $medicine->description ?? 'No description.' }}</p>
            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-white/5">
                <div><span class="text-xs text-slate-500">Price</span><div class="text-lg font-bold text-emerald-400">Rp {{ number_format($medicine->price, 0, ',', '.') }}</div></div>
                <div><span class="text-xs text-slate-500">Stock</span><div class="text-lg font-bold text-white">{{ $medicine->stock }} units</div></div>
            </div>
        </div>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('admin.medicines.edit', $medicine) }}" class="px-5 py-2.5 bg-gradient-to-r from-blue-500 to-cyan-500 text-white text-sm font-semibold rounded-xl">Edit</a>
            <a href="{{ route('admin.medicines.index') }}" class="px-5 py-2.5 border border-slate-600 text-slate-300 text-sm rounded-xl hover:bg-white/5">Back</a>
        </div>
    </div>
</x-layouts.dashboard>
