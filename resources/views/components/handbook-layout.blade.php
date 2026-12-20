@props([
    'title' => "Team Lead Josh's Guidelines for Retail Customers",
    'description' => 'Standard Operating Procedures // Official Compliance Handbook for Retail Customers.',
    'image' => asset('storage/rules/rule-001.jpg'),
    'url' => url()->current(),
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @php
        $defaultDescription = "Team Lead Josh's Rules are the ones that don't really exist, but seem like they must, to explain what we're seeing in the picture.";
    @endphp

    <link rel="alternate" type="application/rss+xml" title="Team Lead Josh's Guidelines RSS Feed" href="{{ route('feed') }}" />
    <meta name="description" content="@yield('meta_description', $defaultDescription)">
    <meta property="og:description" content="@yield('og_description', $defaultDescription)">
    <meta name="twitter:description" content="@yield('twitter_description', $defaultDescription)">

    <!-- OpenGraph / Facebook / iMessage / Discord -->
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Team Lead Josh's Guidelines">
    <meta property="og:url" content="{{ $url }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $image }}">

    <!-- Twitter / X Large Preview Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(app()->isProduction() && config('services.matomo.url') && config('services.matomo.site_id'))
    <!-- Matomo -->
    <script>
        var _paq = window._paq = window._paq || [];
        /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
        _paq.push(['trackPageView']);
        _paq.push(['enableLinkTracking']);
        (function() {
            var u = "{{ rtrim(config('services.matomo.url'), '/') }}/";
            _paq.push(['setTrackerUrl', u + 'matomo.php']);
            _paq.push(['setSiteId', '{{ config('services.matomo.site_id') }}']);
            var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
            g.async = true;
            g.src = u + 'matomo.js';
            s.parentNode.insertBefore(g, s);
        })();
    </script>
    <!-- End Matomo Code -->
@endif
</head>
<body class="bg-slate-100 text-slate-900 antialiased min-h-screen flex flex-col">
    <header class="bg-slate-900 text-white border-b-4 border-amber-400">
        <div class="max-w-3xl mx-auto px-4 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
           <a href="{{ route('rules.index') }}" class="flex items-center gap-4 group">
                {{-- Official Compliance Clipboard Seal --}}
                <svg width="48" height="48" class="w-12 h-12 shrink-0 rounded-xl shadow-sm group-hover:scale-105 transition" viewBox="0 0 64 64" aria-hidden="true">
                    <rect width="64" height="64" rx="14" fill="#1e293b" />
                    <rect x="17" y="16" width="30" height="37" rx="4" fill="#0f172a" stroke="#fbbf24" stroke-width="3"/>
                    <rect x="24" y="11" width="16" height="8" rx="2" fill="#fbbf24"/>
                    <path d="M24 36l5 5 11-12" fill="none" stroke="#fbbf24" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

                <div>
                    <p class="text-xs font-mono uppercase tracking-widest text-amber-400">
                        Standard Operating Procedures // Public Notice
                    </p>
                    @if(request()->is('/'))
                        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1 group-hover:text-amber-300 transition">
                            Team Lead Josh's Guidelines for Retail Customers
                        </h1>
                    @else
                        <p class="text-2xl sm:text-3xl font-bold tracking-tight mt-1 group-hover:text-amber-300 transition">
                            Team Lead Josh's Guidelines for Retail Customers
                        </p>
                    @endif
                </div>
            </a>
            </div>

            <nav class="flex items-center gap-4 text-sm shrink-0">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-slate-300 hover:text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white">Log in</a>
                    <a href="{{ route('register') }}" class="bg-amber-400 text-slate-950 font-semibold px-3 py-1.5 rounded hover:bg-amber-300">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if(request()->is('/'))
        <div class="max-w-3xl mx-auto px-4 pt-3 pb-1 text-center">
            <p class="text-sm sm:text-base text-slate-600 italic leading-relaxed">
                Rules that don't really exist,<br class="hidden sm:inline">
                but seem like they must, to explain what we're seeing in the picture.
            </p>
        </div>
    @endif

    <main class="max-w-3xl w-full mx-auto px-4 {{ request()->is('/') ? 'pt-3 pb-10' : 'py-10' }} flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs font-mono text-slate-500">
        &copy; 2026 Team Lead Josh // OFFICIAL COMPLIANCE HANDBOOK // BUILT WITH LARAVEL &amp; TAILWIND CSS
        <div class="mt-3 flex justify-center gap-4 text-xs font-mono">
            <a href="{{ url('/about') }}" class="underline hover:text-slate-900">About &amp; Stack</a>
            <span>•</span>
            <a href="https://github.com/DigitalPickaxeGithub/teamleadrules" target="_blank" rel="noopener noreferrer" class="underline hover:text-slate-900">GitHub</a>
            <span>•</span>
            <a href="https://linkedin.com/in/josh-malik-196b5a3/" target="_blank" rel="noopener noreferrer" class="underline hover:text-slate-900">LinkedIn</a>
            <span>&bull;</span>

            <a href="{{ route('feed') }}"
            class="inline-flex items-center gap-1 hover:text-amber-400 transition-colors"
            title="Subscribe via RSS">
                <svg class="w-3.5 h-3.5 text-amber-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <circle cx="6.18" cy="17.82" r="2.18" />
                    <path d="M4 4.44v2.83c7.03 0 12.73 5.7 12.73 12.73h2.83c0-8.59-6.97-15.56-15.56-15.56zm0 5.66v2.83c3.9 0 7.07 3.17 7.07 7.07h2.83c0-5.47-4.43-9.9-9.9-9.9z" />
                </svg>
                <span>RSS</span>
            </a>

        </div>
    </footer>
    </body>
</html>