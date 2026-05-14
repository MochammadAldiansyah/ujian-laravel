<x-layouts.dashboard>
    <x-slot:title>Tambah Kategori</x-slot:title>
    <x-slot:header>Tambah Kategori</x-slot:header>
    <div class="max-w-lg">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">@csrf
            <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm space-y-5">
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Nama Kategori</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="contoh: Pereda Nyeri"><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none resize-none" placeholder="Deskripsi singkat...">{{ old('description') }}</textarea><x-input-error :messages="$errors->get('description')" class="mt-2" /></div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-3 bg-[#001B3D] text-white font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10">Buat Kategori</button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 border border-slate-200 text-slate-500 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
