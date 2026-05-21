@extends('layouts.app')
@php
    $pageTitle = $anime->title;
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags($anime->synopsis), 160);
    $ogImage = $anime->posterUrl();
    $ogType = 'video.tv_show';
@endphp

@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TVSeries",
  "name": "{{ $anime->title }}",
  "alternateName": "{{ $anime->alt_title }}",
  "image": "{{ $anime->posterUrl() }}",
  "description": @json($anime->synopsis),
  "datePublished": "{{ $anime->released_at?->toDateString() }}",
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "{{ $anime->rating }}",
    "bestRating": "10",
    "ratingCount": "{{ max(1, $anime->ratings()->count()) }}"
  },
  "genre": [@foreach($anime->genres as $g)"{{ $g->name }}"@if(!$loop->last),@endif @endforeach]
}
</script>
@endpush

@section('content')
<section class="relative">
    <div class="absolute inset-0 h-[420px] overflow-hidden">
        <img src="{{ $anime->bannerUrl() }}" class="w-full h-full object-cover opacity-30 blur-md">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-surface-50/70 to-surface-50"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-10 pb-10">
        <div class="flex flex-col md:flex-row gap-8">
            <div class="md:w-64 flex-shrink-0">
                <div class="rounded-2xl overflow-hidden shadow-neon">
                    <img src="{{ $anime->posterUrl() }}" class="w-full aspect-[2/3] object-cover" alt="{{ $anime->title }}">
                </div>
                @if($anime->trailer_url)
                    <a href="{{ $anime->trailer_url }}" target="_blank" class="mt-3 inline-flex w-full justify-center items-center gap-2 px-4 py-2 rounded-lg bg-surface-200 hover:bg-surface-300">▶ Trailer</a>
                @endif
            </div>
            <div class="flex-1">
                <h1 class="text-3xl md:text-4xl font-extrabold neon-text">{{ $anime->title }}</h1>
                @if($anime->alt_title)<p class="text-slate-400 text-sm">{{ $anime->alt_title }}</p>@endif

                <div class="flex flex-wrap gap-2 mt-4 text-xs">
                    <span class="px-2 py-1 rounded bg-brand-700/60">{{ $anime->type }}</span>
                    <span class="px-2 py-1 rounded bg-emerald-700/60">{{ ucfirst($anime->status) }}</span>
                    @if($anime->year)<span class="px-2 py-1 rounded bg-surface-200">{{ $anime->year }}</span>@endif
                    @if($anime->total_episodes)<span class="px-2 py-1 rounded bg-surface-200">{{ $anime->total_episodes }} Episodes</span>@endif
                    @if($anime->duration)<span class="px-2 py-1 rounded bg-surface-200">{{ $anime->duration }} min/ep</span>@endif
                    <span class="px-2 py-1 rounded bg-yellow-500/20 text-yellow-300">⭐ {{ number_format($anime->rating, 1) }}</span>
                    <span class="px-2 py-1 rounded bg-surface-200">{{ number_format($anime->views) }} views</span>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($anime->genres as $g)
                        <a href="{{ route('genre.show', $g) }}" class="text-xs px-3 py-1 rounded-full bg-surface-200 hover:bg-brand-700/40">{{ $g->name }}</a>
                    @endforeach
                </div>

                <p class="mt-6 text-slate-300 leading-relaxed whitespace-pre-line">{{ $anime->synopsis ?: 'Sinopsis belum tersedia.' }}</p>

                <div class="mt-6 flex flex-wrap gap-3 items-center">
                    @if($anime->episodes->count())
                        <a href="{{ route('episode.show', ['anime' => $anime, 'episode' => $anime->episodes->first()->slug]) }}" class="px-5 py-3 btn-primary rounded-full font-semibold text-white shadow-neon">▶ Tonton Episode 1</a>
                    @endif
                    @auth
                        <button
                            x-data="{bookmarked: {{ auth()->user()->bookmarks()->where('anime_id', $anime->id)->exists() ? 'true' : 'false' }}}"
                            @click="fetch('{{ route('anime.bookmark', $anime) }}', {method:'POST', headers:{'X-CSRF-TOKEN':window.csrf,'Accept':'application/json'}}).then(r=>r.json()).then(d=>bookmarked=d.bookmarked)"
                            class="px-5 py-3 rounded-full font-semibold border border-white/10 hover:bg-white/5">
                            <template x-if="bookmarked">
                                <span>♥ Tersimpan</span>
                            </template>
                            <template x-if="!bookmarked">
                                <span>♡ Bookmark</span>
                            </template>
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-3 rounded-full font-semibold border border-white/10 hover:bg-white/5">♡ Bookmark</a>
                    @endauth
                    <div x-data="{open:false}" class="relative">
                        <button @click="open=!open" class="px-5 py-3 rounded-full border border-white/10 hover:bg-white/5">Share</button>
                        <div x-show="open" x-transition class="absolute mt-2 right-0 bg-surface-100 border border-white/5 rounded-lg p-2 flex gap-2 z-10">
                            <a class="px-3 py-1 bg-blue-700 rounded text-xs" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">FB</a>
                            <a class="px-3 py-1 bg-sky-500 rounded text-xs" target="_blank" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($anime->title) }}">X</a>
                            <a class="px-3 py-1 bg-green-600 rounded text-xs" target="_blank" href="https://api.whatsapp.com/send?text={{ urlencode($anime->title.' '.url()->current()) }}">WA</a>
                            <button class="px-3 py-1 bg-surface-300 rounded text-xs" @click="navigator.clipboard.writeText(window.location.href); open=false">Copy</button>
                        </div>
                    </div>
                </div>

                @auth
                    <div x-data="{score: {{ $rating?->score ?? 0 }}, hover:0, sending:false, message:''}" class="mt-6 bg-surface-100 border border-white/5 p-4 rounded-xl">
                        <div class="font-semibold mb-2">Rating Anime Ini</div>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 10; $i++)
                                <button @mouseover="hover={{ $i }}" @mouseleave="hover=0" @click="score={{ $i }}; sending=true; fetch('{{ route('anime.rate', $anime) }}',{method:'POST',headers:{'X-CSRF-TOKEN':window.csrf,'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify({score:{{ $i }}})}).then(r=>r.json()).then(d=>{sending=false; message='Terima kasih! Rating tersimpan.'})"
                                    :class="(hover || score) >= {{ $i }} ? 'text-yellow-300' : 'text-slate-500'" class="text-2xl">★</button>
                            @endfor
                            <span class="ml-3 text-sm text-slate-300" x-text="(hover||score) ? (hover||score)+' / 10' : ''"></span>
                        </div>
                        <p x-show="message" class="text-emerald-400 text-xs mt-2" x-text="message"></p>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>

