<!DOCTYPE html>
<html lang="id" class="dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechWise - Autentikasi</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="font-sans antialiased bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-300">
    <div class="flex min-h-screen">
        
        {{-- Sisi Kiri: Split-Screen dengan Gambar --}}
        <div class="hidden lg:flex lg:w-1/2 relative bg-slate-900 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1547082299-de196ea013d6?q=80&w=1470" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/50 to-transparent"></div>
            
            {{-- Konten dipindah ke tengah (justify-center) agar lebih rapi --}}
            <div class="relative z-10 flex flex-col justify-center p-16 h-full">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-3xl text-white mb-6 hover:scale-105 transition-transform w-fit">
                    <x-brand-logo class="text-white dark:text-white" icon-class="w-10 h-10" text-class="text-3xl" />
                </a>
                
                {{-- Tagline yang lebih natural dan nyambung --}}
                <h2 class="text-4xl font-black text-white leading-tight uppercase tracking-tighter">Pusat Hardware & <br><span class="text-blue-500">Laptop Terbaik.</span></h2>
                <p class="text-slate-300 mt-5 text-sm max-w-sm font-medium leading-relaxed">
                    Temukan komponen PC original, laptop bergaransi resmi, dan solusi cerdas untuk kebutuhan teknologi Anda.
                </p>
                {{-- Stat 10k pengguna dihapus sesuai instruksi --}}
            </div>
        </div>

        {{-- Sisi Kanan: Area Form --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-16 relative">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('home') }}" class="absolute top-8 right-8 p-2 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition bg-slate-50 dark:bg-slate-900/50 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>

            <div class="w-full max-w-md">
                {{-- Logo Mobile --}}
                <div class="lg:hidden mb-10 flex justify-center border-b border-slate-100 dark:border-slate-800 pb-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-2xl dark:text-white">
                        <x-brand-logo icon-class="w-8 h-8" text-class="text-2xl" />
                    </a>
                </div>
                
                {{-- Slot Konten (Form Login/Register) --}}
                {{ $slot }}
                
                <div class="mt-12 text-center">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">© {{ date('Y') }} TechWise.</p>
                </div>
            </div>
        </div>
        
    </div>
</body>
</html>
