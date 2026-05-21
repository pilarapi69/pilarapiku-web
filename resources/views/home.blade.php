@extends('layouts.app')

@php
    $pageTitle = 'Streaming Anime & Donghua Sub Indo';
    $metaDescription = 'Nonton anime dan donghua subtitle Indonesia online gratis HD. Terbaru, ongoing, completed, dan jadwal rilis lengkap.';
@endphp

@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "{{ $siteSettings['site_name'] ?? 'AnimeStream' }}",
  "url": "{{ url('/') }}",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "{{ url('/anime') }}?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
@endpush

@section('content')
{{-- HERO SLIDER --}}
<section x-data="{slide:0, total:{{ max(count($sliders), 1) }}, auto:null}" x-init="auto=setInterval(()=>slide=(slide+1)%total, 6000)" class="relative overflow-hidden">
    <div class="relative h-[42vh] sm:h-[52vh] md:h-[62vh] min-h-[280px]">
        @forelse($sliders as $i => $s)
            <div x-show="slide=={{ $i }}" x-transition.opacity.duration.700ms class="absolute inset-0">
                <img src="{{ $s->imageUrl() }}" class="w-full h-full object-cover" alt="{{ $s->title }}">
                <div class="absolute inset-0 bg-gradient-to-r from-surface-50 via-surface-50/70 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-surface-50 via-transparent to-transparent"></div>
                <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-full flex items-end pb-12">
                    <div class="max-w-xl">
                        <div class="inline-block text-xs uppercase tracking-wider bg-brand-700/60 px-3 py-1 rounded-full">Featured</div>
                        <h2 class="mt-3 text-3xl md:text-5xl font-extrabold leading-tight neon-text">{{ $s->title }}</h2>
                        @if($s->subtitle)<p class="mt-3 text-slate-300 line-clamp-2 max-w-prose">{{ $s->subtitle }}</p>@endif
                        @if($s->anime || $s->link)
                            <a href="{{ $s->anime ? route('anime.show', $s->anime) : $s->link }}" class="inline-flex items-center gap-2 mt-5 px-5 py-3 btn-primary text-white rounded-full font-semibold shadow-neon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg> Tonton Sekarang
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            {{-- Fallback hero --}}
            <div class="absolute inset-0 bg-gradient-to-br from-brand-700/40 to-fuchsia-700/30"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-full flex items-center">
                <div>
                    <h1 class="text-4xl md:text-6xl font-extrabold neon-text bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">Streaming Anime & Donghua</h1>
                    <p class="mt-4 text-lg text-slate-300 max-w-xl">Subtitle Indonesia, HD, Ongoing, dan Lengkap. Gratis untuk semua.</p>
                    <a href="{{ route('anime.index') }}" class="inline-block mt-6 px-6 py-3 btn-primary text-white rounded-full font-semibold shadow-neon">Mulai Nonton</a>
                </div>
            </div>
        @endforelse

        @if(count($sliders) > 1)
            <div class="absolute bottom-6 right-6 z-20 flex gap-2">
                @foreach($sliders as $i => $s)
                    <button @click="slide={{ $i }}" :class="slide=={{ $i }} ? 'bg-brand-400 w-8' : 'bg-white/30 w-3'" class="h-1.5 rounded-full transition-all"></button>
                @endforeach
            </div>
        @endif
    </div>
</section>

<x-section title="Episode Terbaru" :href="route('anime.index', ['sort' => 'latest'])">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @forelse($latestEpisodes as $ep)
            <a href="{{ route('episode.show', ['anime' => $ep->anime->slug, 'episode' => $ep->slug]) }}" class="poster-card block group">
                <div class="aspect-[2/3] bg-surface-200">
                    <img src="{{ $ep->anime->posterUrl() }}" loading="lazy" class="poster w-full h-full object-cover">
                </div>
                <span class="absolute top-2 left-2 z-10 text-[10px] uppercase font-bold bg-emerald-500/90 text-black px-2 py-0.5 rounded">Eps {{ $ep->displayNumber() }}</span>
                <div class="absolute inset-x-0 bottom-0 p-3 z-10">
                    <h3 class="font-semibold text-sm line-clamp-2 group-hover:text-brand-300">{{ $ep->anime->title }}</h3>
                    <div class="text-[11px] text-slate-300 mt-1">{{ $ep->created_at->diffForHumans() }}</div>
                </div>
            </a>
        @empty
            <p class="col-span-full text-slate-400 text-center py-8">Belum ada episode.</p>
        @endforelse
    </div>
</x-section>

<x-section title="Trending Anime" subtitle="Paling banyak ditonton minggu ini" :href="route('anime.index', ['sort' => 'popular'])">
    <x-anime-row :animes="$trending" />
</x-section>

<x-section title="Anime Ongoing" :href="route('anime.index', ['status' => 'ongoing'])">
    <x-anime-row :animes="$ongoing" />
</x-section>

<x-section title="Donghua Populer" :href="route('donghua.index')">
    <x-anime-row :animes="$donghua" />
</x-section>

<x-section title="Top Views" subtitle="Ranking sepanjang masa">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        @foreach($topViews as $i => $a)
            <a href="{{ route('anime.show', $a) }}" class="flex items-center gap-4 p-3 bg-surface-100 border border-white/5 hover:border-brand-500/50 rounded-xl">
                <span class="font-extrabold text-3xl w-10 text-center text-brand-300">{{ $i + 1 }}</span>
                <img src="{{ $a->posterUrl() }}" loading="lazy" class="w-12 h-16 object-cover rounded">
                <div class="min-w-0">
                    <div class="font-semibold truncate">{{ $a->title }}</div>
                    <div class="text-xs text-slate-400">⭐ {{ number_format($a->rating, 1) }} · {{ number_format($a->views) }} views</div>
                </div>
            </a>
        @endforeach
    </div>
</x-section>

<x-section title="Anime Completed" :href="route('anime.index', ['status' => 'completed'])">
    <x-anime-row :animes="$completed" />
</x-section>

<x-section title="Rekomendasi" subtitle="Mungkin kamu suka">
    <x-anime-grid :animes="$recommendation" />
</x-section>

<x-section title="Jadwal Rilis Mingguan" :href="route('anime.schedule')">
    <div x-data="{day: '{{ now()->englishDayOfWeek }}'}" class="bg-surface-100 border border-white/5 rounded-2xl p-4">
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                <button @click="day='{{ $d }}'" :class="day=='{{ $d }}' ? 'bg-brand-600 text-white' : 'bg-surface-200 text-slate-300'" class="px-3 py-1 rounded-full text-xs font-semibold">{{ $d }}</button>
            @endforeach
        </div>
        @foreach($schedule as $d => $items)
            <div x-show="day=='{{ $d }}'" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @forelse($items as $a)
                    <a href="{{ route('anime.show', $a) }}" class="flex gap-3 items-center p-2 bg-surface-200 rounded-lg hover:bg-surface-300">
                        <img src="{{ $a->posterUrl() }}" loading="lazy" class="w-10 h-14 object-cover rounded">
                        <div class="text-sm">
                            <div class="font-semibold line-clamp-1">{{ $a->title }}</div>
                            <div class="text-xs text-slate-400">{{ $a->type }} · ⭐ {{ number_format($a->rating, 1) }}</div>
                        </div>
                    </a>
                @empty
                    <p class="col-span-full text-slate-400 text-sm py-4">Belum ada jadwal hari ini.</p>
                @endforelse
            </div>
        @endforeach
    </div>
</x-section>
@endsection
