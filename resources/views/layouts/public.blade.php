<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ trim($__env->yieldContent('title', $profile->metaTitle)) }}</title>
    <meta name="description" content="{{ trim($__env->yieldContent('description', $profile->metaDescription)) }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#F8F3E9">

    @if ($profile->faviconUrl())
        <link rel="icon" type="image/webp" href="{{ $profile->faviconUrl() }}">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $profile->name }}">
    <meta property="og:title" content="{{ trim($__env->yieldContent('title', $profile->metaTitle)) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('description', $profile->metaDescription)) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen pb-[calc(4rem+env(safe-area-inset-bottom))] md:pb-0">
    <a
        href="#main"
        class="sr-only z-50 rounded-full bg-espresso px-5 py-3 text-sm font-semibold text-cream focus:not-sr-only focus:fixed focus:left-4 focus:top-4"
    >
        Lewati ke konten
    </a>

    <x-site-header :profile="$profile" />

    <main id="main">
        @yield('content')
    </main>

    <x-site-footer :profile="$profile" :hours="$storeHours" :status="$storeStatus" />

    <x-bottom-nav />
</body>
</html>
