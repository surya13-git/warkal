<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <meta name="theme-color" content="#F8F3E9">

    <x-favicon-links />

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream text-espresso antialiased">
    <a
        href="#admin-main"
        class="sr-only z-50 rounded-full bg-espresso px-5 py-3 text-sm font-semibold text-cream focus:not-sr-only focus:fixed focus:left-4 focus:top-4"
    >
        Lewati ke konten
    </a>

    <div class="lg:grid lg:min-h-screen lg:grid-cols-[264px_1fr]">
        <aside class="border-b border-line bg-paper lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col lg:border-b-0 lg:border-r">
            <div class="flex h-16 items-center justify-between gap-4 px-5 lg:h-auto lg:flex-col lg:items-stretch lg:gap-8 lg:px-6 lg:py-7">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-xl leading-none tracking-[-0.01em]">
                    {{ config('app.name') }}
                    <span class="ml-1 align-middle text-[10px] font-sans font-semibold uppercase tracking-[0.16em] text-muted">Admin</span>
                </a>

                <div class="flex items-center gap-2 lg:hidden">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-10 items-center rounded-full border border-espresso/20 px-3 text-xs font-semibold text-espresso transition hover:border-espresso/50"
                    >
                        Lihat website
                    </a>
                </div>
            </div>

            <nav class="hidden px-3 pb-6 lg:block" aria-label="Navigasi admin">
                @include('admin.partials.nav')
            </nav>

            <div class="hidden px-6 pb-7 lg:mt-auto lg:block">
                <div class="rounded-card border border-line bg-cream/70 p-4">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-muted">{{ auth()->user()->email }}</p>

                    <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex min-h-10 w-full items-center justify-center rounded-full border border-espresso/20 px-3 text-xs font-semibold text-espresso transition hover:border-espresso/50 hover:bg-paper"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen flex-col">
            <header class="sticky top-0 z-30 border-b border-line bg-cream/90 backdrop-blur lg:hidden">
                <div class="flex h-14 items-center justify-between gap-3 px-5">
                    <p class="text-sm font-semibold">@yield('heading', 'Dashboard')</p>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-muted underline underline-offset-4">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <details class="group border-b border-line bg-paper lg:hidden">
                <summary class="flex min-h-12 cursor-pointer list-none items-center gap-3 px-5 text-sm font-semibold text-espresso">
                    <x-icon name="menu" class="size-5" />
                    <span>Menu</span>
                </summary>
                <nav class="px-3 pb-4" aria-label="Navigasi admin mobile">
                    @include('admin.partials.nav')
                </nav>
            </details>

            <main id="admin-main" class="flex-1 px-5 py-8 sm:px-8 lg:px-10 lg:py-10">
                <div class="mx-auto w-full max-w-5xl">
                    <div class="mb-6 hidden items-end justify-between gap-4 lg:flex">
                        <div>
                            <h1 class="font-display text-3xl leading-tight tracking-[-0.01em]">@yield('heading', 'Dashboard')</h1>
                            @hasSection('subheading')
                                <p class="mt-1 text-sm text-espresso-soft">@yield('subheading')</p>
                            @endif
                        </div>

                        @hasSection('actions')
                            <div class="flex flex-wrap gap-2">@yield('actions')</div>
                        @endif
                    </div>

                    @if (session('status'))
                        <div class="mb-6 rounded-card border border-leaf/25 bg-leaf/10 px-4 py-3 text-sm font-medium text-leaf" role="status" aria-live="polite">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-6 rounded-card border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta-ink" role="alert">
                            <p class="font-semibold">Ada yang perlu diperiksa.</p>
                            <ul class="mt-1 list-inside list-disc space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
