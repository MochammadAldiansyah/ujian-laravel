<x-guest-layout>
    <h2 class="text-xl font-bold text-[#001B3D] mb-1">Buat Akun Baru</h2>
    <p class="text-sm text-slate-400 mb-6">Bergabunglah dengan MedCare untuk kesehatan yang lebih baik</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-slate-600 mb-2">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="Nama lengkap Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-slate-600 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="anda@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-slate-600 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-600 mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <button type="submit" class="w-full py-3 bg-[#001B3D] text-white font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/15 transition-all hover:scale-[1.02]">Daftar Sekarang</button>
        <p class="text-center text-sm text-slate-400">Sudah punya akun? <a href="{{ route('login') }}" class="text-sky-500 hover:text-sky-600 font-medium">Masuk</a></p>
    </form>
</x-guest-layout>
