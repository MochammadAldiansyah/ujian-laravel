<x-layouts.dashboard>
    <x-slot:title>Tambah Pengguna</x-slot:title>
    <x-slot:header>Tambah Pengguna Baru</x-slot:header>
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">@csrf
            <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm space-y-5">
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="Masukkan nama"><x-input-error :messages="$errors->get('name')" class="mt-2" /></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="user@email.com"><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Telepon</label><input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="08xxxxxxxxxx"><x-input-error :messages="$errors->get('phone')" class="mt-2" /></div>
                <div><label class="block text-sm font-medium text-slate-600 mb-2">Role</label><select name="role" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:outline-none">@foreach(\App\Enums\UserRole::cases() as $role)<option value="{{ $role->value }}" {{ old('role') === $role->value ? 'selected' : '' }}>{{ $role->label() }}</option>@endforeach</select></div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-slate-600 mb-2">Password</label><input type="password" name="password" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="••••••••"><x-input-error :messages="$errors->get('password')" class="mt-2" /></div>
                    <div><label class="block text-sm font-medium text-slate-600 mb-2">Konfirmasi</label><input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none" placeholder="••••••••"></div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-3 bg-[#001B3D] text-white font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/10 transition-all">Buat Pengguna</button>
                <a href="{{ route('admin.users.index') }}" class="px-6 py-3 border border-slate-200 text-slate-500 rounded-xl hover:bg-slate-50 transition-colors text-sm">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
