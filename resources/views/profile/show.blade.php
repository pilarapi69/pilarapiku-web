@extends('layouts.app')
@php $pageTitle = 'Profil'; @endphp
@section('content')
<section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-8 grid lg:grid-cols-3 gap-6">
    <div class="bg-surface-100 border border-white/5 rounded-2xl p-6">
        <div class="text-center">
            <img src="{{ $user->avatarUrl() }}" class="w-24 h-24 mx-auto rounded-full object-cover border-2 border-brand-500 shadow-neon">
            <h1 class="mt-3 font-bold text-xl">{{ $user->name }}</h1>
            <p class="text-sm text-slate-400">{{ '@' . ($user->username ?: 'user') }}</p>
            @if($user->hasActivePremium())
                <span class="mt-2 inline-block text-[10px] uppercase font-bold bg-gradient-to-r from-yellow-400 to-amber-300 text-black px-2 py-0.5 rounded">VIP s/d {{ optional($user->premium_until)->format('d M Y') }}</span>
            @endif
            <p class="mt-3 text-sm text-slate-300">{{ $user->bio ?: 'Belum ada bio.' }}</p>
        </div>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-3">@csrf @method('PATCH')
            <div><label class="text-xs uppercase text-slate-400">Nama</label><input name="name" value="{{ $user->name }}" class="w-full bg-surface-200 rounded px-3 py-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Username</label><input name="username" value="{{ $user->username }}" class="w-full bg-surface-200 rounded px-3 py-2"></div>
            <div><label class="text-xs uppercase text-slate-400">Bio</label><textarea name="bio" rows="3" class="w-full bg-surface-200 rounded px-3 py-2">{{ $user->bio }}</textarea></div>
            <div><label class="text-xs uppercase text-slate-400">Avatar</label><input type="file" name="avatar" accept="image/*" class="w-full text-sm"></div>
            <button class="w-full btn-primary text-white font-semibold py-2 rounded-lg">Simpan Profil</button>
        </form>
        <form action="{{ route('profile.password') }}" method="POST" class="mt-6 space-y-3 border-t border-white/5 pt-4">@csrf @method('PATCH')
            <h3 class="text-sm font-semibold">Ubah Password</h3>
            <input name="current_password" type="password" placeholder="Password lama" class="w-full bg-surface-200 rounded px-3 py-2">
            <input name="password" type="password" placeholder="Password baru" class="w-full bg-surface-200 rounded px-3 py-2">
            <input name="password_confirmation" type="password" placeholder="Ulangi password baru" class="w-full bg-surface-200 rounded px-3 py-2">
            <button class="w-full bg-surface-300 hover:bg-surface-400 font-semibold py-2 rounded-lg">Ubah Password</button>
        </form>
    </div>
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-surface-100 border border-white/5 rounded-2xl p-6">
            <h2 class="font-bold text-lg mb-3">Lanjutkan Menonton</h2>
            @if($history->count())
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach($history as $h)
                        @if($h->anime && $h->episode)
                            <a href="{{ route('episode.show', ['anime' => $h->anime->slug, 'episode' => $h->episode->slug]) }}" class="flex gap-3 p-2 bg-surface-200 rounded hover:bg-surface-300">
                                <img src="{{ $h->anime->posterUrl() }}" class="w-12 h-16 rounded object-cover">
                                <div class="text-sm">
                                    <div class="font-semibold line-clamp-1">{{ $h->anime->title }}</div>
                                    <div class="text-xs text-slate-400">Eps {{ $h->episode->displayNumber() }} · {{ floor($h->current_time / 60) }} menit</div>
                                </div>
                            </a>
                        @endif
                    @endforeach
                </div>
            @else
                <p class="text-slate-400 text-sm">Belum ada riwayat tontonan.</p>
            @endif
        </div>
        <div class="bg-surface-100 border border-white/5 rounded-2xl p-6">
            <h2 class="font-bold text-lg mb-3">Bookmark Anime</h2>
            @if($bookmarks->count())
                <x-anime-grid :animes="$bookmarks" />
            @else
                <p class="text-slate-400 text-sm">Belum ada bookmark.</p>
            @endif
        </div>
    </div>
</section>
@endsection
