<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php
            $defaultDescription = "Team Lead Josh's Rules are the ones that don't really exist, but seem like they must, to explain what we're seeing in the picture.";
        @endphp

        <meta name="description" content="@yield('meta_description', $defaultDescription)">
        <meta property="og:description" content="@yield('og_description', $defaultDescription)">
        <meta name="twitter:description" content="@yield('twitter_description', $defaultDescription)">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
		@if(app()->isProduction() && config('services.matomo.url') && config('services.matomo.site_id'))
    		<!-- Matomo -->
<script>
  var _paq = window._paq = window._paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="//tms.joshmalik.com/";
    _paq.push(['setTrackerUrl', u+'matomo.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<script>
function trackCarouselMove(direction, targetRule) {
    if (typeof window._paq === 'undefined') {
        return;
    }

    const label = targetRule ? String(targetRule).trim() : 'unknown';
    const numericRule = parseInt(label.replace(/\D/g, ''), 10);
    const eventArgs = ['trackEvent', 'Carousel', direction, label];

    if (!Number.isNaN(numericRule)) {
        eventArgs.push(numericRule);
    }

    window._paq.push(eventArgs);
}
</script>
<!-- End Matomo Code -->
		@endif
	</head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
