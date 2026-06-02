<x-guest-layout>
    <div class="mb-8">
        <h3 class="text-xl font-bold dark:text-white">Registrasi Akun Baru</h3>
        <p class="text-[13px] text-slate-500 mt-1 font-medium">Silakan lengkapi data di bawah ini untuk mengakses fitur penuh.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
            <input id="name" class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukan Nama anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px] text-red-500" />
        </div>

        <div>
            <label for="email" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">Alamat Email</label>
            <input id="email" class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="alamat@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px] text-red-500" />
        </div>

        <div>
            <label for="password" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">Password</label>
            <input id="password" class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter kombinasi" />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px] text-red-500" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">Konfirmasi Password</label>
            <input id="password_confirmation" class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Masukan ulang password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-[10px] text-red-500" />
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3.5 px-4 rounded-xl hover:bg-blue-700 transition-all active:scale-[0.98] shadow-lg shadow-blue-600/20 text-sm">
                Daftar Sekarang
            </button>
        </div>
    </form>

    <div class="mt-6 text-center text-xs text-slate-500 font-medium pt-5 border-t border-slate-100 dark:border-slate-800">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline transition">Masuk di sini</a>
    </div>
</x-guest-layout>