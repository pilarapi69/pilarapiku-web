@props(['animes'])
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
    @forelse($animes as $a)
        <x-anime-card :anime="$a" />
    @empty
        <p class="col-span-full text-center text-slate-400 py-8">Belum ada data.</p>
    @endforelse
</div>
