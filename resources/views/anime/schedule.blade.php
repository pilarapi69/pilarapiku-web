@extends('layouts.app')
@php $pageTitle = 'Jadwal Rilis Anime'; @endphp
@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-8">
    <h1 class="text-3xl font-extrabold neon-text">Jadwal Rilis Mingguan</h1>
    <div class="mt-6 grid md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($schedule as $day => $items)
            <div class="bg-surface-100 border border-white/5 rounded-xl p-4">
                <h3 class="font-semibold mb-3 text-brand-300">{{ $day }}</h3>
                <div class="space-y-2">
                    @forelse($items as $a)
                        <a href="{{ route('anime.show', $a) }}" class="flex gap-3 items-center p-2 hover:bg-surface-200 rounded-lg">
                            <img src="{{ $a->posterUrl() }}" loading="lazy" class="w-10 h-14 object-cover rounded">
                            <div class="text-sm">
                                <div class="font-semibold line-clamp-1">{{ $a->title }}</div>
                                <div class="text-xs text-slate-400">{{ $a->type }} · ⭐ {{ number_format($a->rating, 1) }}</div>
                            </div>
                        </a>
                    @empty
                        <p class="text-slate-500 text-sm">Tidak ada jadwal.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
