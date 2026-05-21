@extends('layouts.app')
@php $pageTitle = 'Paket Premium'; @endphp
@section('content')
<section class="mx-auto max-w-5xl px-4 mt-12">
    <h1 class="text-3xl md:text-5xl font-extrabold text-center neon-text bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">Upgrade ke Premium</h1>
    <p class="text-center mt-3 text-slate-400">Nonton tanpa iklan, akses episode premium, kualitas video penuh.</p>

    <div class="grid md:grid-cols-3 gap-5 mt-10">
        @forelse($plans as $plan)
            <div class="bg-surface-100 border border-white/5 hover:border-brand-500/60 rounded-2xl p-6 shadow-neon">
                <h2 class="text-xl font-bold">{{ $plan->name }}</h2>
                <div class="mt-2 text-3xl font-extrabold bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">
                    {{ $plan->currency }} {{ number_format($plan->price, 0, ',', '.') }}
                </div>
                <p class="text-xs text-slate-400">/{{ $plan->duration_days }} hari</p>
                @if($plan->features)
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach((array) $plan->features as $f)
                            <li class="flex items-start gap-2"><span class="text-emerald-400">✓</span> {{ $f }}</li>
                        @endforeach
                    </ul>
                @endif
                <a href="{{ route('premium.checkout', $plan) }}" class="mt-6 block text-center btn-primary py-3 rounded-full font-semibold text-white">Pilih Paket</a>
            </div>
        @empty
            <p class="col-span-full text-center text-slate-400">Belum ada paket. Admin bisa menambah dari panel.</p>
        @endforelse
    </div>

    <div class="mt-12 bg-surface-100 border border-white/5 rounded-2xl p-6">
        <h3 class="font-bold mb-2">Metode Pembayaran Tersedia</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($gateways as $name => $configured)
                <span class="px-4 py-2 rounded-full text-sm {{ $configured ? 'bg-emerald-700/40 text-emerald-200' : 'bg-surface-200 text-slate-500' }}">{{ strtoupper($name) }} {{ $configured ? '' : ' (belum aktif)' }}</span>
            @endforeach
        </div>
        <p class="text-xs text-slate-400 mt-2">Aktifkan gateway di file <code>.env</code> dengan API key gateway kamu.</p>
    </div>
</section>
@endsection
