@extends('admin.layout', ['title' => 'Ads Manager'])
@section('content')
<form action="{{ route('admin.ads.store') }}" method="POST" class="bg-surface-100 border border-white/5 p-4 rounded-xl mb-4 space-y-2">@csrf
    <div class="grid grid-cols-3 gap-2">
        <input name="name" required placeholder="Nama iklan" class="bg-surface-200 rounded p-2">
        <select name="slot" required class="bg-surface-200 rounded p-2">
            @foreach(['header_top','sidebar','player_above','player_below','popunder','video_pre','custom_script'] as $s)
                <option value="{{ $s }}">{{ $s }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
    </div>
    <textarea name="content" rows="3" placeholder="HTML / Script iklan (mis. Google AdSense)" class="w-full bg-surface-200 rounded p-2 font-mono text-xs"></textarea>
    <button class="px-4 py-2 bg-brand-600 rounded">Tambah Iklan</button>
</form>

<div class="bg-surface-100 border border-white/5 rounded-xl overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-surface-200"><tr class="text-left"><th class="p-3">Nama</th><th>Slot</th><th>Active</th><th class="text-right pr-4">Aksi</th></tr></thead>
        <tbody>
            @foreach($ads as $ad)
                <tr class="border-t border-white/5">
                    <td class="p-3">{{ $ad->name }}</td>
                    <td>{{ $ad->slot }}</td>
                    <td>{{ $ad->is_active ? '✓' : '✗' }}</td>
                    <td class="text-right pr-4 flex gap-1 justify-end">
                        <form action="{{ route('admin.ads.update', $ad) }}" method="POST" class="flex items-center gap-1">@csrf @method('PATCH')
                            <input type="hidden" name="name" value="{{ $ad->name }}">
                            <input type="hidden" name="slot" value="{{ $ad->slot }}">
                            <textarea name="content" rows="1" class="bg-surface-200 rounded p-1 text-xs w-40">{{ $ad->content }}</textarea>
                            <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($ad->is_active)> On</label>
                            <button class="text-xs px-2 py-1 bg-brand-700 rounded">Save</button>
                        </form>
                        <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">×</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $ads->links() }}</div>
@endsection
