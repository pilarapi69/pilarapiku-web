@extends('layouts.app')
@section('content')
<section class="mx-auto max-w-3xl px-4 mt-12 text-center">
    <div class="bg-surface-100 border border-white/5 rounded-2xl p-10">
        <div class="text-5xl mb-4">🔒</div>
        <h1 class="text-2xl font-bold">Episode Premium</h1>
        <p class="mt-2 text-slate-400">Episode ini hanya tersedia untuk member Premium. Aktifkan VIP untuk menonton tanpa iklan.</p>
        <a href="{{ route('premium.plans') }}" class="mt-6 inline-block px-6 py-3 btn-primary rounded-full font-semibold shadow-neon">Lihat Paket Premium</a>
    </div>
</section>
@endsection
