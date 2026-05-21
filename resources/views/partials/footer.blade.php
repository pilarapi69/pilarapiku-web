@php $s = $siteSettings ?? []; @endphp
<footer class="mt-20 border-t border-white/5 bg-surface-100/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 grid md:grid-cols-4 gap-8 text-sm">
        <div>
            <div class="font-extrabold text-lg bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">{{ $s['site_name'] ?? 'AnimeStream' }}</div>
            <p class="mt-3 text-slate-400">{{ $s['site_tagline'] ?? 'Streaming Anime & Donghua Sub Indo terlengkap. Nonton gratis HD.' }}</p>
            <div class="mt-4 flex gap-2">
                @if(!empty($s['social_facebook']))<a href="{{ $s['social_facebook'] }}" class="p-2 rounded-full bg-surface-200 hover:bg-brand-700">FB</a>@endif
                @if(!empty($s['social_twitter']))<a href="{{ $s['social_twitter'] }}" class="p-2 rounded-full bg-surface-200 hover:bg-brand-700">X</a>@endif
                @if(!empty($s['social_instagram']))<a href="{{ $s['social_instagram'] }}" class="p-2 rounded-full bg-surface-200 hover:bg-brand-700">IG</a>@endif
                @if(!empty($s['social_youtube']))<a href="{{ $s['social_youtube'] }}" class="p-2 rounded-full bg-surface-200 hover:bg-brand-700">YT</a>@endif
            </div>
        </div>
        <div>
            <h3 class="font-semibold mb-3 text-slate-200">Jelajah</h3>
            <ul class="space-y-2 text-slate-400">
                <li><a href="{{ route('anime.index') }}" class="hover:text-brand-300">Anime</a></li>
                <li><a href="{{ route('donghua.index') }}" class="hover:text-brand-300">Donghua</a></li>
                <li><a href="{{ route('anime.schedule') }}" class="hover:text-brand-300">Jadwal Rilis</a></li>
                <li><a href="{{ route('anime.index', ['sort' => 'popular']) }}" class="hover:text-brand-300">Top Anime</a></li>
                <li><a href="{{ route('premium.plans') }}" class="hover:text-brand-300">Premium</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-semibold mb-3 text-slate-200">Genre Populer</h3>
            <div class="flex flex-wrap gap-2 text-xs">
                @foreach(\App\Models\Genre::orderBy('name')->limit(14)->get() as $g)
                    <a href="{{ route('genre.show', $g) }}" class="px-3 py-1 rounded-full bg-surface-200 hover:bg-brand-700">{{ $g->name }}</a>
                @endforeach
            </div>
        </div>
        <div>
            <h3 class="font-semibold mb-3 text-slate-200">Info</h3>
            <ul class="space-y-2 text-slate-400">
                <li><a href="/sitemap.xml" class="hover:text-brand-300">Sitemap</a></li>
                <li><a href="/robots.txt" class="hover:text-brand-300">Robots</a></li>
                <li>Powered by Laravel 11</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/5 py-4 text-center text-xs text-slate-500">
        {!! $s['footer_text'] ?? ('© ' . date('Y') . ' ' . ($s['site_name'] ?? 'AnimeStream') . '. All rights reserved.') !!}
    </div>
</footer>
