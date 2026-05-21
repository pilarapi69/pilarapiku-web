@extends('admin.layout', ['title' => 'Transactions'])
@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <select name="status" class="bg-surface-100 border border-white/5 rounded p-2 text-sm"><option value="">Semua Status</option>@foreach(['pending','paid','failed','expired','refunded'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>@endforeach</select>
    <select name="gateway" class="bg-surface-100 border border-white/5 rounded p-2 text-sm"><option value="">Semua Gateway</option>@foreach(['midtrans','stripe','paypal','xendit'] as $g)<option value="{{ $g }}" @selected(request('gateway')==$g)>{{ strtoupper($g) }}</option>@endforeach</select>
    <button class="px-4 py-2 bg-brand-600 rounded text-sm">Filter</button>
</form>
<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Code</th><th>User</th><th>Plan</th><th>Gateway</th><th>Amount</th><th>Status</th><th>Tanggal</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($transactions as $t)
                <tr class="border-t border-white/5">
                    <td class="p-3 font-mono text-xs">{{ $t->code }}</td>
                    <td>{{ $t->user?->name }}</td>
                    <td>{{ $t->plan?->name }}</td>
                    <td class="uppercase text-xs">{{ $t->gateway }}</td>
                    <td>{{ $t->currency }} {{ number_format($t->amount, 0, ',', '.') }}</td>
                    <td><span class="text-xs px-2 py-0.5 rounded {{ ['pending'=>'bg-amber-700/40','paid'=>'bg-emerald-700/40','failed'=>'bg-red-700/40','expired'=>'bg-slate-700/40','refunded'=>'bg-blue-700/40'][$t->status] ?? 'bg-slate-700/40' }}">{{ $t->status }}</span></td>
                    <td class="text-xs text-slate-400">{{ $t->created_at->format('d M Y H:i') }}</td>
                    <td class="text-right pr-4">
                        @if($t->status !== 'paid')
                            <form action="{{ route('admin.transactions.markPaid', $t) }}" method="POST" class="inline">@csrf<button class="text-xs px-2 py-1 bg-emerald-700 rounded">Tandai Lunas</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
