<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Masuk Admin') — {{ config('app.name') }}</title>
    <meta name="theme-color" content="#F8F3E9">

    <x-favicon-links />

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-espresso antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1fr_1.1fr]">
        <aside class="relative hidden overflow-hidden bg-espresso text-cream lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="absolute inset-0 opacity-30 [background-image:repeating-linear-gradient(115deg,transparent_0,transparent_38px,rgba(248,243,233,0.06)_38px,rgba(248,243,233,0.06)_39px)]"></div>
            <div class="absolute -right-24 top-1/3 size-80 rounded-full bg-terracotta/25 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative inline-flex items-center gap-2 text-sm font-medium text-cream/70 transition hover:text-cream">
                &larr; Kembali ke website
            </a>

            <div class="relative">
                <p class="font-display text-5xl leading-none tracking-[-0.02em]">{{ config('app.name') }}</p>
                <p class="mt-4 max-w-[30ch] text-sm leading-relaxed text-cream/65">
                    Panel admin untuk mengelola menu, foto, jam buka, dan profil kedai.
                </p>
            </div>

            <p class="relative text-xs text-cream/40">Majenang, Cilacap — Jawa Tengah</p>
        </aside>

        <main class="flex items-center justify-center px-5 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-muted transition hover:text-espresso lg:hidden">
                    &larr; Kembali ke website
                </a>

                <p class="font-display text-2xl leading-none lg:hidden">{{ config('app.name') }}</p>

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
