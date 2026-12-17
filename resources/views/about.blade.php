<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About & Source — Team Lead Josh's Guidelines for Retail Customers</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if(app()->isProduction() && config('services.matomo.url') && config('services.matomo.site_id'))
        <!-- Matomo -->
        <script>
            var _paq = window._paq = window._paq || [];
            _paq.push(['trackPageView']);
            _paq.push(['enableLinkTracking']);
            (function() {
                var u = "{{ rtrim(config('services.matomo.url'), '/') }}/";
                _paq.push(['setTrackerUrl', u + 'matomo.php']);
                _paq.push(['setSiteId', '{{ config('services.matomo.site_id') }}']);
                var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
                g.async = true; g.src = u + 'matomo.js'; s.parentNode.insertBefore(g, s);
            })();
        </script>
        <!-- End Matomo Code -->
    @endif
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col justify-between">

    <main class="max-w-3xl mx-auto px-4 py-12 w-full">
        <!-- Back Link -->
        <div class="mb-8">
            <a href="{{ route('rules.index') }}" class="inline-flex items-center text-sm font-mono text-amber-400 hover:text-amber-300 transition">
                ← Return to Compliance Handbook
            </a>
        </div>

        <!-- Header -->
        <header class="border-b border-slate-800 pb-6 mb-8">
            <p class="text-xs font-mono uppercase tracking-widest text-amber-400 mb-2">
                Addendum // System Documentation & Creator Profile
            </p>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">
                About This Handbook
            </h1>
        </header>

        <!-- Backstory -->
        <section class="space-y-4 text-slate-300 leading-relaxed mb-10">
            <p>
                <strong class="text-white">Team Lead Josh's Guidelines for Retail Customers</strong> is a satirical standard operating procedure (SOP) manual and field-evidence archive documenting the unwritten realities of the retail floor - from abandoned perishables in non-refrigerated aisles to rogue shopping carts.
            </p>
            <p>
                Built as a full-stack portfolio project by <strong class="text-white">Josh Malik</strong>, the site pairs deadpan corporate policy prose with clean MVC architecture, interactive Alpine.js components, and self-hosted analytics.
            </p>
        </section>

        <!-- Action Buttons: GitHub & LinkedIn -->
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-12">
            <a href="https://github.com/DigitalPickaxeGithub/teamleadrules"
               target="_blank"
               rel="noopener noreferrer"
               class="flex items-center justify-between p-4 rounded-lg border border-slate-700 bg-slate-900 hover:border-amber-400/60 hover:bg-slate-800/80 transition group">
                <div>
                    <span class="block text-xs font-mono uppercase tracking-wider text-slate-400">Source Code</span>
                    <span class="text-base font-semibold text-white group-hover:text-amber-300">View Repository on GitHub</span>
                </div>
                <span class="text-slate-400 group-hover:text-amber-300 font-mono text-lg">↗</span>
            </a>

            <a href="https://www.linkedin.com/in/josh-malik-196b5a3/"
               target="_blank"
               rel="noopener noreferrer"
               class="flex items-center justify-between p-4 rounded-lg border border-slate-700 bg-slate-900 hover:border-sky-400/60 hover:bg-slate-800/80 transition group">
                <div>
                    <span class="block text-xs font-mono uppercase tracking-wider text-slate-400">Professional Profile</span>
                    <span class="text-base font-semibold text-white group-hover:text-sky-300">Connect on LinkedIn</span>
                </div>
                <span class="text-slate-400 group-hover:text-sky-300 font-mono text-lg">↗</span>
            </a>
        </section>

        <!-- Tech Stack Box -->
        <section class="rounded-lg border border-slate-800 bg-slate-900/60 p-6">
            <h2 class="text-sm font-mono uppercase tracking-wider text-amber-400 mb-4">
                Technical Architecture & Stack
            </h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div>
                    <dt class="font-semibold text-white">Backend & Auth</dt>
                    <dd class="text-slate-400">PHP 8.4, Laravel 13, MySQL 8.0, Laravel Breeze</dd>
                </div>
                <div>
                    <dt class="font-semibold text-white">Frontend & UI</dt>
                    <dd class="text-slate-400">Blade Components, Tailwind CSS, Alpine.js, Vite</dd>
                </div>
                <div>
                    <dt class="font-semibold text-white">Infrastructure</dt>
                    <dd class="text-slate-400">Ubuntu VPS, Apache2 + PHP-FPM, Docker, Nginx Proxy Manager</dd>
                </div>
                <div>
                    <dt class="font-semibold text-white">Analytics</dt>
                    <dd class="text-slate-400">Self-hosted Matomo (first-party privacy-focused tracking)</dd>
                </div>
            </dl>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-900 py-6 text-center text-xs font-mono text-slate-500">
        © {{ date('Y') }} Team Lead Josh // OFFICIAL COMPLIANCE HANDBOOK // BUILT WITH LARAVEL & TAILWIND CSS
        <div class="mt-3 flex justify-center gap-4 text-xs font-mono">
            <a href="https://github.com/DigitalPickaxeGithub/teamleadrules" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">GitHub</a>
            <span>•</span>
            <a href="https://www.linkedin.com/in/josh-malik-196b5a3/" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">LinkedIn</a>
        </div>   

    </footer>

</body>
</html>