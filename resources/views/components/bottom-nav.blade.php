@php
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home'), 'icon' => 'home'],
        ['label' => 'Menu', 'url' => route('menu.index'), 'active' => request()->routeIs('menu.*'), 'icon' => 'coffee'],
        ['label' => 'Galeri', 'url' => route('gallery'), 'active' => request()->routeIs('gallery'), 'icon' => 'image'],
        ['label' => 'Info', 'url' => route('info'), 'active' => request()->routeIs('info'), 'icon' => 'map-pin'],
    ];
@endphp

<nav
    data-bottom-nav
    class="fixed inset-x-0 bottom-0 z-40 transform-gpu border-t border-line bg-paper pb-[env(safe-area-inset-bottom)] pointer-fine:md:hidden"
    aria-label="Navigasi utama"
>
    <div class="grid grid-cols-4">
        @foreach ($links as $link)
            <a
                href="{{ $link['url'] }}"
                @if ($link['active']) aria-current="page" @endif
                class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium text-muted transition aria-[current=page]:text-terracotta-ink"
            >
                <x-icon :name="$link['icon']" class="size-[22px]" />
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</nav>
