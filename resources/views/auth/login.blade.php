<x-guest-layout>
    <h2 class="text-xl font-bold text-[#001B3D] mb-1">Selamat Datang Kembali</h2>
    <p class="text-sm text-slate-400 mb-6">Masuk ke akun MedCare Anda</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-slate-600 mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="anda@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-slate-600 mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-[#001B3D] placeholder-slate-400 focus:border-sky-500 focus:ring-1 focus:ring-sky-500 focus:bg-white focus:outline-none transition-colors" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-50 border-slate-300 text-sky-500 focus:ring-sky-500">
                <span class="text-sm text-slate-500">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-sky-500 hover:text-sky-600">Lupa password?</a>
            @endif
        </div>
        <button type="submit" class="w-full py-3 bg-[#001B3D] text-white font-semibold rounded-xl hover:bg-[#002851] shadow-lg shadow-[#001B3D]/15 transition-all hover:scale-[1.02]">Masuk</button>
        <p class="text-center text-sm text-slate-400">Belum punya akun? <a href="{{ route('register') }}" class="text-sky-500 hover:text-sky-600 font-medium">Daftar sekarang</a></p>
    </form>
</x-guest-layout>
