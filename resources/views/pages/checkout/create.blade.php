@extends('layouts.public')

@use('App\Enums\OrderType')
@use('App\Support\Rupiah')

@php
    $selectedOrderType = old('order_type', OrderType::Delivery->value);
    $isDelivery = $selectedOrderType !== OrderType::Pickup->value;

    $fieldClass = fn (string $field, bool $textarea = false): string => implode(' ', [
        'mt-1.5 w-full rounded-input border bg-paper px-4 text-sm text-espresso placeholder:text-muted/60 focus:ring-2',
        $textarea ? 'py-3' : 'h-12',
        $errors->has($field)
            ? 'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20'
            : 'border-line focus:border-espresso/40 focus:ring-espresso/15',
    ]);
@endphp

@section('title', 'Checkout — '.$profile->name)
@section('description', 'Checkout pesanan '.$profile->name.' lewat WhatsApp.')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="mx-auto max-w-[1180px] px-5 py-10 md:px-8 md:py-14">
        <h1 class="font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
            Checkout
        </h1>
        <p class="mt-2 max-w-[48ch] text-[0.95rem] leading-relaxed text-espresso-soft">
            Pilih cara menerima pesanan dan lengkapi datamu. Pesanan dikirim ke WhatsApp kedai untuk dikonfirmasi.
        </p>

        <form method="POST" action="{{ route('checkout.store') }}" data-checkout-form class="mt-8 grid gap-8 md:grid-cols-12 md:items-start md:gap-10">
            @csrf

            <div class="space-y-6 md:col-span-7 lg:col-span-8">
                <section class="rounded-card border border-line bg-paper p-5 sm:p-6">
                    <h2 class="font-display text-xl leading-tight text-espresso">Cara menerima</h2>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach (OrderType::cases() as $orderType)
                            <label class="relative flex cursor-pointer items-start gap-3 rounded-card border border-line bg-cream/60 p-4 transition has-[:checked]:border-terracotta has-[:checked]:bg-terracotta/5 has-[:checked]:ring-2 has-[:checked]:ring-terracotta/15">
                                <input
                                    type="radio"
                                    name="order_type"
                                    value="{{ $orderType->value }}"
                                    data-order-type-input
                                    @checked($selectedOrderType === $orderType->value)
                                    class="mt-0.5 size-4 shrink-0 accent-terracotta"
                                >
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-espresso">{{ $orderType->label() }}</span>
                                    <span class="mt-1 block text-xs leading-relaxed text-muted">
                                        {{ $orderType === OrderType::Delivery
                                            ? 'Diantar ke alamatmu. Ongkir '.Rupiah::deliveryFee($deliveryFee).'.'
                                            : 'Ambil dan bayar langsung di kedai.' }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error('order_type')
                        <p class="mt-2 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
                    @enderror
                </section>

                <section class="rounded-card border border-line bg-paper p-5 sm:p-6">
                    <h2 class="font-display text-xl leading-tight text-espresso">Data penerima</h2>

                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="block text-sm font-semibold text-espresso">
                                Nama <span class="text-terracotta" aria-hidden="true">*</span>
                            </label>
                            <input
                                id="customer_name"
                                type="text"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                maxlength="100"
                                autocomplete="name"
                                required
                                placeholder="Nama kamu"
                                class="{{ $fieldClass('customer_name') }}"
                            >
                            @error('customer_name')
                                <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-sm font-semibold text-espresso">
                                Nomor WhatsApp <span class="text-xs font-normal text-muted">(opsional)</span>
                            </label>
                            <input
                                id="customer_phone"
                                type="tel"
                                name="customer_phone"
                                value="{{ old('customer_phone') }}"
                                maxlength="30"
                                autocomplete="tel"
                                placeholder="0812-3456-7890"
                                class="{{ $fieldClass('customer_phone') }}"
                            >
                            @error('customer_phone')
                                <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div data-delivery-address @class(['mt-5', 'hidden' => ! $isDelivery])>
                        <label for="address" class="block text-sm font-semibold text-espresso">
                            Alamat pengantaran <span class="text-terracotta" aria-hidden="true">*</span>
                        </label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            maxlength="500"
                            autocomplete="street-address"
                            placeholder="Alamat lengkap, patokan, atau nama gang"
                            class="{{ $fieldClass('address', textarea: true) }}"
                        >{{ old('address') }}</textarea>
                        <p class="mt-1.5 text-xs leading-relaxed text-muted">
                            Tulis alamat selengkap mungkin. Admin akan mengonfirmasi area pengantaran lewat WhatsApp.
                        </p>
                        @error('address')
                            <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-5">
                        <label for="notes" class="block text-sm font-semibold text-espresso">
                            Catatan <span class="text-xs font-normal text-muted">(opsional)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            maxlength="500"
                            placeholder="Contoh: kopi tanpa gula, tambah es, atau patokan rumah"
                            class="{{ $fieldClass('notes', textarea: true) }}"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-xs font-medium text-terracotta-ink">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <aside class="md:col-span-5 lg:col-span-4 md:sticky md:top-24">
                <div class="rounded-card border border-line bg-paper p-5 sm:p-6">
                    <h2 class="font-display text-xl leading-tight text-espresso">Ringkasan pesanan</h2>

                    <ul class="mt-4 divide-y divide-line border-y border-line">
                        @foreach ($items as $item)
                            <li class="flex items-baseline justify-between gap-3 py-2.5 text-sm">
                                <span class="text-espresso-soft">
                                    {{ $item['menu']->name }}
                                    <span class="text-muted">× {{ $item['quantity'] }}</span>
                                </span>
                                <span class="shrink-0 font-semibold tabular-nums text-espresso">
                                    {{ Rupiah::format($item['line_total']) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="text-espresso-soft">Subtotal</dt>
                            <dd class="font-semibold tabular-nums text-espresso">{{ Rupiah::format($subtotal) }}</dd>
                        </div>

                        <div data-delivery-row @class(['flex items-baseline justify-between gap-4', 'hidden' => ! $isDelivery])>
                            <dt class="text-espresso-soft">Ongkir</dt>
                            <dd class="font-semibold tabular-nums text-espresso">{{ Rupiah::deliveryFee($deliveryFee) }}</dd>
                        </div>

                        <div class="flex items-baseline justify-between gap-4 border-t border-line pt-2">
                            <dt class="text-base font-semibold text-espresso">Total</dt>
                            <dd
                                class="text-base font-semibold tabular-nums text-terracotta-ink"
                                data-order-total
                                data-delivery-total="{{ Rupiah::format($deliveryTotal) }}"
                                data-pickup-total="{{ Rupiah::format($pickupTotal) }}"
                            >
                                {{ $isDelivery ? Rupiah::format($deliveryTotal) : Rupiah::format($pickupTotal) }}
                            </dd>
                        </div>
                    </dl>

                    <p class="mt-4 text-xs leading-relaxed text-muted">
                        Pembayaran COD: bayar saat pesanan diantar atau saat mengambil di kedai.
                    </p>

                    <button
                        type="submit"
                        class="mt-5 inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                    >
                        <x-icon name="whatsapp" class="size-4" />
                        Pesan via WhatsApp
                    </button>

                    <p class="mt-3 text-xs leading-relaxed text-muted">
                        Kamu akan melihat ringkasan dulu sebelum membuka WhatsApp.
                    </p>
                </div>
            </aside>
        </form>
    </section>
@endsection
