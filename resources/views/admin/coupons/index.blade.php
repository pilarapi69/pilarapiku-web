@extends('admin.layout', ['title' => 'Coupons'])
@section('content')
<form action="{{ route('admin.coupons.store') }}" method="POST" class="bg-surface-100 border border-white/5 p-4 rounded-xl mb-4 grid grid-cols-6 gap-2">@csrf
    <input name="code" required placeholder="CODE" class="bg-surface-200 rounded p-2 uppercase">
    <select name="type" class="bg-surface-200 rounded p-2"><option value="percent">Percent</option><option value="fixed">Fixed</option></select>
    <input name="value" type="number" step="0.01" required placeholder="Value" class="bg-surface-200 rounded p-2">
    <select name="plan_id" class="bg-surface-200 rounded p-2"><option value="">Semua Plan</option>@foreach($plans as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select>
    <input name="max_uses" type="number" placeholder="Max uses (0=∞)" class="bg-surface-200 rounded p-2">
    <button class="px-4 py-2 bg-brand-600 rounded">Tambah</button>
</form>
<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Code</th><th>Type</th><th>Value</th><th>Plan</th><th>Used</th><th>Aktif</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
        @foreach($coupons as $c)
            <tr class="border-t border-white/5">
                <td class="p-3 font-mono">{{ $c->code }}</td>
                <td>{{ $c->type }}</td>
                <td>{{ $c->value }}{{ $c->type=='percent' ? '%' : '' }}</td>
                <td>{{ $c->plan?->name ?? 'Semua' }}</td>
                <td>{{ $c->used_count }}/{{ $c->max_uses ?: '∞' }}</td>
                <td><form action="{{ route('admin.coupons.update', $c) }}" method="POST">@csrf @method('PATCH')
                    <input type="hidden" name="type" value="{{ $c->type }}"><input type="hidden" name="value" value="{{ $c->value }}">
                    <input type="hidden" name="plan_id" value="{{ $c->plan_id }}"><input type="hidden" name="max_uses" value="{{ $c->max_uses }}">
                    <label class="flex items-center gap-1 text-xs"><input type="checkbox" name="is_active" value="1" @checked($c->is_active) onchange="this.form.submit()"></label>
                </form></td>
                <td class="text-right pr-4"><form action="{{ route('admin.coupons.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $coupons->links() }}</div>
@endsection
