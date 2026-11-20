@props(['profile'])

@php
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Menu', 'url' => route('menu.index'), 'active' => request()->routeIs('menu.*')],
        ['label' => 'Galeri', 'url' => route('gallery'), 'active' => request()->routeIs('gallery')],
        ['label' => 'Info', 'url' => route('info'), 'active' => request()->routeIs('info')],
    ];

    $whatsappUrl = $profile->whatsappUrl();
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-cream/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-[1180px] items-center justify-between gap-6 px-5 md:h-[72px] md:px-8">
        <a
            href="{{ route('home') }}"
            class="flex items-center gap-2.5 rounded-sm focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-espresso"
            aria-label="{{ $profile->name }} — beranda"
        >
            @if ($profile->logoUrl())
                <img src="{{ $profile->logoUrl() }}" alt="" class="h-8 w-auto" width="32" height="32">
            @endif
            <span class="font-display text-xl leading-none tracking-[-0.01em] text-espresso md:text-2xl" translate="no">
                {{ $profile->name }}
            </span>
        </a>

        <nav class="hidden items-center gap-7 md:flex" aria-label="Navigasi utama">
            @foreach ($links as $link)
                <a
                    href="{{ $link['url'] }}"
                    @if ($link['active']) aria-current="page" @endif
                    class="border-b-2 border-transparent pb-0.5 text-sm font-medium text-espresso-soft transition hover:text-espresso aria-[current=page]:border-terracotta aria-[current=page]:text-espresso"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @if ($whatsappUrl)
                <a
                    href="{{ $whatsappUrl }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex min-h-11 items-center gap-2 rounded-full border border-espresso/25 px-4 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
                >
                    <x-icon name="whatsapp" class="size-4" />
                    <span class="hidden sm:inline">WhatsApp</span>
                    <span class="sr-only sm:hidden">WhatsApp</span>
                </a>
            @endif
        </div>
    </div>
</header>
