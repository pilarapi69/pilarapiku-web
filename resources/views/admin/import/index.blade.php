@extends('admin.layout', ['title' => 'Import Anime (Jikan API)'])
@section('content')
<div class="bg-surface-100 border border-white/5 rounded-xl p-6 max-w-2xl">
    <p class="text-slate-400 mb-4">Auto fetch data anime dari <a href="https://docs.api.jikan.moe/" target="_blank" class="text-brand-300">Jikan API</a> (MyAnimeList). Tidak perlu API key.</p>
    <form action="{{ route('admin.anime.bulkImport') }}" method="POST" class="space-y-3">@csrf
        <div><label class="text-xs uppercase text-slate-400">Mode</label>
            <select name="mode" class="w-full bg-surface-200 rounded p-2">
                <option value="top">Top Anime (paling populer)</option>
                <option value="season">Season Berjalan</option>
                <option value="upcoming">Season Akan Datang</option>
                <option value="search">Pencarian (gunakan field di bawah)</option>
            </select>
        </div>
        <div><label class="text-xs uppercase text-slate-400">Kata Kunci (untuk mode search)</label><input name="query" class="w-full bg-surface-200 rounded p-2"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="text-xs uppercase text-slate-400">Pages (1-5)</label><input name="pages" type="number" min="1" max="5" value="1" class="w-full bg-surface-200 rounded p-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Source</label>
                <select name="source" class="w-full bg-surface-200 rounded p-2"><option value="anime">Anime</option><option value="donghua">Donghua</option></select>
            </div>
        </div>
        <button class="px-6 py-2 bg-brand-600 rounded font-semibold">Mulai Import</button>
        <p class="text-xs text-slate-400">Proses ini menghormati rate limit Jikan (~2.5 req/detik). Untuk besar, jalankan via cronjob: <code>php artisan jikan:import-top --pages=2</code></p>
    </form>
</div>
@endsection
