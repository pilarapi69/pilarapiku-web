@props(['title', 'subtitle' => null, 'href' => null])
<section class="mt-12 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4 mb-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold neon-text">{{ $title }}</h2>
            @if($subtitle)<p class="text-sm text-slate-400">{{ $subtitle }}</p>@endif
        </div>
        @if($href)<a href="{{ $href }}" class="text-xs text-brand-300 hover:underline">Lihat semua →</a>@endif
    </div>
    {{ $slot }}
</section>
