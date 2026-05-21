@extends('admin.layout', ['title' => $plan->exists ? 'Edit Plan' : 'Tambah Plan'])
@section('content')
<form action="{{ $plan->exists ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" method="POST" class="space-y-3 max-w-xl">@csrf
    @if($plan->exists) @method('PATCH') @endif
    <div><label class="text-xs uppercase text-slate-400">Nama</label><input name="name" value="{{ old('name', $plan->name) }}" required class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
    <div class="grid grid-cols-3 gap-3">
        <div><label class="text-xs uppercase text-slate-400">Harga</label><input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}" required class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
        <div><label class="text-xs uppercase text-slate-400">Mata Uang</label><input name="currency" value="{{ old('currency', $plan->currency ?: 'IDR') }}" required class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
        <div><label class="text-xs uppercase text-slate-400">Durasi (hari)</label><input type="number" name="duration_days" value="{{ old('duration_days', $plan->duration_days ?: 30) }}" required class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
    </div>
    <div><label class="text-xs uppercase text-slate-400">Deskripsi</label><textarea name="description" rows="2" class="w-full bg-surface-100 border border-white/5 rounded p-2">{{ old('description', $plan->description) }}</textarea></div>
    <div><label class="text-xs uppercase text-slate-400">Fitur (1 baris = 1 fitur)</label>
        <textarea name="features" rows="5" class="w-full bg-surface-100 border border-white/5 rounded p-2">{{ old('features', is_array($plan->features) ? implode("\n", $plan->features) : '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div><label class="text-xs uppercase text-slate-400">Sort Order</label><input type="number" name="sort_order" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" class="w-full bg-surface-100 border border-white/5 rounded p-2"></div>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $plan->is_active))> Aktif</label>
    </div>
    <button class="px-6 py-2 bg-brand-600 rounded font-semibold">{{ $plan->exists ? 'Update' : 'Simpan' }}</button>
</form>
@endsection
