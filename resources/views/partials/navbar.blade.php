@php
    $genres = $genres ?? \Illuminate\Support\Facades\Cache::remember('nav.genres', 3600, fn() => \App\Models\Genre::orderBy('name')->limit(20)->get());
@endphp

<header x-data="{open:false, searchOpen:false, query:'', results:[], loading:false}" class="sticky top-0 z-40 backdrop-blur-xl bg-surface-50/85 border-b border-white/5">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex items-center gap-4 h-16">
        <button @click="open=!open" class="md:hidden p-2 hover:bg-white/5 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-extrabold text-xl">
            @if(!empty($siteSettings['site_logo']))
                <img src="{{ asset('storage/'.$siteSettings['site_logo']) }}" alt="logo" class="h-8">
            @else
                <span class="inline-flex w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-fuchsia-500 items-center justify-center shadow-neon">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2L3 5v6c0 4 3 7 7 7s7-3 7-7V5l-7-3z"/></svg>
                </span>
            @endif
            <span class="bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">{{ $siteSettings['site_name'] ?? 'AnimeStream' }}</span>
        </a>

        <nav class="hidden md:flex items-center gap-1 ml-4 text-sm">
            <a href="{{ route('home') }}" class="px-3 py-2 hover:text-brand-300">Home</a>
            <a href="{{ route('anime.index') }}" class="px-3 py-2 hover:text-brand-300">Anime</a>
            <a href="{{ route('donghua.index') }}" class="px-3 py-2 hover:text-brand-300">Donghua</a>
            <a href="{{ route('anime.schedule') }}" class="px-3 py-2 hover:text-brand-300">Jadwal</a>
            <div x-data="{g:false}" class="relative">
                <button @click="g=!g" @click.away="g=false" class="px-3 py-2 hover:text-brand-300 inline-flex items-center gap-1">
                    Genre <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="g" x-transition class="absolute mt-2 grid grid-cols-2 gap-1 bg-surface-100 border border-white/5 p-3 rounded-xl w-72 shadow-2xl">
                    @foreach($genres as $g)
                        <a href="{{ route('genre.show', $g) }}" class="text-xs px-2 py-1 rounded hover:bg-brand-700/30">{{ $g->name }}</a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('premium.plans') }}" class="px-3 py-2 hover:text-brand-300">Premium</a>
        </nav>

        <div class="flex-1"></div>

        <div class="relative w-full max-w-xs hidden sm:block">
            <input
                type="text"
                placeholder="Cari anime / donghua..."
                x-model="query"
                @input.debounce.300ms="if(query.length>=2){loading=true;fetch('{{ route('api.search') }}?q='+encodeURIComponent(query)).then(r=>r.json()).then(d=>{results=d.results||[];loading=false;searchOpen=true})}else{searchOpen=false}"
                @focus="if(results.length) searchOpen=true"
                @click.away="searchOpen=false"
                class="w-full bg-surface-100 border border-white/5 rounded-full pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            <svg class="absolute left-3 top-2.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 110-14 7 7 0 010 14z"/></svg>
            <div x-show="searchOpen" x-transition class="absolute top-full mt-2 w-[28rem] right-0 bg-surface-100 border border-white/5 rounded-xl p-2 shadow-2xl z-50 max-h-[70vh] overflow-y-auto">
                <template x-for="r in results" :key="r.url">
                    <a :href="r.url" class="flex items-center gap-3 p-2 hover:bg-surface-200 rounded-lg">
                        <img :src="r.poster" class="w-10 h-14 object-cover rounded">
                        <div>
                            <div class="text-sm font-semibold" x-text="r.title"></div>
                            <div class="text-xs text-slate-400">
                                <span x-text="r.type"></span> · <span x-text="r.year || '-'"></span> · ⭐ <span x-text="r.rating"></span>
                            </div>
                        </div>
                    </a>
                </template>
                <div x-show="!results.length && !loading" class="text-center text-xs text-slate-400 py-3">Tidak ada hasil</div>
            </div>
        </div>

        @auth
            <div x-data="{p:false}" class="relative">
                <button @click="p=!p" @click.away="p=false" class="flex items-center gap-2 px-2 py-1 rounded-full bg-surface-100 hover:bg-surface-200">
                    <img src="{{ auth()->user()->avatarUrl() }}" class="w-8 h-8 rounded-full object-cover">
                    <span class="text-sm hidden lg:inline">{{ auth()->user()->name }}</span>
                </button>
                <div x-show="p" x-transition class="absolute right-0 mt-2 w-52 bg-surface-100 border border-white/5 rounded-xl py-2 shadow-2xl">
                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm hover:bg-surface-200">Profil</a>
                    <a href="{{ route('profile.history') }}" class="block px-4 py-2 text-sm hover:bg-surface-200">Riwayat Tonton</a>
                    <a href="{{ route('profile.bookmarks') }}" class="block px-4 py-2 text-sm hover:bg-surface-200">Bookmark</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-surface-200 text-brand-300">Admin Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">@csrf
                        <button class="w-full text-left block px-4 py-2 text-sm hover:bg-surface-200 text-red-400">Logout</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="text-sm px-4 py-2 hover:text-brand-300">Login</a>
            <a href="{{ route('register') }}" class="text-sm px-4 py-2 rounded-full bg-brand-600 hover:bg-brand-500 shadow-neon">Daftar</a>
        @endauth
    </div>

    <div x-show="open" x-transition class="md:hidden border-t border-white/5 bg-surface-100">
        <a href="{{ route('home') }}" class="block px-4 py-3 text-sm">Home</a>
        <a href="{{ route('anime.index') }}" class="block px-4 py-3 text-sm">Anime</a>
        <a href="{{ route('donghua.index') }}" class="block px-4 py-3 text-sm">Donghua</a>
        <a href="{{ route('anime.schedule') }}" class="block px-4 py-3 text-sm">Jadwal Rilis</a>
        <a href="{{ route('premium.plans') }}" class="block px-4 py-3 text-sm">Premium</a>
    </div>
</header>
