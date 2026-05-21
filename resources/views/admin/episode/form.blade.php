@extends('admin.layout', ['title' => ($episode->exists ? 'Edit' : 'Tambah') . ' Episode - ' . $anime->title])
@php
    $sourcesJson = json_encode(($episode->sources ?? collect())->map(fn($s) => ['server_name'=>$s->server_name,'type'=>$s->type,'url'=>$s->url,'quality'=>$s->quality,'language'=>$s->language])->values());
    $subtitlesJson = json_encode(($episode->subtitles ?? collect())->map(fn($s) => ['language'=>$s->language,'label'=>$s->label,'url'=>$s->url])->values());
    $downloadsJson = json_encode(($episode->downloads ?? collect())->map(fn($s) => ['quality'=>$s->quality,'label'=>$s->label,'url'=>$s->url])->values());
@endphp
@section('content')
<form action="{{ $episode->exists ? route('admin.anime.episode.update', [$anime,$episode]) : route('admin.anime.episode.store', $anime) }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data='{
    sources: {!! $sourcesJson !!},
    subtitles: {!! $subtitlesJson !!},
    downloads: {!! $downloadsJson !!},
    addSource(){ this.sources.push({server_name:"",type:"mp4",url:"",quality:"720p",language:"sub"}) },
    addSub(){ this.subtitles.push({language:"id",label:"Indonesia",url:""}) },
    addDl(){ this.downloads.push({quality:"720p",label:"",url:""}) }
}'>@csrf
    @if($episode->exists) @method('PATCH') @endif

    <div class="grid md:grid-cols-3 gap-4">
        <div class="md:col-span-2 space-y-3 bg-surface-100 border border-white/5 p-4 rounded-xl">
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Episode No *</label><input type="number" step="0.5" name="number" required value="{{ old('number', $episode->number) }}" class="w-full bg-surface-200 rounded p-2"></div>
                <div class="col-span-2"><label class="text-xs uppercase text-slate-400">Judul</label><input name="title" value="{{ old('title', $episode->title) }}" class="w-full bg-surface-200 rounded p-2"></div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Slug</label><input name="slug" value="{{ old('slug', $episode->slug) }}" class="w-full bg-surface-200 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Durasi (detik)</label><input type="number" name="duration" value="{{ old('duration', $episode->duration) }}" class="w-full bg-surface-200 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Tanggal Tayang</label><input type="datetime-local" name="air_date" value="{{ old('air_date', optional($episode->air_date)->format('Y-m-d\TH:i')) }}" class="w-full bg-surface-200 rounded p-2"></div>
            </div>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_premium" value="1" @checked(old('is_premium', $episode->is_premium))> Premium</label>
            <div><label class="text-xs uppercase text-slate-400">Deskripsi</label><textarea name="description" rows="3" class="w-full bg-surface-200 rounded p-2">{{ old('description', $episode->description) }}</textarea></div>
        </div>
        <div class="space-y-3">
            <div class="bg-surface-100 border border-white/5 p-4 rounded-xl">
                <label class="text-xs uppercase text-slate-400">Thumbnail</label>
                @if($episode->thumbnail)<img src="{{ $episode->thumbnailUrl() }}" class="my-2 rounded">@endif
                <input type="file" name="thumbnail_file" accept="image/*" class="block text-sm">
                <input type="url" name="thumbnail_url" placeholder="atau URL gambar" class="w-full bg-surface-200 rounded p-2 mt-2 text-xs">
            </div>
        </div>
    </div>

    {{-- Sources --}}
    <div class="bg-surface-100 border border-white/5 p-4 rounded-xl">
        <div class="flex items-center justify-between"><h3 class="font-semibold">Sumber Video / Server</h3><button type="button" @click="addSource()" class="text-sm px-3 py-1 bg-brand-700 rounded">+ Tambah Server</button></div>
        <template x-for="(s, i) in sources" :key="i">
            <div class="grid grid-cols-12 gap-2 mt-3">
                <input :name="`sources[${i}][server_name]`" x-model="s.server_name" placeholder="Server 1" class="col-span-2 bg-surface-200 rounded p-2 text-sm">
                <select :name="`sources[${i}][type]`" x-model="s.type" class="col-span-1 bg-surface-200 rounded p-2 text-sm">
                    <option value="mp4">mp4</option><option value="m3u8">m3u8</option><option value="embed">embed</option>
                </select>
                <input :name="`sources[${i}][url]`" x-model="s.url" placeholder="https://..." class="col-span-6 bg-surface-200 rounded p-2 text-sm">
                <input :name="`sources[${i}][quality]`" x-model="s.quality" placeholder="720p" class="col-span-1 bg-surface-200 rounded p-2 text-sm">
                <input :name="`sources[${i}][language]`" x-model="s.language" placeholder="sub" class="col-span-1 bg-surface-200 rounded p-2 text-sm">
                <button type="button" @click="sources.splice(i,1)" class="col-span-1 bg-red-700 rounded text-sm">×</button>
            </div>
        </template>
        <p class="text-xs text-slate-400 mt-2">Dukung MP4 langsung, HLS (m3u8), atau embed iframe (youtube, dll).</p>
    </div>

    {{-- Subtitles --}}
    <div class="bg-surface-100 border border-white/5 p-4 rounded-xl">
        <div class="flex items-center justify-between"><h3 class="font-semibold">Subtitle (.vtt / .srt)</h3><button type="button" @click="addSub()" class="text-sm px-3 py-1 bg-brand-700 rounded">+ Tambah</button></div>
        <template x-for="(s, i) in subtitles" :key="i">
            <div class="grid grid-cols-12 gap-2 mt-3">
                <input :name="`subtitles[${i}][language]`" x-model="s.language" placeholder="id" class="col-span-1 bg-surface-200 rounded p-2 text-sm">
                <input :name="`subtitles[${i}][label]`" x-model="s.label" placeholder="Indonesia" class="col-span-3 bg-surface-200 rounded p-2 text-sm">
                <input :name="`subtitles[${i}][url]`" x-model="s.url" placeholder="https://.../id.vtt" class="col-span-7 bg-surface-200 rounded p-2 text-sm">
                <button type="button" @click="subtitles.splice(i,1)" class="col-span-1 bg-red-700 rounded text-sm">×</button>
            </div>
        </template>
    </div>

    {{-- Downloads --}}
    <div class="bg-surface-100 border border-white/5 p-4 rounded-xl">
        <div class="flex items-center justify-between"><h3 class="font-semibold">Download Links</h3><button type="button" @click="addDl()" class="text-sm px-3 py-1 bg-brand-700 rounded">+ Tambah</button></div>
        <template x-for="(d, i) in downloads" :key="i">
            <div class="grid grid-cols-12 gap-2 mt-3">
                <input :name="`downloads[${i}][quality]`" x-model="d.quality" placeholder="720p" class="col-span-2 bg-surface-200 rounded p-2 text-sm">
                <input :name="`downloads[${i}][label]`" x-model="d.label" placeholder="Mediafire 720p" class="col-span-3 bg-surface-200 rounded p-2 text-sm">
                <input :name="`downloads[${i}][url]`" x-model="d.url" placeholder="https://..." class="col-span-6 bg-surface-200 rounded p-2 text-sm">
                <button type="button" @click="downloads.splice(i,1)" class="col-span-1 bg-red-700 rounded text-sm">×</button>
            </div>
        </template>
    </div>

    <div class="flex gap-3">
        <button class="px-6 py-2 bg-brand-600 rounded-lg font-semibold">{{ $episode->exists ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('admin.anime.episode.index', $anime) }}" class="px-6 py-2 bg-surface-200 rounded-lg">Batal</a>
    </div>
</form>
@endsection
