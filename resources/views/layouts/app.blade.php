<!doctype html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $settings = $siteSettings ?? [];
        $siteName = $settings['site_name'] ?? config('app.name', 'AnimeStream');
        $siteTagline = $settings['site_tagline'] ?? 'Streaming Anime & Donghua Sub Indo';
        $themeColor = $settings['theme_color'] ?? '#7c3aed';
        $favicon = !empty($settings['site_favicon']) ? asset('storage/' . $settings['site_favicon']) : asset('favicon.ico');
        $logo = !empty($settings['site_logo']) ? asset('storage/' . $settings['site_logo']) : null;
        $description = $metaDescription ?? ($settings['site_description'] ?? $siteTagline);
        $keywords = $metaKeywords ?? ($settings['site_keywords'] ?? 'anime,donghua,streaming,sub indo,nonton');
        $title = ($pageTitle ?? $siteName) . ' - ' . $siteName;
    @endphp

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="theme-color" content="{{ $themeColor }}">
    <link rel="icon" href="{{ $favicon }}">
    <link rel="manifest" href="{{ url('/manifest.webmanifest') }}">

    {{-- OpenGraph --}}
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:image" content="{{ $ogImage ?? ($logo ?? asset('images/og-default.svg')) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @stack('schema')

    {{-- Tailwind CSS (CDN) - shared hosting friendly, no build step required --}}
    <script src="https://cdn.tailwindcss.com?plugins=line-clamp,aspect-ratio,typography"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#f5f3ff', 100: '#ede9fe', 200: '#ddd6fe', 300: '#c4b5fd',
                            400: '#a78bfa', 500: '#8b5cf6', 600: '#7c3aed', 700: '#6d28d9',
                            800: '#5b21b6', 900: '#4c1d95'
                        },
                        surface: {
                            0:   '#0a0a17',
                            50:  '#0f0f23',
                            100: '#141430',
                            200: '#1c1c3d',
                            300: '#242449',
                            400: '#2d2d56'
                        },
                    },
                    boxShadow: {
                        'neon': '0 0 0 1px rgba(167,139,250,.35), 0 8px 30px rgba(124,58,237,.35)'
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @if(($siteAds['custom_script'] ?? null) && $siteAds['custom_script']->isCurrentlyActive())
        {!! $siteAds['custom_script']->content !!}
    @endif

    @stack('head')
</head>
<body class="bg-surface-50 text-slate-100 antialiased min-h-screen font-sans">
    @include('partials.navbar')

    @if (session('success'))
        <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false, 3500)" class="fixed top-20 right-4 z-50 bg-emerald-600/90 backdrop-blur px-4 py-2 rounded-lg shadow-neon">
            {{ session('success') }}
        </div>
    @endif
    @if (session('warning'))
        <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false, 5000)" class="fixed top-20 right-4 z-50 bg-amber-600/90 backdrop-blur px-4 py-2 rounded-lg shadow-neon">
            {{ session('warning') }}
        </div>
    @endif

    @if(($siteAds['header_top'] ?? null) && $siteAds['header_top']->isCurrentlyActive())
        <div class="bg-surface-100 border-b border-surface-200">
            <div class="mx-auto max-w-7xl px-4 py-2 text-center text-sm">{!! $siteAds['header_top']->content !!}</div>
        </div>
    @endif

    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    @include('partials.footer')

    {{-- jQuery (small usage in player + ajax helpers) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        window.csrf = '{{ csrf_token() }}';
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': window.csrf, 'X-Requested-With': 'XMLHttpRequest' } });

        // Register service worker for PWA
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(()=>{}));
        }
    </script>

    @if(($siteAds['popunder'] ?? null) && $siteAds['popunder']->isCurrentlyActive())
        {!! $siteAds['popunder']->content !!}
    @endif

    @stack('scripts')
</body>
</html>
