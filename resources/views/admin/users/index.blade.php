@extends('admin.layout', ['title' => 'Users'])
@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama/email..." class="bg-surface-100 border border-white/5 rounded-lg p-2 text-sm">
    <select name="role" class="bg-surface-100 border border-white/5 rounded-lg p-2 text-sm">
        <option value="">Semua Role</option>
        @foreach(['user','moderator','admin'] as $r)<option value="{{ $r }}" @selected(request('role')==$r)>{{ ucfirst($r) }}</option>@endforeach
    </select>
    <button class="px-4 py-2 bg-brand-600 rounded-lg text-sm">Filter</button>
</form>

<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">User</th><th>Email</th><th>Role</th><th>Premium</th><th>Status</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($users as $u)
                <tr class="border-t border-white/5">
                    <td class="p-3 flex items-center gap-2"><img src="{{ $u->avatarUrl() }}" class="w-8 h-8 rounded-full"><div><div>{{ $u->name }}</div><div class="text-xs text-slate-400">{{ $u->created_at->format('d M Y') }}</div></div></td>
                    <td class="text-slate-400">{{ $u->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.update', $u) }}" method="POST" class="flex gap-2 items-center">@csrf @method('PATCH')
                            <select name="role" class="bg-surface-200 rounded p-1 text-xs">
                                @foreach(['user','moderator','admin'] as $r)<option value="{{ $r }}" @selected($u->role==$r)>{{ ucfirst($r) }}</option>@endforeach
                            </select>
                            <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_premium" value="1" @checked($u->is_premium)> Prem</label>
                            <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_banned" value="1" @checked($u->is_banned)> Ban</label>
                            <input type="date" name="premium_until" value="{{ optional($u->premium_until)->format('Y-m-d') }}" class="bg-surface-200 rounded p-1 text-xs">
                            <button class="text-xs px-2 py-1 bg-brand-700 rounded">Update</button>
                        </form>
                    </td>
                    <td>@if($u->hasActivePremium())<span class="text-yellow-300 text-xs">VIP</span>@endif</td>
                    <td>@if($u->is_banned)<span class="text-red-400 text-xs">Banned</span>@else<span class="text-emerald-400 text-xs">Aktif</span>@endif</td>
                    <td class="text-right pr-4">
                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
