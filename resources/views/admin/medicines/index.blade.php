<x-layouts.dashboard>
    <x-slot:title>Inventaris Obat</x-slot:title>
    <x-slot:header>Inventaris Obat</x-slot:header>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-1 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat..." class="flex-1 max-w-xs px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
            <select name="category" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach
            </select>
        </form>
        <a href="{{ route('admin.medicines.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#001B3D] text-white text-sm font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>Tambah Obat
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Obat</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($medicines as $med)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-3.5"><div class="flex items-center gap-3"><div class="w-10 h-10 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg></div><div><div class="font-medium text-[#001B3D]">{{ $med->name }}</div><div class="text-xs text-slate-400">{{ Str::limit($med->description, 40) }}</div></div></div></td>
                        <td class="px-6 py-3.5 text-slate-500">{{ $med->category->name ?? '—' }}</td>
                        <td class="px-6 py-3.5 font-medium text-[#001B3D]">Rp {{ number_format($med->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5">
                            @if($med->stock <= 0)<span class="px-2.5 py-1 text-xs rounded-full font-medium bg-red-50 text-red-600 border border-red-100">Habis</span>
                            @elseif($med->stock <= 10)<span class="px-2.5 py-1 text-xs rounded-full font-medium bg-amber-50 text-amber-600 border border-amber-100">Rendah: {{ $med->stock }}</span>
                            @else<span class="px-2.5 py-1 text-xs rounded-full font-medium bg-emerald-50 text-emerald-600 border border-emerald-100">{{ $med->stock }} unit</span>@endif
                        </td>
                        <td class="px-6 py-3.5">
                            @if($med->is_active)<span class="flex items-center gap-1.5 text-xs text-emerald-600"><div class="w-1.5 h-1.5 rounded-full bg-emerald-500"></div>Aktif</span>
                            @else<span class="flex items-center gap-1.5 text-xs text-slate-400"><div class="w-1.5 h-1.5 rounded-full bg-slate-300"></div>Nonaktif</span>@endif
                        </td>
                        <td class="px-6 py-3.5 text-right"><div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.medicines.show', $med) }}" class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-[#001B3D]"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="{{ route('admin.medicines.edit', $med) }}" class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-sky-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form method="POST" action="{{ route('admin.medicines.destroy', $med) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                        </div></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-slate-400">Tidak ada obat ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($medicines->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $medicines->links() }}</div>@endif
    </div>
</x-layouts.dashboard>
