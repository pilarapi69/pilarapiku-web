@extends('layouts.app')
@php $pageTitle = 'Bookmark Saya'; @endphp
@section('content')
<section class="mx-auto max-w-7xl px-4 mt-8">
    <h1 class="text-2xl font-bold">Bookmark Saya</h1>
    <div class="mt-6">
        <x-anime-grid :animes="$bookmarks" />
        <div class="mt-6">{{ $bookmarks->links() }}</div>
    </div>
</section>
@endsection
