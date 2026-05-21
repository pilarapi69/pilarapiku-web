@extends('admin.layout', ['title' => 'Dashboard'])
@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([
        ['Users', $stats['users'], 'from-brand-500 to-fuchsia-500'],
        ['Premium', $stats['premium'], 'from-yellow-400 to-amber-500'],
        ['Anime', $stats['animes'], 'from-emerald-500 to-cyan-500'],
        ['Episodes', $stats['episodes'], 'from-pink-500 to-rose-500'],
        ['Total Views', number_format($stats['views']), 'from-violet-500 to-blue-500'],
        ['Streaming Hari Ini', $stats['streamings_today'], 'from-indigo-500 to-purple-500'],
        ['Transaksi Hari Ini', $stats['transactions_today'], 'from-sky-500 to-cyan-500'],
        ['Revenue Total', number_format($stats['revenue'], 0, ',', '.'), 'from-emerald-500 to-lime-500'],
    ] as $card)
        <div class="bg-surface-100 border border-white/5 rounded-xl p-5">
            <div class="text-xs text-slate-400 uppercase">{{ $card[0] }}</div>
            <div class="mt-2 text-2xl font-extrabold bg-gradient-to-r {{ $card[2] }} bg-clip-text text-transparent">{{ $card[1] }}</div>
        </div>
    @endforeach
</div>

<div class="mt-8 grid lg:grid-cols-2 gap-6">
    <div class="bg-surface-100 border border-white/5 rounded-xl p-5">
        <h3 class="font-semibold mb-3">User baru (14 hari)</h3>
        <div class="flex items-end gap-1 h-32">
            @foreach($userChart as $row)
                @php
                    $max = max($userChart->max('c'), 1);
                    $pct = max(8, intval($row->c / $max * 100));
                @endphp
                <div class="flex-1 bg-gradient-to-t from-brand-700 to-brand-400 rounded-t" style="height: {{ $pct }}%"></div>
            @endforeach
        </div>
        <p class="text-xs text-slate-400 mt-2">Sumbu: persentase relatif. Total titik: {{ $userChart->count() }}</p>
    </div>
    <div class="bg-surface-100 border border-white/5 rounded-xl p-5">
        <h3 class="font-semibold mb-3">Anime Terpopuler</h3>
        <ul class="space-y-2 text-sm">
            @foreach($topAnimes as $a)
                <li class="flex items-center gap-3">
                    <img src="{{ $a->posterUrl() }}" class="w-10 h-14 rounded object-cover">
                    <span class="flex-1 line-clamp-1">{{ $a->title }}</span>
                    <span class="text-xs text-slate-400">{{ number_format($a->views) }} views</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="mt-6 grid lg:grid-cols-2 gap-6">
    <div class="bg-surface-100 border border-white/5 rounded-xl p-5">
        <h3 class="font-semibold mb-3">User Terbaru</h3>
        <table class="w-full text-sm">
            <thead><tr class="text-slate-400 text-left"><th class="py-2">Nama</th><th>Email</th><th>Bergabung</th></tr></thead>
            <tbody>
                @foreach($latestUsers as $u)
                    <tr class="border-t border-white/5"><td class="py-2">{{ $u->name }}</td><td class="text-slate-400">{{ $u->email }}</td><td class="text-slate-400">{{ $u->created_at->diffForHumans() }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="bg-surface-100 border border-white/5 rounded-xl p-5">
        <h3 class="font-semibold mb-3">Transaksi Terbaru</h3>
        <table class="w-full text-sm">
            <thead><tr class="text-slate-400 text-left"><th class="py-2">Kode</th><th>User</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($latestTransactions as $t)
                    <tr class="border-t border-white/5"><td class="py-2 font-mono text-xs">{{ $t->code }}</td><td>{{ $t->user->name ?? '-' }}</td><td>
                        <span class="text-xs px-2 py-0.5 rounded {{ ['pending'=>'bg-amber-700/40','paid'=>'bg-emerald-700/40','failed'=>'bg-red-700/40','expired'=>'bg-slate-700/40','refunded'=>'bg-blue-700/40'][$t->status] ?? 'bg-slate-700/40' }}">{{ $t->status }}</span>
                    </td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
