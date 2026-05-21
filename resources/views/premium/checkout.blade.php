@extends('layouts.app')
@php $pageTitle = 'Checkout - ' . $plan->name; @endphp
@section('content')
<section class="mx-auto max-w-2xl px-4 mt-12">
    <h1 class="text-3xl font-extrabold">Checkout Premium</h1>
    <div class="mt-6 bg-surface-100 border border-white/5 rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-slate-400">Paket</div>
                <div class="text-xl font-bold">{{ $plan->name }}</div>
                <div class="text-xs text-slate-500">{{ $plan->duration_days }} hari</div>
            </div>
            <div class="text-2xl font-extrabold">{{ $plan->currency }} {{ number_format($plan->price, 0, ',', '.') }}</div>
        </div>

        @if($errors->any())
            <div class="mt-3 bg-red-900/40 text-red-200 p-3 rounded text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('premium.pay', $plan) }}" class="mt-6 space-y-3">@csrf
            <label class="text-xs uppercase text-slate-400">Kupon (opsional)</label>
            <input name="coupon" placeholder="Masukan kode kupon" class="w-full bg-surface-200 border border-white/5 rounded-lg px-3 py-2 uppercase">

            <label class="text-xs uppercase text-slate-400 block mt-4">Pilih Metode Pembayaran</label>
            <div class="grid grid-cols-2 gap-3">
                @foreach($gateways as $name => $configured)
                    <label class="cursor-pointer bg-surface-200 border border-white/5 rounded-lg p-4 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-700/30 {{ !$configured ? 'opacity-40 cursor-not-allowed' : '' }}">
                        <input type="radio" name="gateway" value="{{ $name }}" {{ !$configured ? 'disabled' : '' }} required class="hidden">
                        <div class="font-semibold uppercase">{{ $name }}</div>
                        <div class="text-xs text-slate-400">{{ $configured ? 'Tersedia' : 'Belum aktif' }}</div>
                    </label>
                @endforeach
            </div>
            <button class="mt-6 w-full btn-primary text-white font-semibold py-3 rounded-lg shadow-neon">Lanjut Bayar</button>
        </form>
    </div>
</section>
@endsection
