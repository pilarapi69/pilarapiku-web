@extends('admin.layout', ['title' => 'Comments'])
@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <select name="status" class="bg-surface-100 border border-white/5 rounded p-2 text-sm"><option value="">Semua</option>@foreach(['visible','pending','hidden'] as $s)<option value="{{ $s }}" @selected(request('status')==$s)>{{ $s }}</option>@endforeach</select>
    <button class="px-4 py-2 bg-brand-600 rounded text-sm">Filter</button>
</form>
<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">User</th><th>Komentar</th><th>Status</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($comments as $c)
                <tr class="border-t border-white/5">
                    <td class="p-3 text-xs">{{ $c->user?->name }}<br><span class="text-slate-500">{{ $c->created_at->diffForHumans() }}</span></td>
                    <td class="text-sm max-w-md">{!! $c->body !!}</td>
                    <td><form action="{{ route('admin.comments.update', $c) }}" method="POST">@csrf @method('PATCH')<select name="status" onchange="this.form.submit()" class="bg-surface-200 rounded p-1 text-xs">@foreach(['visible','pending','hidden'] as $s)<option value="{{ $s }}" @selected($c->status==$s)>{{ $s }}</option>@endforeach</select></form></td>
                    <td class="text-right pr-4"><form action="{{ route('admin.comments.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $comments->links() }}</div>
@endsection
