<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="dark light">
    <meta name="theme-color" content="#0b0d10">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Zero-flash theme bootstrap -->
    <script>
        (function () {
            var d = document.documentElement, q = new URLSearchParams(location.search), t;
            try { t = localStorage.getItem('ms-theme'); } catch (e) {}
            t = q.get('theme') || t || d.getAttribute('data-theme') || 'dark';
            d.setAttribute('data-theme', t === 'light' ? 'light' : 'dark');
            if (!matchMedia('(prefers-reduced-motion: reduce)').matches) d.classList.add('js-reveal');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300..700&family=JetBrains+Mono:wght@400;500&display=swap">

    <title>@yield('title', 'MarbleSequence | AI Model API & Inference Gateway Control Plane')</title>
    <meta name="description" content="@yield('description', 'MarbleSequence centralizes AI model registries, API endpoint configurations, API key records, inference request history, and usage analytics built on Laravel and SQL.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (config('services.turnstile.enabled') && request()->routeIs('contact'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body id="top" class="min-h-screen flex flex-col">
    <a href="#main" class="sr-only z-[100] rounded-lg bg-accent px-4 py-2 text-on-accent focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>

    @include('partials.header')

    <main id="main" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cookie-notice')
    @include('partials.chatbot')
</body>
</html>
