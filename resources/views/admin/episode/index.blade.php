@extends('admin.layout', ['title' => 'Episodes - ' . $anime->title])
@section('content')
<div class="flex flex-wrap gap-3 items-center justify-between mb-4">
    <div class="flex items-center gap-3">
        <img src="{{ $anime->posterUrl() }}" class="w-14 h-20 rounded object-cover">
        <div>
            <h2 class="font-semibold">{{ $anime->title }}</h2>
            <p class="text-xs text-slate-400">{{ $anime->episodes()->count() }} episode</p>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.anime.episode.create', $anime) }}" class="px-4 py-2 bg-brand-600 rounded-lg text-sm">+ Episode</a>
        <a href="{{ route('admin.anime.edit', $anime) }}" class="px-4 py-2 bg-surface-200 rounded-lg text-sm">Edit Anime</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.anime.episode.batch', $anime) }}" class="mb-4 bg-surface-100 border border-white/5 rounded-xl p-4 flex flex-wrap gap-3 items-end">@csrf
    <div><label class="text-xs uppercase text-slate-400">Batch from</label><input name="from" type="number" min="1" class="bg-surface-200 rounded p-2 w-24"></div>
    <div><label class="text-xs uppercase text-slate-400">to</label><input name="to" type="number" min="1" class="bg-surface-200 rounded p-2 w-24"></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_premium" value="1"> Premium</label>
    <button class="px-4 py-2 bg-brand-600 rounded-lg text-sm">Buat Batch</button>
    <p class="text-xs text-slate-400">Tip: cepat buat banyak episode kosong sekaligus.</p>
</form>

<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Ep</th><th>Judul</th><th>Source</th><th>Premium</th><th>Views</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($episodes as $e)
                <tr class="border-t border-white/5">
                    <td class="p-3 font-mono">{{ $e->displayNumber() }}</td>
                    <td>{{ $e->title ?: '-' }}</td>
                    <td class="text-xs text-slate-400">{{ $e->sources->count() }} server</td>
                    <td>@if($e->is_premium)<span class="text-yellow-300 text-xs">VIP</span>@endif</td>
                    <td>{{ number_format($e->views) }}</td>
                    <td class="text-right pr-4">
                        <a href="{{ route('episode.show', ['anime'=>$anime,'episode'=>$e->slug]) }}" target="_blank" class="text-xs px-2 py-1 bg-surface-200 rounded">View</a>
                        <a href="{{ route('admin.anime.episode.edit', [$anime,$e]) }}" class="text-xs px-2 py-1 bg-brand-700 rounded">Edit</a>
                        <form action="{{ route('admin.anime.episode.destroy', [$anime,$e]) }}" method="POST" class="inline" onsubmit="return confirm('Hapus episode?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $episodes->links() }}</div>
@endsection
