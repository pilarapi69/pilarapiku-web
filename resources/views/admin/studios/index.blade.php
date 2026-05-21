@extends('admin.layout', ['title' => 'Studios'])
@section('content')
<form action="{{ route('admin.studios.store') }}" method="POST" class="bg-surface-100 border border-white/5 p-4 rounded-xl mb-4 flex gap-2">@csrf
    <input name="name" required placeholder="Nama studio baru" class="flex-1 bg-surface-200 rounded p-2">
    <button class="px-4 py-2 bg-brand-600 rounded">Tambah</button>
</form>
<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Nama</th><th>Slug</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($studios as $s)
                <tr class="border-t border-white/5">
                    <td class="p-3"><form action="{{ route('admin.studios.update', $s) }}" method="POST" class="flex gap-2">@csrf @method('PATCH')
                        <input name="name" value="{{ $s->name }}" class="bg-surface-200 rounded p-1 text-sm flex-1">
                        <button class="text-xs px-2 py-1 bg-brand-700 rounded">Save</button>
                    </form></td>
                    <td>{{ $s->slug }}</td>
                    <td class="text-right pr-4"><form action="{{ route('admin.studios.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $studios->links() }}</div>
@endsection
