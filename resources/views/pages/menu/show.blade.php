@extends('layouts.public')

@php
    $image = $menu->image_url;
    $imageAlt = $menu->image_alt ?: $menu->name;
    $canOrder = $menu->is_available && $storeStatus->isOpen();
@endphp

@section('title', $menu->name.' — '.$profile->name)
@section('description', $menu->short_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $menu->description), 150))
@section('ogType', 'article')

@if ($image)
    @section('ogImage', url($image))
    @section('ogImageAlt', $imageAlt)
@endif

@section('content')
    @php
        $whatsappUrl = $profile->whatsappUrl(
            $menu->is_available
                ? "Halo {$profile->name}, saya mau tanya menu {$menu->name}."
                : "Halo {$profile->name}, apakah {$menu->name} sudah tersedia lagi?"
        );
    @endphp

    <article id="menu-{{ $menu->getKey() }}" class="mx-auto max-w-[1180px] scroll-mt-24 px-5 pb-28 pt-8 md:px-8 md:pb-32 md:pt-12">
        <a
            href="{{ route('menu.index', ['kategori' => $menu->category->slug]) }}"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-espresso-soft transition hover:text-espresso"
        >
            <x-icon name="chevron-left" class="size-4" />
            Menu {{ $menu->category->name }}
        </a>

        <x-order-closed-notice :status="$storeStatus" class="mt-5" />

        <div class="mt-6 grid gap-8 md:grid-cols-12 md:gap-12">
            <div class="md:col-span-7">
                <div class="relative aspect-square overflow-hidden rounded-2xl bg-line/60">
                    @if ($image)
                        <img
                            src="{{ $image }}"
                            srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($menu->image_path) }}"
                            sizes="(min-width: 1180px) 688px, (min-width: 768px) 58vw, 100vw"
                            width="640"
                            height="640"
                            alt="{{ $menu->image_alt ?: $menu->name }}"
                            class="h-full w-full object-cover"
                            fetchpriority="high"
                        >
                    @else
                        <div class="grid h-full w-full place-items-center bg-[linear-gradient(135deg,#efe6d6,#f8f3e9)] text-muted/70">
                            <x-icon name="coffee" class="size-16" />
                        </div>
                    @endif

                    @if ($menu->is_featured)
                        <span class="absolute left-4 top-4 rounded-badge bg-terracotta px-2.5 py-1.5 text-[11px] font-semibold leading-none text-white">
                            Best Seller
                        </span>
                    @endif
                </div>
            </div>

            <div class="md:col-span-5 md:pt-4">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">
                    {{ $menu->category->name }}
                </p>

                <h1 class="mt-2 font-display text-[clamp(2.25rem,6vw,3.5rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
                    {{ $menu->name }}
                </h1>

                <p class="mt-3 text-xl font-semibold tabular-nums text-terracotta-ink">
                    {{ $menu->formatted_price }}
                </p>

                @if ($menu->short_description)
                    <p class="mt-5 text-[0.95rem] font-medium leading-relaxed text-espresso">
                        {{ $menu->short_description }}
                    </p>
                @endif

                @if ($menu->description)
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-espresso-soft">
                        {{ $menu->description }}
                    </p>
                @endif

                <p class="mt-6 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold {{ $menu->is_available ? 'bg-leaf/10 text-leaf' : 'bg-amber/10 text-amber' }}">
                    <span class="size-1.5 rounded-full {{ $menu->is_available ? 'bg-leaf' : 'bg-amber' }}" aria-hidden="true"></span>
                    {{ $menu->is_available ? 'Tersedia' : 'Sedang habis' }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('cart.store', $menu) }}" class="flex flex-wrap items-center gap-3">
                        @csrf

                        <div class="flex h-12 items-center rounded-full border border-espresso/25 bg-paper focus-within:border-espresso/60">
                            <label for="menu-quantity" class="sr-only">Jumlah {{ $menu->name }}</label>
                            <input
                                id="menu-quantity"
                                type="number"
                                name="quantity"
                                value="{{ old('quantity', 1) }}"
                                min="1"
                                max="20"
                                inputmode="numeric"
                                @disabled(! $canOrder)
                                class="h-full w-16 rounded-full bg-transparent pl-4 text-sm font-semibold tabular-nums text-espresso focus:outline-none disabled:cursor-not-allowed disabled:text-muted"
                            >
                        </div>

                        <button
                            type="submit"
                            @disabled(! $canOrder)
                            class="inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink disabled:cursor-not-allowed disabled:bg-line disabled:text-muted"
                        >
                            <x-icon name="plus" class="size-4" />
                            {{ $menu->is_available ? 'Tambah ke keranjang' : 'Sedang habis' }}
                        </button>
                    </form>
                </div>

                <div class="mt-3 flex flex-wrap gap-3">
                    @if ($whatsappUrl)
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex min-h-12 items-center gap-2 rounded-full border border-espresso/25 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
                        >
                            <x-icon name="whatsapp" class="size-4" />
                            {{ $menu->is_available ? 'Tanya lewat WhatsApp' : 'Tanya ketersediaan' }}
                        </a>
                    @else
                        <a
                            href="{{ route('info') }}"
                            class="inline-flex min-h-12 items-center gap-2 rounded-full border border-espresso/25 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
                        >
                            Lihat info kontak
                            <x-icon name="arrow-right" class="size-4" />
                        </a>
                    @endif

                    <a
                        href="{{ route('menu.index') }}"
                        class="inline-flex min-h-12 items-center gap-2 rounded-full border border-espresso/25 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
                    >
                        Kembali ke menu
                    </a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-16 border-t border-line pt-10">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-display text-[1.75rem] leading-tight text-espresso">
                        Menu lain di {{ $menu->category->name }}
                    </h2>
                    <a
                        href="{{ route('menu.index', ['kategori' => $menu->category->slug]) }}"
                        class="text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline"
                    >
                        Semua
                    </a>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-3 md:gap-x-6">
                    @foreach ($related as $relatedMenu)
                        <x-menu-card :menu="$relatedMenu" :cart-enabled="$storeStatus->isOpen()" />
                    @endforeach
                </div>
            </section>
        @endif
    </article>

    <x-cart-bar :count="$cartCount" :subtotal="$cartSubtotal" />
@endsection
