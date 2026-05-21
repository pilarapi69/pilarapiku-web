@extends('layouts.app')
@php $pageTitle = 'Login'; @endphp
@section('content')
<section class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-surface-100 border border-white/5 rounded-2xl p-8 shadow-neon">
        <h1 class="text-2xl font-bold neon-text">Selamat Datang Kembali</h1>
        <p class="text-slate-400 text-sm mt-1">Login untuk lanjut nonton anime favorit.</p>

        @if($errors->any())
            <div class="mt-4 bg-red-900/40 border border-red-700/40 text-red-200 text-sm rounded-lg p-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs uppercase text-slate-400">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Password</label>
                <input type="password" name="password" required class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="remember" class="accent-brand-500"> <span class="text-slate-400">Ingat saya</span></label>
                <a href="{{ route('password.request') }}" class="text-brand-300 hover:underline">Lupa password?</a>
            </div>
            <button class="w-full btn-primary text-white font-semibold py-3 rounded-lg shadow-neon">Login</button>
        </form>
        <p class="mt-4 text-sm text-slate-400 text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-brand-300 hover:underline">Daftar</a></p>
    </div>
</section>
@endsection
