<!DOCTYPE html>
<html lang="id" class="dark:bg-slate-950 scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechWise - @yield('title', 'Toko Komputer & Laptop')</title>
    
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
<body class="bg-white dark:bg-slate-950 font-sans antialiased text-slate-900 dark:text-slate-100 transition-colors duration-300">
    
    @include('components.navbar')

    <main class="min-h-screen pt-20 pb-24 md:pb-8">
        @yield('content')
    </main>

    @include('components.footer')
    @include('components.mobile-bottom-nav')

    <button class="fixed bottom-24 right-5 p-4 bg-blue-600 text-white rounded-full shadow-2xl shadow-blue-600/30 hover:bg-blue-700 hover:scale-110 hover:-translate-y-1 transition-all duration-300 z-40 group {{ request()->routeIs('cart.*') ? 'hidden md:flex' : 'flex' }} items-center justify-center md:bottom-6 md:right-6 md:z-50">
        {{-- Ikon Bubble Chat yang Beneran --}}
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
        
        {{-- Animasi Ping Notif --}}
        <span class="absolute top-0 right-0 flex h-3 w-3">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500 border-2 border-slate-900"></span>
        </span>
    </button>
</body>
</html>
