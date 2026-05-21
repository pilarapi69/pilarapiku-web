@extends('admin.layout', ['title' => 'Plans'])
@section('content')
<div class="flex justify-between mb-4">
    <h2 class="font-semibold">Paket Premium</h2>
    <a href="{{ route('admin.plans.create') }}" class="px-4 py-2 bg-brand-600 rounded text-sm">+ Tambah</a>
</div>
<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Nama</th><th>Harga</th><th>Durasi</th><th>Aktif</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($plans as $p)
                <tr class="border-t border-white/5">
                    <td class="p-3">{{ $p->name }}</td>
                    <td>{{ $p->currency }} {{ number_format($p->price, 0, ',', '.') }}</td>
                    <td>{{ $p->duration_days }} hari</td>
                    <td>{{ $p->is_active ? '✓' : '✗' }}</td>
                    <td class="text-right pr-4">
                        <a href="{{ route('admin.plans.edit', $p) }}" class="text-xs px-2 py-1 bg-brand-700 rounded">Edit</a>
                        <form action="{{ route('admin.plans.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $plans->links() }}</div>
@endsection