<x-section title="Daftar Episode">
    @if($anime->episodes->count())
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-2">
            @foreach($anime->episodes as $ep)
                <a href="{{ route('episode.show', ['anime' => $anime, 'episode' => $ep->slug]) }}"
                   class="relative px-3 py-3 bg-surface-100 border border-white/5 hover:border-brand-500/60 rounded-lg text-center text-sm font-semibold">
                    Ep {{ $ep->displayNumber() }}
                    @if($ep->is_premium)<span class="absolute top-1 right-1 text-[9px] bg-yellow-500/90 text-black px-1 rounded">VIP</span>@endif
                </a>
            @endforeach
        </div>
    @else
        <p class="text-slate-400">Episode belum tersedia. Tambahkan via panel admin.</p>
    @endif
</x-section>

@if($related->count())
<x-section title="Anime Serupa">
    <x-anime-row :animes="$related" />
</x-section>
@endif

<x-section title="Komentar">
    <div id="comments-section" class="bg-surface-100 border border-white/5 rounded-2xl p-4">
        @auth
            <form id="comment-form" @submit.prevent="
                fetch('{{ route('anime.comment', $anime) }}', {method:'POST', headers:{'X-CSRF-TOKEN':window.csrf,'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify({body: $refs.body.value})})
                .then(r=>r.json()).then(d=>{ if(d.ok){ const c=d.comment; $refs.list.insertAdjacentHTML('afterbegin', `<div class='flex gap-3 py-3 border-b border-white/5'><img src='${c.user.avatar}' class='w-10 h-10 rounded-full'><div><div class='text-sm font-semibold'>${c.user.name} <span class=\\'text-xs text-slate-500\\'>${c.created}</span></div><div class='text-sm text-slate-200'>${c.body}</div></div></div>`); $refs.body.value=''; } else { alert(d.message||'Gagal') } })"
                x-data class="flex gap-3">
                <img src="{{ auth()->user()->avatarUrl() }}" class="w-10 h-10 rounded-full">
                <div class="flex-1">
                    <textarea x-ref="body" required maxlength="2000" rows="3" placeholder="Tulis komentar..." class="w-full bg-surface-200 border border-white/5 rounded-lg p-3"></textarea>
                    <button class="mt-2 px-4 py-2 btn-primary rounded-lg font-semibold text-white">Kirim</button>
                </div>
            </form>
        @else
            <p class="text-slate-400 text-sm">Silakan <a href="{{ route('login') }}" class="text-brand-300 underline">login</a> untuk berkomentar.</p>
        @endauth

        <div x-ref="list" class="mt-6">
            @forelse($comments as $c)
                <div class="flex gap-3 py-3 border-b border-white/5">
                    <img src="{{ $c->user->avatarUrl() }}" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <div class="text-sm font-semibold">{{ $c->user->name }} <span class="text-xs text-slate-500">{{ $c->created_at->diffForHumans() }}</span></div>
                        <div class="text-sm text-slate-200">{!! $c->body !!}</div>
                        @if($c->replies->count())
                            <div class="mt-2 pl-4 border-l border-white/5 space-y-2">
                                @foreach($c->replies as $r)
                                    <div class="flex gap-2"><img src="{{ $r->user->avatarUrl() }}" class="w-7 h-7 rounded-full"><div><div class="text-xs font-semibold">{{ $r->user->name }}</div><div class="text-sm">{!! $r->body !!}</div></div></div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-sm">Belum ada komentar.</p>
            @endforelse
        </div>
    </div>
</x-section>
@endsection
