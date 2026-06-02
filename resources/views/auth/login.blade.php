<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-8">
        <h3 class="text-xl font-bold dark:text-white">Masuk ke Akun</h3>
        <p class="text-[13px] text-slate-500 mt-1 font-medium">
            Masukan detail Anda untuk mengelola transaksi dan konsultasi pintar.
        </p>
    </div>

    {{-- Form dengan Alpine.js untuk fitur Lihat Password --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf

        <div>
            <label for="email" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">
                Alamat Email
            </label>

            <input 
                id="email"
                class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="alamat@email.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[10px] text-red-500" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="block text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a class="text-[11px] font-bold text-blue-600 hover:text-blue-700 transition"
                        href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <div class="relative">
                <input 
                    id="password"
                    class="block w-full rounded-xl border border-slate-200 dark:border-slate-800 dark:bg-slate-900/50 dark:text-white focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 text-sm px-4 py-3.5 transition-all outline-none"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukan password"
                />

                {{-- Tombol Lihat Password --}}
                <button 
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition"
                >
                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>

                    <svg x-show="showPassword" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 012.18-3.64m6.363 6.363A3 3 0 1111.01 9.01m5.94 5.94a3 3 0 10-4.243-4.243m4.242 4.242L19.8 19.8M6.2 6.2L3 3m16.8 16.8L21 21"/>
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[10px] text-red-500" />
        </div>

        <div class="block pt-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input 
                    id="remember_me"
                    type="checkbox"
                    class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-600/20 dark:bg-slate-900/50 w-4 h-4 cursor-pointer"
                    name="remember"
                >

                <span class="ms-3 text-xs text-slate-500 dark:text-slate-400 font-semibold">
                    Ingat saya
                </span>
            </label>
        </div>

        <div class="pt-4">
            <button 
                type="submit"
                class="w-full bg-blue-600 text-white font-bold py-3.5 px-4 rounded-xl hover:bg-blue-700 transition-all active:scale-[0.98] shadow-lg shadow-blue-600/20 text-sm"
            >
                Masuk ke Akun
            </button>
        </div>
    </form>

    {{-- Google Button (visual only) --}}
    <div class="mt-5">
        <button 
            type="button"
            disabled
            class="w-full flex items-center justify-center gap-3 py-3 px-4 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-xl text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors opacity-50 cursor-not-allowed"
        >
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#4285F4"
                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                <path fill="#34A853"
                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05"
                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335"
                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>

            Masuk dengan Google (Segera Hadir)
        </button>
    </div>

    <div class="mt-8 text-center text-xs text-slate-500 font-medium">
        Belum memiliki akun TechWise?
        <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline transition">
            Daftar sekarang
        </a>
    </div>
</x-guest-layout>