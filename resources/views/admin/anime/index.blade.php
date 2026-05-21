@extends('admin.layout', ['title' => 'Anime Manager'])
@section('content')
<div class="flex items-center justify-between gap-3 mb-4">
    <form method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul..." class="bg-surface-100 border border-white/5 rounded-lg px-3 py-2 text-sm">
        <select name="source" class="bg-surface-100 border border-white/5 rounded-lg px-3 py-2 text-sm">
            <option value="">Semua</option><option value="anime" @selected(request('source')=='anime')>Anime</option><option value="donghua" @selected(request('source')=='donghua')>Donghua</option>
        </select>
        <select name="status" class="bg-surface-100 border border-white/5 rounded-lg px-3 py-2 text-sm">
            <option value="">Status</option><option value="ongoing" @selected(request('status')=='ongoing')>Ongoing</option><option value="completed" @selected(request('status')=='completed')>Completed</option><option value="upcoming" @selected(request('status')=='upcoming')>Upcoming</option>
        </select>
        <button class="px-3 py-2 bg-brand-600 rounded-lg text-sm">Cari</button>
    </form>
    <a href="{{ route('admin.anime.create') }}" class="px-4 py-2 bg-brand-600 hover:bg-brand-500 rounded-lg text-sm font-semibold">+ Tambah Anime</a>
</div>

<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200">
            <tr class="text-left">
                <th class="p-3">Poster</th><th>Judul</th><th>Tipe</th><th>Status</th><th>Eps</th><th>Views</th><th>Genre</th><th class="text-right pr-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($animes as $a)
                <tr class="border-t border-white/5">
                    <td class="p-3"><img src="{{ $a->posterUrl() }}" class="w-10 h-14 rounded object-cover"></td>
                    <td><div class="font-semibold">{{ $a->title }}</div><div class="text-xs text-slate-400">{{ $a->slug }}</div></td>
                    <td>{{ $a->type }}</td>
                    <td><span class="text-xs px-2 py-0.5 rounded bg-surface-200">{{ $a->status }}</span></td>
                    <td>{{ $a->episodes_count ?? $a->total_episodes }}</td>
                    <td>{{ number_format($a->views) }}</td>
                    <td class="text-xs text-slate-400">{{ $a->genres->take(3)->pluck('name')->implode(', ') }}</td>
                    <td class="text-right pr-4">
                        <a href="{{ route('admin.anime.episode.index', $a) }}" class="text-xs px-2 py-1 bg-surface-200 rounded">Episode</a>
                        <a href="{{ route('admin.anime.edit', $a) }}" class="text-xs px-2 py-1 bg-brand-700 rounded">Edit</a>
                        <form action="{{ route('admin.anime.destroy', $a) }}" method="POST" class="inline" onsubmit="return confirm('Hapus anime ini?')">@csrf @method('DELETE')
                            <button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $animes->links() }}</div>
@endsection
