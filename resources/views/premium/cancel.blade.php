@extends('layouts.app')
@section('content')
<section class="mx-auto max-w-xl px-4 mt-16 text-center">
    <div class="bg-surface-100 border border-white/5 rounded-2xl p-10">
        <div class="text-5xl mb-3">⚠️</div>
        <h1 class="text-2xl font-bold">Pembayaran dibatalkan</h1>
        <p class="mt-2 text-slate-400">Transaksi <span class="font-mono">{{ $tx->code }}</span> dibatalkan.</p>
        <a href="{{ route('premium.plans') }}" class="mt-6 inline-block btn-primary px-6 py-3 rounded-full text-white font-semibold">Coba Lagi</a>
    </div>
</section>
@endsection
