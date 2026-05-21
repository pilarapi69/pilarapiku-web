@extends('admin.layout', ['title' => $anime->exists ? 'Edit Anime' : 'Tambah Anime'])
@section('content')
<form action="{{ $anime->exists ? route('admin.anime.update', $anime) : route('admin.anime.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if($anime->exists) @method('PATCH') @endif

    <div class="grid md:grid-cols-3 gap-4">
        <div class="md:col-span-2 space-y-3">
            <div><label class="text-xs uppercase text-slate-400">Judul *</label><input name="title" value="{{ old('title', $anime->title) }}" required class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Judul Alternatif</label><input name="alt_title" value="{{ old('alt_title', $anime->alt_title) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Slug (opsional)</label><input name="slug" value="{{ old('slug', $anime->slug) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
            </div>
            <div><label class="text-xs uppercase text-slate-400">Sinopsis</label><textarea name="synopsis" rows="6" class="w-full bg-surface-100 border border-white/5 rounded p-2">{{ old('synopsis', $anime->synopsis) }}</textarea></div>

            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Tipe</label>
                    <select name="type" class="w-full bg-surface-100 border border-white/5 rounded p-2">
                        @foreach(['TV','Movie','OVA','ONA','Special','Donghua'] as $t)
                            <option value="{{ $t }}" @selected(old('type',$anime->type)==$t)>{{ $t }}</option>
                        @endforeach
                    </select></div>
                <div><label class="text-xs uppercase text-slate-400">Source</label>
                    <select name="source" class="w-full bg-surface-100 border border-white/5 rounded p-2">
                        <option value="anime" @selected(old('source',$anime->source)=='anime')>Anime</option>
                        <option value="donghua" @selected(old('source',$anime->source)=='donghua')>Donghua</option>
                    </select></div>
                <div><label class="text-xs uppercase text-slate-400">Status</label>
                    <select name="status" class="w-full bg-surface-100 border border-white/5 rounded p-2">
                        @foreach(['ongoing','completed','upcoming'] as $s)
                            <option value="{{ $s }}" @selected(old('status',$anime->status)==$s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select></div>
            </div>

            <div class="grid grid-cols-4 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Tahun</label><input type="number" name="year" value="{{ old('year', $anime->year) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Episode</label><input type="number" name="total_episodes" value="{{ old('total_episodes', $anime->total_episodes) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Rating</label><input type="number" step="0.1" name="rating" value="{{ old('rating', $anime->rating) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
                <div><label class="text-xs uppercase text-slate-400">Durasi (menit)</label><input type="number" name="duration" value="{{ old('duration', $anime->duration) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-xs uppercase text-slate-400">Studio</label>
                    <select name="studio_id" class="w-full bg-surface-100 border border-white/5 rounded p-2">
                        <option value="">-</option>
                        @foreach($studios as $s)<option value="{{ $s->id }}" @selected(old('studio_id',$anime->studio_id)==$s->id)>{{ $s->name }}</option>@endforeach
                    </select></div>
                <div><label class="text-xs uppercase text-slate-400">Tayang Hari</label>
                    <select name="release_day" class="w-full bg-surface-100 border border-white/5 rounded p-2">
                        <option value="">-</option>
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
                            <option value="{{ $d }}" @selected(old('release_day',$anime->release_day)==$d)>{{ $d }}</option>
                        @endforeach
                    </select></div>
                <div><label class="text-xs uppercase text-slate-400">Tanggal Rilis</label><input type="date" name="released_at" value="{{ old('released_at', optional($anime->released_at)->format('Y-m-d')) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
            </div>

            <div><label class="text-xs uppercase text-slate-400">Trailer URL</label><input name="trailer_url" value="{{ old('trailer_url', $anime->trailer_url) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>

            <div>
                <label class="text-xs uppercase text-slate-400">Genre</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1 mt-1 max-h-44 overflow-y-auto bg-surface-100 p-2 rounded">
                    @foreach($genres as $g)
                        <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="genres[]" value="{{ $g->id }}" {{ $anime->exists && $anime->genres->contains($g->id) ? 'checked' : '' }}> {{ $g->name }}</label>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $anime->is_featured))> Featured</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="is_premium" value="1" @checked(old('is_premium', $anime->is_premium))> Premium Only</label>
            </div>

            <div class="border-t border-white/5 pt-4">
                <h3 class="font-semibold">SEO</h3>
                <input name="meta_title" value="{{ old('meta_title', $anime->meta_title) }}" placeholder="Meta title" class="w-full mt-2 bg-surface-100 border border-white/5 rounded p-2">
                <textarea name="meta_description" rows="2" placeholder="Meta description" class="w-full mt-2 bg-surface-100 border border-white/5 rounded p-2">{{ old('meta_description', $anime->meta_description) }}</textarea>
                <input name="meta_keywords" value="{{ old('meta_keywords', $anime->meta_keywords) }}" placeholder="anime, action, fantasy" class="w-full mt-2 bg-surface-100 border border-white/5 rounded p-2">
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="text-xs uppercase text-slate-400">Poster</label>
                @if($anime->poster)<img src="{{ $anime->posterUrl() }}" class="rounded my-2 w-full max-w-[200px]">@endif
                <input type="file" name="poster_file" accept="image/*" class="block text-sm">
                <input type="url" name="poster_url" placeholder="atau URL poster" class="w-full bg-surface-100 border border-white/5 rounded p-2 mt-2 text-xs">
            </div>
            <div>
                <label class="text-xs uppercase text-slate-400">Banner</label>
                @if($anime->banner)<img src="{{ $anime->bannerUrl() }}" class="rounded my-2 w-full">@endif
                <input type="file" name="banner_file" accept="image/*" class="block text-sm">
                <input type="url" name="banner_url" placeholder="atau URL banner" class="w-full bg-surface-100 border border-white/5 rounded p-2 mt-2 text-xs">
            </div>
        </div>
    </div>

    <div class="flex gap-3">
        <button class="px-6 py-2 bg-brand-600 hover:bg-brand-500 rounded-lg font-semibold">{{ $anime->exists ? 'Update' : 'Simpan' }}</button>
        <a href="{{ route('admin.anime.index') }}" class="px-6 py-2 bg-surface-200 rounded-lg">Batal</a>
    </div>
</form>
@endsection
