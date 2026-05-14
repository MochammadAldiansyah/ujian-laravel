<x-layouts.dashboard>
    <x-slot:title>Kelola Pengguna</x-slot:title>
    <x-slot:header>Kelola Pengguna</x-slot:header>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" class="flex flex-1 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..." class="flex-1 max-w-xs px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
            <select name="role" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">
                <option value="">Semua Role</option>
                @foreach(\App\Enums\UserRole::cases() as $role)<option value="{{ $role->value }}" {{ request('role') === $role->value ? 'selected' : '' }}>{{ $role->label() }}</option>@endforeach
            </select>
        </form>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#001B3D] text-white text-sm font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>Tambah Pengguna
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100">
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Bergabung</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-3.5"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-[#001B3D] rounded-lg flex items-center justify-center text-[10px] font-bold text-white">{{ substr($user->name, 0, 2) }}</div><div><div class="font-medium text-[#001B3D]">{{ $user->name }}</div><div class="text-xs text-slate-400">{{ $user->email }}</div></div></div></td>
                        <td class="px-6 py-3.5"><span class="px-2.5 py-1 text-xs rounded-full font-medium bg-{{ $user->role->color() }}-50 text-{{ $user->role->color() }}-600 border border-{{ $user->role->color() }}-100">{{ $user->role->label() }}</span></td>
                        <td class="px-6 py-3.5 text-slate-400">{{ $user->phone ?? '—' }}</td>
                        <td class="px-6 py-3.5 text-slate-400">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-3.5 text-right"><div class="flex items-center justify-end gap-1">
                            <a href="{{ route('admin.users.show', $user) }}" class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-[#001B3D] transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-sky-500 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="p-2 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-red-500 transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form>
                        </div></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())<div class="px-6 py-4 border-t border-slate-100">{{ $users->links() }}</div>@endif
    </div>
</x-layouts.dashboard>
