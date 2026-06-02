<section>
    <header class="mb-6">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-tight">Keamanan Akun</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Pastikan akun kamu aman dengan password yang panjang dan acak.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">Password Saat Ini</label>
            <input type="password" name="current_password" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 text-sm dark:text-white outline-none" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">Password Baru</label>
            <input type="password" name="password" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 text-sm dark:text-white outline-none" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 text-sm dark:text-white outline-none" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button class="px-6 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl hover:bg-blue-700 transition">Update Password</button>
            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-xs text-green-600 font-bold uppercase tracking-widest">Berhasil diubah.</p>
            @endif
        </div>
    </form>
</section>