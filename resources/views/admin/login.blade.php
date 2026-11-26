@extends('layouts.app')

@section('title', 'Admin Portal - FoodShare')

@section('content')
<div class="max-w-md mx-auto px-4 pt-16">
    <div class="bg-[#111827] text-white rounded-3xl p-8 sm:p-10 shadow-2xl border border-slate-800 text-center relative overflow-hidden">
        <div class="absolute -top-10 -right-10 w-44 h-44 bg-brandPrimary/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="w-16 h-16 rounded-full bg-brandPrimary/20 text-brandPrimary flex items-center justify-center text-2xl mx-auto mb-5 border border-brandPrimary/30">
            <i class="fa-solid fa-lock"></i>
        </div>
        <h1 class="text-3xl font-black font-heading mb-1">Admin Portal</h1>
        <p class="text-xs text-slate-400 mb-7">Akses khusus pengawas sistem FoodShare.</p>

        @if($retryAfter > 0)
            <div class="mb-5 p-3.5 rounded-2xl text-xs font-bold text-rose-300 bg-rose-950/60 border border-rose-800">
                Terlalu banyak percobaan gagal. Silakan tunggu {{ $retryAfter }} detik.
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4 text-left">
            @csrf
            <input type="text" name="username" required placeholder="Username Admin" class="w-full bg-white/5 border border-white/15 text-white rounded-full px-5 py-3.5 text-sm focus:border-brandPrimary outline-none">
            <input type="password" name="password" required placeholder="Password" class="w-full bg-white/5 border border-white/15 text-white rounded-full px-5 py-3.5 text-sm focus:border-brandPrimary outline-none">
            <button type="submit" class="btn-sarab w-full py-3.5 text-sm">
                <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> Masuk Panel Admin
            </button>
        </form>


        <a href="{{ route('home') }}" class="inline-block mt-6 text-xs text-slate-400 hover:text-white transition">Kembali ke Katalog Publik</a>
    </div>
</div>
@endsection
