<footer class="bg-white dark:bg-slate-950 border-t border-slate-100 dark:border-slate-900 pt-16 pb-28 md:pb-8 transition-colors mt-20 relative z-40">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            {{-- Brand --}}
            <div class="col-span-1 md:col-span-1">
                <a href="#" class="flex items-center gap-2 font-bold text-2xl dark:text-white mb-4">
                    <x-brand-logo icon-class="w-8 h-8" text-class="text-2xl" />
                </a>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                    Penyedia komponen hardware, laptop gaming, dan aksesoris setup terbaik dengan jaminan originalitas.
                </p>
            </div>

            {{-- Navigasi --}}
            <div>
                <h4 class="font-bold text-slate-800 dark:text-slate-200 uppercase tracking-widest text-xs mb-4">Navigasi</h4>
                <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Kontak</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">FAQ</a></li>
                </ul>
            </div>

            {{-- Layanan --}}
            <div>
                <h4 class="font-bold text-slate-800 dark:text-slate-200 uppercase tracking-widest text-xs mb-4">Layanan</h4>
                <ul class="space-y-3 text-sm text-slate-500 dark:text-slate-400">
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Garansi</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Pengiriman</a></li>
                    <li><a href="#" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Kebijakan Privasi</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div>
                <h4 class="font-bold text-slate-800 dark:text-slate-200 uppercase tracking-widest text-xs mb-4">Newsletter</h4>
                <div class="flex gap-2">
                    <input type="email" placeholder="Email Anda" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500 dark:text-white dark:placeholder-slate-500">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-700 transition">Gabung</button>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800 pt-8 text-center text-xs text-slate-500 dark:text-slate-500 font-medium">
            &copy; {{ date('Y') }} TechWise. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>
