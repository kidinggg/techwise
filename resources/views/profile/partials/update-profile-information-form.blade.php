<section>
    <header class="mb-6">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-tight">Informasi Akun</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Update nama dan alamat email kamu di sini.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama</label>
            <input type="text" name="name" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 text-sm dark:text-white focus:ring-2 focus:ring-blue-600/20 outline-none" value="{{ old('name', $user->name) }}" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label class="block text-[11px] font-black text-slate-400 uppercase tracking-widest mb-1">Email</label>
            <input type="email" name="email" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-4 py-3 text-sm dark:text-white focus:ring-2 focus:ring-blue-600/20 outline-none" value="{{ old('email', $user->email) }}" required />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button class="px-6 py-2.5 bg-blue-600 text-white font-bold text-xs rounded-xl hover:bg-blue-700 transition">Simpan Perubahan</button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-xs text-green-600 font-bold uppercase tracking-widest">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>