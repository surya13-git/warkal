<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @php
        $pageTitle = trim($__env->yieldContent('title', $profile->metaTitle));
        $pageDescription = trim($__env->yieldContent('description', $profile->metaDescription));
        $ogType = trim($__env->yieldContent('ogType')) ?: 'website';
        $ogImage = trim($__env->yieldContent('ogImage')) ?: ($profile->heroImageUrl() ? url($profile->heroImageUrl()) : null);
        $ogImageAlt = trim($__env->yieldContent('ogImageAlt')) ?: ($profile->heroImageAlt ?: 'Suasana '.$profile->name);
        $robots = trim($__env->yieldContent('robots'));
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    @if (! str_contains(strtolower($robots), 'noindex'))
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    <meta name="theme-color" content="#F8F3E9">

    @if ($profile->faviconUrl())
        <link rel="icon" type="image/webp" href="{{ $profile->faviconUrl() }}">
    @else
        <link rel="icon" href="/favicon.ico" sizes="any">
    @endif

    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $profile->name }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:alt" content="{{ $ogImageAlt }}">
    @endif

    <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    @if ($ogImage)
        <meta name="twitter:image" content="{{ $ogImage }}">
        <meta name="twitter:image:alt" content="{{ $ogImageAlt }}">
    @endif

    @stack('head')

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Critical styles so the bottom nav is pinned from the very first paint. --}}
    <style>
        [data-bottom-nav] {
            position: fixed;
            inset-inline: 0;
            bottom: 0;
            z-index: 40;
            border-top: 1px solid var(--color-line, #e7dccb);
            background-color: var(--color-paper, #fffdf8);
            padding-bottom: env(safe-area-inset-bottom);
            transform: translateZ(0);
        }

        @media (pointer: fine) and (min-width: 48rem) {
            [data-bottom-nav] {
                display: none;
            }
        }
    </style>
</head>
<body class="min-h-screen pb-[calc(4rem+env(safe-area-inset-bottom))] pointer-fine:md:pb-0">
    <a
        href="#main"
        class="sr-only z-50 rounded-full bg-espresso px-5 py-3 text-sm font-semibold text-cream focus:not-sr-only focus:fixed focus:left-4 focus:top-4"
    >
        Lewati ke konten
    </a>

    <x-site-header :profile="$profile" />

    <x-public-flash />

    <x-bottom-nav />

    <main id="main">
        @yield('content')
    </main>

    <x-site-footer :profile="$profile" :hours="$storeHours" :status="$storeStatus" />

    <x-structured-data :profile="$profile" :hours="$storeHours" />
</body>
</html>
