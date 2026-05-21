@props(['animes'])
<div class="scroll-x flex gap-4 pb-4 -mx-4 px-4 snap-x">
    @forelse($animes as $a)
        <div class="w-40 sm:w-44 lg:w-48 flex-shrink-0">
            <x-anime-card :anime="$a" />
        </div>
    @empty
        <p class="text-slate-400">Belum ada data.</p>
    @endforelse
</div>
