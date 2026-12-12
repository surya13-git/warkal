@extends('layouts.public')

@use('App\Enums\OrderType')
@use('App\Support\Rupiah')

@php
    $isDelivery = $order['order_type'] === OrderType::Delivery->value;
@endphp

@section('title', 'Pesanan Siap Dikirim — '.$profile->name)
@section('description', 'Ringkasan pesanan '.$profile->name.' sebelum dikirim lewat WhatsApp.')
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="mx-auto max-w-[720px] px-5 py-10 md:px-8 md:py-16">
        <div class="text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-leaf/10 text-leaf">
                <x-icon name="check" class="size-7" />
            </span>

            <h1 class="mt-5 font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
                Pesanan siap dikirim
            </h1>
            <p class="mx-auto mt-2 max-w-[48ch] text-[0.95rem] leading-relaxed text-espresso-soft">
                Satu langkah lagi. Tekan tombol di bawah untuk membuka WhatsApp dan mengirim detail pesanan ke kedai.
            </p>
        </div>

        <div class="mt-8 rounded-card border border-line bg-paper p-5 sm:p-6">
            <a
                href="{{ $order['whatsapp_url'] }}"
                target="_blank"
                rel="noopener"
                class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-leaf px-5 text-sm font-semibold text-white transition hover:bg-leaf/90"
            >
                <x-icon name="whatsapp" class="size-4" />
                Kirim pesanan lewat WhatsApp
            </a>

            <p class="mt-3 text-center text-xs leading-relaxed text-muted">
                Pesanan baru terkirim setelah kamu menekan tombol WhatsApp di atas.
            </p>
        </div>

        <div class="mt-6 rounded-card border border-line bg-paper p-5 sm:p-6">
            <h2 class="font-display text-xl leading-tight text-espresso">Ringkasan pesanan</h2>

            <dl class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">Tipe pesanan</dt>
                    <dd class="mt-0.5 font-medium text-espresso">{{ $order['order_type_label'] }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">Nama</dt>
                    <dd class="mt-0.5 font-medium text-espresso">{{ $order['customer_name'] }}</dd>
                </div>

                @if (filled($order['customer_phone'] ?? null))
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">WhatsApp</dt>
                        <dd class="mt-0.5 font-medium text-espresso">{{ $order['customer_phone'] }}</dd>
                    </div>
                @endif

                @if ($isDelivery && filled($order['address'] ?? null))
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">Alamat</dt>
                        <dd class="mt-0.5 font-medium leading-relaxed text-espresso">{{ $order['address'] }}</dd>
                    </div>
                @endif

                @if (filled($order['notes'] ?? null))
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-[0.12em] text-muted">Catatan</dt>
                        <dd class="mt-0.5 font-medium leading-relaxed text-espresso">{{ $order['notes'] }}</dd>
                    </div>
                @endif
            </dl>

            <ul class="mt-5 divide-y divide-line border-y border-line">
                @foreach ($order['items'] as $item)
                    <li class="flex items-baseline justify-between gap-3 py-2.5 text-sm">
                        <span class="text-espresso-soft">
                            {{ $item['name'] }}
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
                    <dd class="font-semibold tabular-nums text-espresso">{{ Rupiah::format($order['subtotal']) }}</dd>
                </div>

                @if ($isDelivery)
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="text-espresso-soft">Ongkir</dt>
                        <dd class="font-semibold tabular-nums text-espresso">{{ Rupiah::deliveryFee($order['delivery_fee']) }}</dd>
                    </div>
                @endif

                <div class="flex items-baseline justify-between gap-4 border-t border-line pt-2">
                    <dt class="text-base font-semibold text-espresso">Total</dt>
                    <dd class="text-base font-semibold tabular-nums text-terracotta-ink">{{ Rupiah::format($order['total']) }}</dd>
                </div>
            </dl>

            <p class="mt-4 border-t border-line pt-4 text-xs leading-relaxed text-muted">
                Pembayaran COD: bayar saat pesanan diantar atau saat mengambil di kedai. Kedai akan mengonfirmasi pesanan lewat WhatsApp.
            </p>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('menu.index') }}" class="text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline">
                Kembali ke menu
            </a>
        </div>
    </section>
@endsection
