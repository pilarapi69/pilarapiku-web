@extends('layouts.app')
@php
    $pageTitle = 'Jelajah Anime' . (request('q') ? ' - ' . request('q') : '');
@endphp

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-8">
    <h1 class="text-3xl font-extrabold neon-text">Jelajah Anime &amp; Donghua</h1>
    <p class="text-slate-400">Filter berdasarkan genre, status, tahun, studio dan lainnya.</p>

    <form method="GET" class="mt-6 grid grid-cols-2 md:grid-cols-6 gap-2 text-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Judul..." class="col-span-2 md:col-span-2 px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
        <select name="genre" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Semua Genre</option>
            @foreach($genres as $g)
                <option value="{{ $g->slug }}" @selected(request('genre')==$g->slug)>{{ $g->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Semua Status</option>
            @foreach(['ongoing','completed','upcoming'] as $st)
                <option value="{{ $st }}" @selected(request('status')==$st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <select name="type" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Semua Tipe</option>
            @foreach(['TV','Movie','OVA','ONA','Special','Donghua'] as $t)
                <option value="{{ $t }}" @selected(request('type')==$t)>{{ $t }}</option>
            @endforeach
        </select>
        <select name="source" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Anime & Donghua</option>
            <option value="anime" @selected(request('source')=='anime')>Anime</option>
            <option value="donghua" @selected(request('source')=='donghua')>Donghua</option>
        </select>
        <select name="year" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Semua Tahun</option>
            @foreach($years as $y)
                <option value="{{ $y }}" @selected(request('year')==$y)>{{ $y }}</option>
            @endforeach
        </select>
        <select name="studio" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="">Semua Studio</option>
            @foreach($studios as $s)
                <option value="{{ $s->slug }}" @selected(request('studio')==$s->slug)>{{ $s->name }}</option>
            @endforeach
        </select>
        <select name="sort" class="px-3 py-2 rounded-lg bg-surface-100 border border-white/5">
            <option value="latest" @selected(request('sort')=='latest' || !request('sort'))>Terbaru</option>
            <option value="popular" @selected(request('sort')=='popular')>Populer</option>
            <option value="rating" @selected(request('sort')=='rating')>Rating Tinggi</option>
            <option value="az" @selected(request('sort')=='az')>A-Z</option>
            <option value="za" @selected(request('sort')=='za')>Z-A</option>
        </select>
        <button class="col-span-2 md:col-span-1 px-4 py-2 btn-primary rounded-lg text-white font-semibold shadow-neon">Cari</button>
    </form>

    <div class="mt-8">
        <x-anime-grid :animes="$animes" />
    </div>
    <div class="mt-6">
        {{ $animes->links() }}
    </div>
</section>
@endsection
