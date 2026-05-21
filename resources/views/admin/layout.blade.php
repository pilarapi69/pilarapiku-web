<!doctype html>
<html lang="id" class="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Admin Panel' }} - {{ $siteSettings['site_name'] ?? 'AnimeStream' }}</title>
<script src="https://cdn.tailwindcss.com?plugins=line-clamp,forms,typography"></script>
<script>tailwind.config = {darkMode:'class', theme: {extend: {colors: {brand:{300:'#c4b5fd',400:'#a78bfa',500:'#8b5cf6',600:'#7c3aed',700:'#6d28d9'}, surface:{50:'#0f0f23',100:'#141430',200:'#1c1c3d',300:'#242449'}}}}}</script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<style>
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#0a0a17;color:#e2e8f0}
.admin-link.active{background:linear-gradient(135deg,rgba(124,58,237,.25),rgba(217,70,239,.15));color:#fff;border-left:3px solid #a78bfa}
</style>
</head>
<body class="min-h-screen flex">
<aside class="w-64 bg-surface-50 border-r border-white/5 min-h-screen sticky top-0 hidden md:flex flex-col">
    <div class="px-6 py-5 border-b border-white/5">
        <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-xl bg-gradient-to-r from-brand-300 to-fuchsia-300 bg-clip-text text-transparent">{{ $siteSettings['site_name'] ?? 'AnimeStream' }}</a>
        <p class="text-xs text-slate-400">Admin Panel</p>
    </div>
    <nav class="flex-1 px-2 py-4 space-y-1 text-sm">
        @php $r = Route::currentRouteName(); @endphp
        <a href="{{ route('admin.dashboard') }}" class="admin-link block px-4 py-2 rounded {{ $r == 'admin.dashboard' ? 'active' : '' }} hover:bg-white/5">📊 Dashboard</a>
        <a href="{{ route('admin.anime.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.anime.') ? 'active' : '' }} hover:bg-white/5">🎬 Anime Manager</a>
        <a href="{{ route('admin.import.index') }}" class="admin-link block px-4 py-2 rounded {{ $r == 'admin.import.index' ? 'active' : '' }} hover:bg-white/5">📥 Import (Jikan)</a>
        <a href="{{ route('admin.users.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.users.') ? 'active' : '' }} hover:bg-white/5">👥 Users</a>
        <a href="{{ route('admin.comments.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.comments.') ? 'active' : '' }} hover:bg-white/5">💬 Comments</a>
        <a href="{{ route('admin.genres.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.genres.') ? 'active' : '' }} hover:bg-white/5">🏷️ Genres</a>
        <a href="{{ route('admin.studios.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.studios.') ? 'active' : '' }} hover:bg-white/5">🏢 Studios</a>
        <a href="{{ route('admin.sliders.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.sliders.') ? 'active' : '' }} hover:bg-white/5">🖼️ Sliders</a>
        <a href="{{ route('admin.ads.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.ads.') ? 'active' : '' }} hover:bg-white/5">📢 Ads Manager</a>
        <a href="{{ route('admin.plans.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.plans.') ? 'active' : '' }} hover:bg-white/5">💎 Plans</a>
        <a href="{{ route('admin.coupons.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.coupons.') ? 'active' : '' }} hover:bg-white/5">🎟️ Coupons</a>
        <a href="{{ route('admin.transactions.index') }}" class="admin-link block px-4 py-2 rounded {{ $r == 'admin.transactions.index' ? 'active' : '' }} hover:bg-white/5">💳 Transactions</a>
        <a href="{{ route('admin.settings.index') }}" class="admin-link block px-4 py-2 rounded {{ str_starts_with($r, 'admin.settings.') ? 'active' : '' }} hover:bg-white/5">⚙️ Settings</a>
        <a href="{{ route('home') }}" class="admin-link block px-4 py-2 rounded hover:bg-white/5">🔗 Lihat Website</a>
    </nav>
    <div class="p-4 border-t border-white/5">
        <form action="{{ route('logout') }}" method="POST">@csrf
            <button class="w-full text-left text-sm text-red-400 px-2 py-1 hover:bg-white/5 rounded">Logout</button>
        </form>
    </div>
</aside>
<main class="flex-1 p-4 md:p-8 max-w-full">
    <header class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">{{ $title ?? 'Admin' }}</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400 hidden md:inline">{{ auth()->user()->name }}</span>
            <img src="{{ auth()->user()->avatarUrl() }}" class="w-9 h-9 rounded-full">
        </div>
    </header>

    @if(session('success'))
        <div class="mb-4 bg-emerald-900/30 border border-emerald-700/30 text-emerald-200 p-3 rounded">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="mb-4 bg-amber-900/30 border border-amber-700/30 text-amber-200 p-3 rounded">{{ session('warning') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 bg-red-900/30 border border-red-700/30 text-red-200 p-3 rounded">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif

    {{ $slot ?? '' }}
    @yield('content')
</main>
</body>
</html>
