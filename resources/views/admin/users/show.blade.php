<x-layouts.dashboard>
    <x-slot:title>{{ $user->name }}</x-slot:title>
    <x-slot:header>Detail Pengguna</x-slot:header>
    <div class="max-w-2xl">
        <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-[#001B3D] rounded-2xl flex items-center justify-center text-xl font-bold text-white shadow-lg shadow-[#001B3D]/10">{{ substr($user->name, 0, 2) }}</div>
                <div><h2 class="text-xl font-bold text-[#001B3D]">{{ $user->name }}</h2><p class="text-sm text-slate-400">{{ $user->email }}</p><span class="inline-block mt-1 px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $user->role->color() }}-50 text-{{ $user->role->color() }}-600 border border-{{ $user->role->color() }}-100">{{ $user->role->label() }}</span></div>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-sm">
                <div><span class="text-xs text-slate-400">Telepon</span><div class="text-[#001B3D] mt-0.5">{{ $user->phone ?? '—' }}</div></div>
                <div><span class="text-xs text-slate-400">Bergabung</span><div class="text-[#001B3D] mt-0.5">{{ $user->created_at->format('d M Y') }}</div></div>
            </div>
        </div>
        <div class="mt-4 flex gap-3">
            <a href="{{ route('admin.users.edit', $user) }}" class="px-5 py-2.5 bg-[#001B3D] text-white text-sm font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 border border-slate-200 text-slate-500 text-sm rounded-xl hover:bg-slate-50">Kembali</a>
        </div>
    </div>
</x-layouts.dashboard>
