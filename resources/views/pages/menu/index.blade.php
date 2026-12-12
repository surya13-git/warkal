@extends('layouts.public')

@section('title', 'Menu — '.$profile->name)
@section('description', 'Daftar menu kopi, minuman non-kopi, dan camilan di '.$profile->name.' Majenang.')

@section('content')
    <section class="border-b border-line bg-cream">
        <div class="mx-auto max-w-[1180px] px-5 pb-8 pt-10 md:px-8 md:pb-10 md:pt-14">
            <h1 class="font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
                Menu
            </h1>
            <p class="mt-2 max-w-[46ch] text-[0.95rem] leading-relaxed text-espresso-soft">
                Pilih menu, atur jumlahnya, lalu checkout lewat WhatsApp. Bisa diantar atau diambil di kedai.
            </p>

            <form method="GET" action="{{ route('menu.index') }}" role="search" class="relative mt-6 max-w-xl">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
                @endif

                <label for="menu-search" class="sr-only">Cari menu</label>
                <x-icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-muted" />
                <input
                    id="menu-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kopi, camilan..."
                    autocomplete="off"
                    class="h-12 w-full rounded-input border border-line bg-paper pl-11 pr-4 text-sm text-espresso placeholder:text-muted/80 focus:border-espresso/40 focus:ring-2 focus:ring-espresso/15"
                >
            </form>

            <nav class="mt-5 flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" aria-label="Kategori menu">
                <a
                    href="{{ route('menu.index', array_filter(['q' => $search])) }}"
                    @if (! $activeCategory) aria-current="page" @endif
                    @class([
                        'shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition',
                        'bg-terracotta text-white' => ! $activeCategory,
                        'border border-line bg-paper text-espresso/80 hover:border-espresso/30' => $activeCategory,
                    ])
                >
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a
                        href="{{ route('menu.index', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                        @if ($activeCategory?->is($category)) aria-current="page" @endif
                        @class([
                            'shrink-0 rounded-full px-4 py-2 text-sm font-semibold transition',
                            'bg-terracotta text-white' => $activeCategory?->is($category),
                            'border border-line bg-paper text-espresso/80 hover:border-espresso/30' => ! $activeCategory?->is($category),
                        ])
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-5 pb-28 pt-10 md:px-8 md:pb-32 md:pt-14">
        <x-order-closed-notice :status="$storeStatus" class="mb-6" />

        @if ($search !== '' || $activeCategory)
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-espresso-soft">
                    {{ $menus->total() }} menu
                    @if ($search !== '')
                        untuk “{{ $search }}”
                    @endif
                    @if ($activeCategory)
                        di {{ $activeCategory->name }}
                    @endif
                </p>

                <a href="{{ route('menu.index') }}" class="text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline">
                    Reset filter
                </a>
            </div>
        @endif

        @if ($menus->isEmpty())
            <div class="rounded-card border border-line bg-paper px-6 py-14 text-center">
                <p class="font-display text-2xl text-espresso">
                    {{ $search !== '' ? 'Menu tidak ditemukan.' : 'Belum ada menu di kategori ini.' }}
                </p>
                <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                    {{ $search !== ''
                        ? 'Coba kata lain, atau lihat semua menu yang tersedia.'
                        : 'Coba lihat kategori lain atau kembali ke seluruh menu.' }}
                </p>
                <a
                    href="{{ route('menu.index') }}"
                    class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                >
                    Lihat semua menu
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        @else
            <div class="grid grid-cols-2 gap-x-4 gap-y-9 md:grid-cols-3 md:gap-x-6 md:gap-y-12">
                @foreach ($menus as $menu)
                    <x-menu-card :menu="$menu" :cart-enabled="$storeStatus->isOpen()" />
                @endforeach
            </div>

            <div class="mt-12">
                {{ $menus->links() }}
            </div>
        @endif
    </section>

    <x-cart-bar :count="$cartCount" :subtotal="$cartSubtotal" />
@endsection
