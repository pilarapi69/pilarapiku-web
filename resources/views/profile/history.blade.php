@extends('layouts.app')
@php $pageTitle = 'Riwayat Tontonan'; @endphp
@section('content')
<section class="mx-auto max-w-7xl px-4 mt-8">
    <h1 class="text-2xl font-bold">Riwayat Tontonan</h1>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-3 mt-6">
        @forelse($history as $h)
            @if($h->anime && $h->episode)
                <a href="{{ route('episode.show', ['anime' => $h->anime->slug, 'episode' => $h->episode->slug]) }}" class="flex gap-3 p-3 bg-surface-100 rounded-xl hover:bg-surface-200">
                    <img src="{{ $h->anime->posterUrl() }}" class="w-16 h-24 rounded object-cover">
                    <div class="text-sm flex-1">
                        <div class="font-semibold line-clamp-1">{{ $h->anime->title }}</div>
                        <div class="text-xs text-slate-400">Episode {{ $h->episode->displayNumber() }}</div>
                        <div class="mt-2 h-1.5 bg-surface-200 rounded-full overflow-hidden">
                            <div class="h-full bg-brand-500" style="width: {{ $h->duration > 0 ? min(100, ($h->current_time / $h->duration) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </a>
            @endif
        @empty
            <p class="text-slate-400 col-span-full">Belum ada riwayat.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $history->links() }}</div>
</section>
@endsection
