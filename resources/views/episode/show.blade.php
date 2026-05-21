@extends('layouts.app')
@php
    $pageTitle = $anime->title . ' Episode ' . $episode->displayNumber();
    $ogImage = $episode->thumbnailUrl();
    $ogType = 'video.episode';
@endphp

@push('head')
<link rel="stylesheet" href="https://vjs.zencdn.net/8.10.0/video-js.css">
@endpush

@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TVEpisode",
  "name": "Episode {{ $episode->displayNumber() }} - {{ $episode->title }}",
  "partOfSeries": {"@type": "TVSeries", "name": "{{ $anime->title }}"},
  "episodeNumber": "{{ $episode->displayNumber() }}",
  "image": "{{ $episode->thumbnailUrl() }}"
}
</script>
@endpush

@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-6">
    <nav class="text-sm text-slate-400 mb-3">
        <a href="{{ route('home') }}" class="hover:text-brand-300">Home</a> /
        <a href="{{ route('anime.show', $anime) }}" class="hover:text-brand-300">{{ $anime->title }}</a> /
        Episode {{ $episode->displayNumber() }}
    </nav>

    @if(($siteAds['player_above'] ?? null) && $siteAds['player_above']->isCurrentlyActive())
        <div class="mb-4">{!! $siteAds['player_above']->content !!}</div>
    @endif

    @php
        $sourcesData = $episode->sources->map(fn($s) => ['id' => $s->id, 'server' => $s->server_name, 'type' => $s->type, 'url' => $s->url, 'quality' => $s->quality, 'language' => $s->language])->values();
        $subtitlesData = $episode->subtitles->map(fn($s) => ['language' => $s->language, 'label' => $s->label, 'url' => $s->url])->values();
        $resumeTime = (int) ($resume?->current_time ?? 0);
        $nextUrl = $next ? route('episode.show', ['anime' => $anime, 'episode' => $next->slug]) : '';
    @endphp
    <div x-data="playerComponent({{ json_encode($sourcesData) }}, {{ json_encode($subtitlesData) }}, {{ $resumeTime }}, {{ $episode->id }}, {{ $next?->id ?? 'null' }}, @js($nextUrl))" x-init="init()" class="bg-black rounded-2xl overflow-hidden shadow-neon">
        <template x-if="current && current.type !== 'embed'">
            <video-js id="player" class="vjs-default-skin vjs-big-play-centered w-full aspect-video" controls preload="auto" data-setup='{"playbackRates":[0.5,1,1.25,1.5,2]}'></video-js>
        </template>
        <template x-if="current && current.type === 'embed'">
            <iframe :src="current.url" class="w-full aspect-video" allow="autoplay; encrypted-media; fullscreen" allowfullscreen frameborder="0"></iframe>
        </template>
        <template x-if="!current">
            <div class="aspect-video flex items-center justify-center text-slate-300 bg-surface-50 p-8 text-center">
                <div>
                    <p class="text-lg font-semibold">Belum ada sumber video tersedia.</p>
                    <p class="text-sm text-slate-400 mt-2">Tambahkan video melalui Admin Panel → Episode Manager.</p>
                </div>
            </div>
        </template>
    </div>

    @if(($siteAds['player_below'] ?? null) && $siteAds['player_below']->isCurrentlyActive())
        <div class="my-4">{!! $siteAds['player_below']->content !!}</div>
    @endif

    <div class="mt-4 bg-surface-100 border border-white/5 rounded-2xl p-4">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <img src="{{ $anime->posterUrl() }}" class="w-14 h-20 rounded-lg object-cover">
                <div class="min-w-0">
                    <h1 class="text-xl font-bold truncate"><a href="{{ route('anime.show', $anime) }}" class="hover:text-brand-300">{{ $anime->title }}</a></h1>
                    <p class="text-sm text-slate-400">Episode {{ $episode->displayNumber() }}{{ $episode->title ? ' - ' . $episode->title : '' }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <label class="text-xs text-slate-400">Auto-next</label>
                <input type="checkbox" x-model="autoNext" class="accent-brand-500">
                <label class="text-xs text-slate-400 ml-3">Auto-play</label>
                <input type="checkbox" x-model="autoPlay" class="accent-brand-500">
            </div>
        </div>

        <div class="mt-4 grid md:grid-cols-3 gap-4 text-sm">
            <div class="md:col-span-2">
                <label class="text-slate-400 text-xs uppercase">Pilih Server</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    <template x-for="(s, i) in sources" :key="s.id">
                        <button @click="select(i)" :class="current && current.id === s.id ? 'bg-brand-600 text-white' : 'bg-surface-200 text-slate-200'" class="px-3 py-1.5 rounded-lg text-xs font-semibold">
                            <span x-text="s.server"></span> · <span x-text="s.quality"></span> · <span x-text="s.language"></span>
                        </button>
                    </template>
                    <template x-if="sources.length === 0">
                        <span class="text-slate-400 text-xs">Belum ada server.</span>
                    </template>
                </div>
            </div>
            <div class="flex gap-2 items-start">
                @if($prev)
                    <a href="{{ route('episode.show', ['anime' => $anime, 'episode' => $prev->slug]) }}" class="px-3 py-2 bg-surface-200 hover:bg-surface-300 rounded-lg text-sm">← Eps {{ $prev->displayNumber() }}</a>
                @endif
                @if($next)
                    <a href="{{ route('episode.show', ['anime' => $anime, 'episode' => $next->slug]) }}" class="px-3 py-2 btn-primary rounded-lg text-sm font-semibold">Eps {{ $next->displayNumber() }} →</a>
                @endif
            </div>
        </div>

        @if($episode->downloads->count())
            <div class="mt-4">
                <label class="text-slate-400 text-xs uppercase">Download</label>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach($episode->downloads as $d)
                        <a href="{{ $d->url }}" target="_blank" rel="noopener" class="px-3 py-1.5 bg-emerald-700/40 hover:bg-emerald-600 rounded-lg text-xs font-semibold">⬇ {{ $d->label ?: $d->quality }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <x-section title="Semua Episode">
        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-10 gap-2">
            @foreach($allEpisodes as $ep)
                <a href="{{ route('episode.show', ['anime' => $anime, 'episode' => $ep->slug]) }}"
                   class="relative px-2 py-2 text-center text-sm font-semibold rounded-lg border {{ $ep->id === $episode->id ? 'bg-brand-700 text-white border-brand-500' : 'bg-surface-100 border-white/5 hover:border-brand-500/60' }}">
                    Ep {{ $ep->displayNumber() }}
                    @if($ep->is_premium)<span class="absolute top-0.5 right-0.5 text-[9px] bg-yellow-500 text-black px-1 rounded">VIP</span>@endif
                </a>
            @endforeach
        </div>
    </x-section>

    <x-section title="Komentar Episode">
        <div class="bg-surface-100 border border-white/5 rounded-2xl p-4">
            @auth
                <form x-data @submit.prevent="
                    fetch('{{ route('episode.comment', $episode) }}', {method:'POST', headers:{'X-CSRF-TOKEN':window.csrf,'Content-Type':'application/json','Accept':'application/json'}, body: JSON.stringify({body: $refs.body.value})})
                    .then(r=>r.json()).then(d=>{ if(d.ok){ const c=d.comment; $refs.list.insertAdjacentHTML('afterbegin', `<div class='flex gap-3 py-3 border-b border-white/5'><img src='${c.user.avatar}' class='w-10 h-10 rounded-full'><div><div class='text-sm font-semibold'>${c.user.name} <span class=\\'text-xs text-slate-500\\'>${c.created}</span></div><div class='text-sm text-slate-200'>${c.body}</div></div></div>`); $refs.body.value=''; } else { alert(d.message||'Gagal') } })"
                    class="flex gap-3">
                    <img src="{{ auth()->user()->avatarUrl() }}" class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <textarea x-ref="body" required maxlength="2000" rows="2" placeholder="Tulis komentar..." class="w-full bg-surface-200 border border-white/5 rounded-lg p-3"></textarea>
                        <button class="mt-2 px-4 py-2 btn-primary rounded-lg font-semibold text-white">Kirim</button>
                    </div>
                </form>
            @else
                <p class="text-slate-400 text-sm">Login dulu untuk komentar.</p>
            @endauth
            <div x-ref="list" class="mt-4">
                @foreach($comments as $c)
                    <div class="flex gap-3 py-3 border-b border-white/5">
                        <img src="{{ $c->user->avatarUrl() }}" class="w-10 h-10 rounded-full">
                        <div>
                            <div class="text-sm font-semibold">{{ $c->user->name }} <span class="text-xs text-slate-500">{{ $c->created_at->diffForHumans() }}</span></div>
                            <div class="text-sm text-slate-200">{!! $c->body !!}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </x-section>
</section>
@endsection

@push('scripts')
<script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.13/dist/hls.min.js"></script>
<script>
function playerComponent(sources, subtitles, resume, episodeId, nextId, nextUrl) {
    return {
        sources: sources,
        subtitles: subtitles,
        current: null,
        player: null,
        autoNext: localStorage.getItem('autoNext') !== '0',
        autoPlay: localStorage.getItem('autoPlay') === '1',
        resume: resume || 0,
        episodeId: episodeId,
        nextUrl: nextUrl || '',
        trackTimer: null,

        init() {
            this.$watch('autoNext', v => localStorage.setItem('autoNext', v ? '1' : '0'));
            this.$watch('autoPlay', v => localStorage.setItem('autoPlay', v ? '1' : '0'));
            if (this.sources.length > 0) {
                this.select(0);
            }
        },

        select(i) {
            this.current = this.sources[i];
            this.$nextTick(() => {
                if (this.current.type === 'embed') return;
                this.initVjs();
            });
        },

        initVjs() {
            if (this.player) { try { this.player.dispose() } catch (e) {} this.player = null; }
            const videoEl = document.getElementById('player');
            if (!videoEl) return;

            this.player = videojs(videoEl, {
                fluid: true,
                autoplay: this.autoPlay,
                preload: 'auto',
            });

            // HLS support
            if (this.current.type === 'm3u8') {
                if (Hls.isSupported()) {
                    const hls = new Hls();
                    hls.loadSource(this.current.url);
                    hls.attachMedia(videoEl);
                } else if (videoEl.canPlayType('application/vnd.apple.mpegurl')) {
                    videoEl.src = this.current.url;
                } else {
                    this.player.src({src: this.current.url, type: 'application/x-mpegURL'});
                }
            } else {
                this.player.src({src: this.current.url, type: 'video/mp4'});
            }

            // Subtitles
            const player = this.player;
            (this.subtitles || []).forEach(sub => {
                player.addRemoteTextTrack({kind: 'subtitles', src: sub.url, srclang: sub.language, label: sub.label || sub.language, default: false}, false);
            });

            // Resume
            if (this.resume > 0) {
                player.one('loadedmetadata', () => {
                    try { player.currentTime(this.resume); } catch (e) {}
                });
            }

            // Track progress
            const track = () => {
                const t = Math.floor(player.currentTime() || 0);
                const d = Math.floor(player.duration() || 0);
                if (t > 5 && d > 0) {
                    fetch('/episode/' + this.episodeId + '/progress', {
                        method: 'POST',
                        headers: {'X-CSRF-TOKEN': window.csrf, 'Content-Type': 'application/json', 'Accept': 'application/json'},
                        body: JSON.stringify({current_time: t, duration: d, completed: (d > 0 && t/d > 0.9)})
                    }).catch(()=>{});
                }
            };
            clearInterval(this.trackTimer);
            this.trackTimer = setInterval(track, 15000);

            player.on('ended', () => {
                track();
                if (this.autoNext && this.nextUrl) {
                    window.location.href = this.nextUrl;
                }
            });
        }
    }
}
</script>
@endpush
