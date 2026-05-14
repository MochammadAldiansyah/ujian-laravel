<x-layouts.dashboard>
    <x-slot:title>Tambah Obat</x-slot:title>
    <x-slot:header>Tambah Obat Baru</x-slot:header>
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.medicines.store') }}" enctype="multipart/form-data" class="space-y-6">@csrf
            <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm space-y-5">
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Nama Obat</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="contoh: Paracetamol 500mg"><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Kategori</label><select name="category_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none"><option value="">Pilih kategori</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none resize-none" placeholder="Deskripsi obat...">{{ old('description') }}</textarea></div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-slate-600 mb-2">Harga (Rp)</label><input type="number" name="price" value="{{ old('price') }}" required step="0.01" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="0"></div>
                    <div><label class="block text-sm font-medium text-slate-600 mb-2">Stok</label><input type="number" name="stock" value="{{ old('stock', 0) }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="0"></div>
                </div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Gambar</label><input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-sky-50 file:text-sky-600 hover:file:bg-sky-100 cursor-pointer"></div>
                <div class="flex items-center gap-3"><input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 rounded bg-slate-50 border-slate-300 text-sky-500 focus:ring-sky-500"><label for="is_active" class="text-sm text-slate-600">Aktif (terlihat oleh pasien)</label></div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-3 bg-[#001B3D] text-white font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10">Tambah Obat</button>
                <a href="{{ route('admin.medicines.index') }}" class="px-6 py-3 border border-slate-200 text-slate-500 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
