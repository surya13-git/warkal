@extends('layouts.public')

@use('App\Services\StoreStatusService')
@use('App\Support\Rupiah')

@section('title', 'Keranjang — '.$profile->name)
@section('description', 'Keranjang pesanan '.$profile->name.'.')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="mx-auto max-w-[1180px] px-5 py-10 md:px-8 md:py-14">
        <h1 class="font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
            Keranjang
        </h1>
        <p class="mt-2 max-w-[46ch] text-[0.95rem] leading-relaxed text-espresso-soft">
            Periksa pesananmu, lalu lanjut ke checkout WhatsApp. Pembayaran dilakukan saat pesanan diterima atau diambil.
        </p>

        <x-order-closed-notice :status="$storeStatus" class="mt-6" />

        @if ($items->isEmpty())
            <div class="mt-8 rounded-card border border-line bg-paper px-6 py-14 text-center">
                <span class="mx-auto grid size-14 place-items-center rounded-full bg-cream text-terracotta-ink">
                    <x-icon name="cart" class="size-6" />
                </span>
                <p class="mt-4 font-display text-2xl text-espresso">Keranjang masih kosong.</p>
                <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                    Pilih menu favoritmu dulu, lalu kembali ke sini untuk checkout.
                </p>
                <a
                    href="{{ route('menu.index') }}"
                    class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                >
                    Lihat menu
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>
        @else
            <div class="mt-8 grid gap-8 md:grid-cols-12 md:items-start md:gap-10">
                <div class="space-y-4 md:col-span-7 lg:col-span-8">
                    @foreach ($items as $item)
                        @php
                            $menu = $item['menu'];
                            $quantity = $item['quantity'];
                        @endphp

                        <article class="rounded-card border border-line bg-paper p-4 sm:p-5">
                            <div class="flex gap-4">
                                <a href="{{ route('menu.show', $menu) }}" class="shrink-0">
                                    @if ($menu->thumb_url)
                                        <img
                                            src="{{ $menu->thumb_url }}"
                                            width="160"
                                            height="160"
                                            alt="{{ $menu->image_alt ?: $menu->name }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="size-20 rounded-xl object-cover"
                                        >
                                    @else
                                        <span class="grid size-20 place-items-center rounded-xl bg-cream text-muted/70">
                                            <x-icon name="coffee" class="size-7" />
                                        </span>
                                    @endif
                                </a>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('menu.show', $menu) }}"
                                                class="font-display text-lg leading-tight text-espresso underline-offset-4 hover:underline"
                                            >
                                                {{ $menu->name }}
                                            </a>
                                            <p class="mt-1 text-xs text-muted">
                                                {{ $menu->formatted_price }} / item
                                            </p>
                                        </div>

                                        <form method="POST" action="{{ route('cart.destroy', $menu) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex size-9 items-center justify-center rounded-full text-muted transition hover:bg-terracotta/10 hover:text-terracotta-ink"
                                                aria-label="Hapus {{ $menu->name }} dari keranjang"
                                            >
                                                <x-icon name="trash" class="size-4" />
                                            </button>
                                        </form>
                                    </div>

                                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-1 rounded-full border border-line bg-cream p-1">
                                            <form method="POST" action="{{ route('cart.update', $menu) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $quantity - 1 }}">
                                                <button
                                                    type="submit"
                                                    @disabled($quantity <= 1)
                                                    class="inline-flex size-8 items-center justify-center rounded-full text-espresso transition hover:bg-paper disabled:cursor-not-allowed disabled:text-muted/50"
                                                    aria-label="Kurangi jumlah {{ $menu->name }}"
                                                >
                                                    <x-icon name="minus" class="size-4" />
                                                </button>
                                            </form>

                                            <span class="min-w-8 text-center text-sm font-semibold tabular-nums text-espresso">
                                                {{ $quantity }}
                                            </span>

                                            <form method="POST" action="{{ route('cart.update', $menu) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $quantity + 1 }}">
                                                <button
                                                    type="submit"
                                                    @disabled($quantity >= 20)
                                                    class="inline-flex size-8 items-center justify-center rounded-full text-espresso transition hover:bg-paper disabled:cursor-not-allowed disabled:text-muted/50"
                                                    aria-label="Tambah jumlah {{ $menu->name }}"
                                                >
                                                    <x-icon name="plus" class="size-4" />
                                                </button>
                                            </form>
                                        </div>

                                        <p class="text-sm font-semibold tabular-nums text-terracotta-ink">
                                            {{ Rupiah::format($item['line_total']) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="md:sticky md:top-24 md:col-span-5 lg:col-span-4">
                    <div class="rounded-card border border-line bg-paper p-5 sm:p-6">
                        <h2 class="font-display text-xl leading-tight text-espresso">Ringkasan</h2>

                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex items-baseline justify-between gap-4">
                                <dt class="text-espresso-soft">Subtotal</dt>
                                <dd class="font-semibold tabular-nums text-espresso">{{ Rupiah::format($subtotal) }}</dd>
                            </div>
                        </dl>

                        <p class="mt-3 text-xs leading-relaxed text-muted">
                            Ongkir ditambahkan di halaman checkout saat memilih antar. Ambil di kedai tanpa ongkir.
                        </p>

                        @if ($storeStatus->isOpen() && filled($profile->whatsapp))
                            <a
                                href="{{ route('checkout.create') }}"
                                class="mt-5 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                            >
                                Lanjut ke checkout
                                <x-icon name="arrow-right" class="size-4" />
                            </a>
                        @else
                            <span class="mt-5 inline-flex min-h-12 w-full cursor-not-allowed items-center justify-center gap-2 rounded-full bg-line px-5 text-sm font-semibold text-muted" aria-disabled="true">
                                Lanjut ke checkout
                            </span>

                            @if (! $storeStatus->isOpen())
                                <p class="mt-3 text-xs font-medium leading-relaxed text-terracotta-ink">
                                    {{ StoreStatusService::CLOSED_ORDER_MESSAGE }}
                                </p>
                            @else
                                <p class="mt-3 text-xs font-medium leading-relaxed text-terracotta-ink">
                                    Checkout WhatsApp belum tersedia.
                                    <a href="{{ route('info') }}" class="underline underline-offset-2">Lihat info kontak</a>.
                                </p>
                            @endif
                        @endif

                        <p class="mt-4 border-t border-line pt-4 text-xs leading-relaxed text-muted">
                            Pembayaran COD: bayar saat pesanan diantar atau saat mengambil di kedai.
                        </p>
                    </div>
                </aside>
            </div>
        @endif
    </section>
@endsection
