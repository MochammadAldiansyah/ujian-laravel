<x-layouts.dashboard>
    <x-slot:title>Pharmacy</x-slot:title>
    <x-slot:header>Online Pharmacy</x-slot:header>

    <div class="flex flex-col sm:flex-row gap-4 mb-6">
        <form method="GET" class="flex flex-1 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search medicines..." class="flex-1 max-w-sm px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none">
            <select name="category" onchange="this.form.submit()" class="px-4 py-2.5 bg-slate-800 border border-white/10 rounded-xl text-sm text-white focus:outline-none">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ $cat->medicines_count }})</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($medicines as $med)
        <div class="group rounded-2xl bg-slate-900/50 border border-white/5 hover:border-blue-500/20 transition-all duration-300 hover:-translate-y-1 overflow-hidden">
            <div class="h-32 bg-gradient-to-br from-blue-500/10 to-cyan-500/10 flex items-center justify-center">
                @if($med->image)
                <img src="{{ Storage::url($med->image) }}" alt="{{ $med->name }}" class="w-full h-full object-cover">
                @else
                <svg class="w-12 h-12 text-blue-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                @endif
            </div>
            <div class="p-4">
                <span class="text-xs text-slate-400">{{ $med->category->name }}</span>
                <h3 class="font-medium text-white mt-1">{{ $med->name }}</h3>
                <div class="flex items-center justify-between mt-3">
                    <span class="text-sm font-bold text-emerald-400">Rp {{ number_format($med->price, 0, ',', '.') }}</span>
                    <span class="text-xs {{ $med->stock > 0 ? 'text-emerald-400' : 'text-red-400' }}">{{ $med->stock > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                </div>
                <a href="{{ route('patient.pharmacy.show', $med) }}" class="mt-3 block text-center px-4 py-2 bg-blue-500/15 text-blue-400 text-sm font-medium rounded-xl hover:bg-blue-500/25 transition-colors">View Details</a>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-slate-500">No medicines available.</div>
        @endforelse
    </div>
    @if($medicines->hasPages())
    <div class="mt-6">{{ $medicines->withQueryString()->links() }}</div>
    @endif
</x-layouts.dashboard>
