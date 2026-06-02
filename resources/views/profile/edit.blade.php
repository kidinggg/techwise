@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 mb-20">
    
    {{-- Header Profil --}}
    <div class="mb-10">
        <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white tracking-tighter">Pengaturan <span class="text-blue-600">Profil</span></h2>
        <p class="text-slate-500 mt-2 text-sm font-medium">Kelola informasi data diri, alamat email, dan keamanan akun kamu.</p>
    </div>

    <div class="space-y-8">
        {{-- Card 1: Informasi Akun --}}
        <div class="p-6 sm:p-10 bg-white dark:bg-slate-900 shadow-sm shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 rounded-[2rem] transition-colors">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Card 2: Update Password --}}
        <div class="p-6 sm:p-10 bg-white dark:bg-slate-900 shadow-sm shadow-slate-200/50 dark:shadow-none border border-slate-100 dark:border-slate-800 rounded-[2rem] transition-colors">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Card 3: Hapus Akun (Danger Zone) --}}
        <div class="p-6 sm:p-10 bg-red-50/50 dark:bg-red-900/10 shadow-sm border border-red-100 dark:border-red-900/30 rounded-[2rem] transition-colors">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>

</div>
@endsection