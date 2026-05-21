@extends('layouts.app')
@php $pageTitle = 'Daftar'; @endphp
@section('content')
<section class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-surface-100 border border-white/5 rounded-2xl p-8 shadow-neon">
        <h1 class="text-2xl font-bold neon-text">Buat Akun Gratis</h1>
        <p class="text-slate-400 text-sm mt-1">Simpan watchlist, history, dan dapat notifikasi episode baru.</p>

        @if($errors->any())
            <div class="mt-4 bg-red-900/40 border border-red-700/40 text-red-200 text-sm rounded-lg p-3">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs uppercase text-slate-400">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Username (opsional)</label>
                <input type="text" name="username" value="{{ old('username') }}" class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Password</label>
                <input type="password" name="password" required minlength="6" class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Ulangi Password</label>
                <input type="password" name="password_confirmation" required class="w-full mt-1 bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            </div>
            <button class="w-full btn-primary text-white font-semibold py-3 rounded-lg shadow-neon">Daftar</button>
        </form>
        <p class="mt-4 text-sm text-slate-400 text-center">Sudah punya akun? <a href="{{ route('login') }}" class="text-brand-300 hover:underline">Login</a></p>
    </div>
</section>
@endsection
