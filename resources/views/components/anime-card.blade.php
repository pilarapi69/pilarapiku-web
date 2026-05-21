@props(['anime', 'small' => false])
<a href="{{ route('anime.show', $anime) }}" class="poster-card block group bg-surface-100 border border-white/5 hover:border-brand-500/50 transition shadow-lg">
    <div class="aspect-[2/3] bg-surface-200">
        <img src="{{ $anime->posterUrl() }}" alt="{{ $anime->title }}" loading="lazy"
             class="poster w-full h-full object-cover" onerror="this.src='https://placehold.co/300x420/0f0f23/a78bfa?text={{ urlencode($anime->title) }}'">
    </div>
    @if($anime->is_premium)
        <span class="absolute top-2 right-2 z-10 text-[10px] uppercase font-bold bg-gradient-to-r from-yellow-500 to-amber-400 text-black px-2 py-0.5 rounded">VIP</span>
    @endif
    @if($anime->type)
        <span class="absolute top-2 left-2 z-10 text-[10px] uppercase font-bold bg-black/70 text-white px-2 py-0.5 rounded">{{ $anime->type }}</span>
    @endif
    @if($anime->rating > 0)
        <span class="absolute bottom-16 right-2 z-10 text-[10px] font-bold bg-black/70 text-yellow-300 px-2 py-0.5 rounded">⭐ {{ number_format($anime->rating, 1) }}</span>
    @endif
    <div class="absolute inset-x-0 bottom-0 p-3 z-10">
        <h3 class="font-semibold text-sm line-clamp-2 leading-tight group-hover:text-brand-300 transition">{{ $anime->title }}</h3>
        <div class="mt-1 text-[11px] text-slate-300 flex items-center gap-1">
            <span class="px-1.5 py-0.5 rounded bg-brand-700/60">{{ ucfirst($anime->status) }}</span>
            @if($anime->year)<span>{{ $anime->year }}</span>@endif
            @if($anime->total_episodes)<span>· {{ $anime->total_episodes }} eps</span>@endif
        </div>
    </div>
</a>
