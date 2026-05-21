@extends('layouts.app')
@php $pageTitle = 'Studio: ' . $studio->name; @endphp
@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-8">
    <h1 class="text-3xl font-extrabold neon-text">Studio: {{ $studio->name }}</h1>
    <p class="text-slate-400 mt-2">{{ $animes->total() }} anime</p>
    <div class="mt-6">
        <x-anime-grid :animes="$animes" />
        <div class="mt-6">{{ $animes->links() }}</div>
    </div>
</section>
@endsection
