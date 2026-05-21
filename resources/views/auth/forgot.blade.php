@extends('layouts.app')
@section('content')
<section class="min-h-[70vh] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md bg-surface-100 border border-white/5 rounded-2xl p-8">
        <h1 class="text-2xl font-bold">Lupa Password</h1>
        <p class="text-sm text-slate-400 mt-1">Masukan email akunmu, link reset akan dikirimkan.</p>
        @if(session('status'))<p class="mt-4 bg-emerald-900/40 border border-emerald-700/30 text-emerald-200 rounded-lg p-3 text-sm">{{ session('status') }}</p>@endif
        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">@csrf
            <input type="email" name="email" required placeholder="Email" class="w-full bg-surface-200 border border-white/5 rounded-lg px-3 py-2">
            <button class="w-full btn-primary text-white font-semibold py-3 rounded-lg shadow-neon">Kirim Link Reset</button>
        </form>
    </div>
</section>
@endsection
