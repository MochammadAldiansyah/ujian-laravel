<x-layouts.dashboard>
    <x-slot:title>Kategori</x-slot:title>
    <x-slot:header>Kategori Obat</x-slot:header>
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-400">{{ $categories->total() }} kategori</p>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#001B3D] text-white text-sm font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10 transition-all hover:-translate-y-0.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>Tambah Kategori</a>
    </div>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categories as $cat)
        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-sky-200 hover:shadow-lg hover:shadow-sky-50 transition-all duration-300">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-sky-50 border border-sky-100 rounded-xl flex items-center justify-center"><svg class="w-5 h-5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg></div>
                <span class="px-2.5 py-1 text-xs rounded-full font-medium bg-emerald-50 text-emerald-600 border border-emerald-100">{{ $cat->medicines_count }} obat</span>
            </div>
            <h3 class="font-semibold text-[#001B3D]">{{ $cat->name }}</h3>
            <p class="text-xs text-slate-400 mt-1">{{ $cat->description ?? 'Tanpa deskripsi' }}</p>
            <div class="flex gap-2 mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('admin.categories.edit', $cat) }}" class="px-3 py-1.5 text-xs font-medium text-sky-600 bg-sky-50 rounded-lg hover:bg-sky-100 border border-sky-100 transition-colors">Edit</a>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="px-3 py-1.5 text-xs font-medium text-red-500 bg-red-50 rounded-lg hover:bg-red-100 border border-red-100 transition-colors">Hapus</button></form>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-slate-400">Belum ada kategori.</div>
        @endforelse
    </div>
    @if($categories->hasPages())<div class="mt-6">{{ $categories->links() }}</div>@endif
</x-layouts.dashboard>
