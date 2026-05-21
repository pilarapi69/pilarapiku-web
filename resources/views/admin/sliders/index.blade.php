@extends('admin.layout', ['title' => 'Sliders'])
@section('content')
<form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="bg-surface-100 border border-white/5 p-4 rounded-xl mb-4 space-y-2">@csrf
    <div class="grid md:grid-cols-3 gap-2">
        <input name="title" required placeholder="Judul slide" class="bg-surface-200 rounded p-2">
        <input name="subtitle" placeholder="Subtitle" class="bg-surface-200 rounded p-2">
        <select name="anime_id" class="bg-surface-200 rounded p-2"><option value="">Pilih anime (opsional)</option>@foreach($animes as $a)<option value="{{ $a->id }}">{{ $a->title }}</option>@endforeach</select>
    </div>
    <div class="grid md:grid-cols-3 gap-2">
        <input type="file" name="image_file" accept="image/*" class="bg-surface-200 rounded p-2 text-sm">
        <input name="image_url" placeholder="atau URL gambar" class="bg-surface-200 rounded p-2">
        <input name="link" placeholder="Link tujuan (opsional)" class="bg-surface-200 rounded p-2">
    </div>
    <div class="flex gap-3 items-center">
        <input type="number" name="sort_order" value="0" class="bg-surface-200 rounded p-2 w-24">
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
        <button class="px-4 py-2 bg-brand-600 rounded">Tambah</button>
    </div>
</form>

<div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
    @foreach($sliders as $s)
        <div class="bg-surface-100 border border-white/5 rounded-xl overflow-hidden">
            <img src="{{ $s->imageUrl() }}" class="w-full h-32 object-cover">
            <div class="p-3">
                <div class="font-semibold">{{ $s->title }}</div>
                <div class="text-xs text-slate-400">{{ $s->subtitle }}</div>
                <div class="mt-2 flex gap-1">
                    <form action="{{ route('admin.sliders.update', $s) }}" method="POST" class="flex gap-1 items-center">@csrf @method('PATCH')
                        <input type="hidden" name="title" value="{{ $s->title }}">
                        <input type="hidden" name="image_url" value="{{ $s->image }}">
                        <label class="text-xs flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($s->is_active) onchange="this.form.submit()"> Aktif</label>
                    </form>
                    <form action="{{ route('admin.sliders.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="text-xs px-2 py-1 bg-red-700 rounded">Hapus</button></form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
