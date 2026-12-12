@props(['count' => 0, 'subtotal' => 0])
@use('App\Support\Rupiah')

@if ($count > 0)
    <div class="pointer-events-none fixed inset-x-0 bottom-[calc(4rem+env(safe-area-inset-bottom)+0.5rem)] z-30 px-4 pointer-fine:md:inset-x-auto pointer-fine:md:bottom-6 pointer-fine:md:right-6 pointer-fine:md:px-0">
        <a
            href="{{ route('cart.index') }}"
            class="pointer-events-auto mx-auto flex min-h-14 max-w-[1180px] items-center justify-between gap-2 rounded-full bg-espresso px-3 text-cream shadow-[0_16px_40px_-16px_rgba(43,29,22,0.55)] transition hover:bg-espresso-soft sm:gap-3 sm:px-5 pointer-fine:md:mx-0 pointer-fine:md:min-w-[22rem]"
            aria-label="Lihat keranjang, {{ $count }} item, subtotal {{ Rupiah::format($subtotal) }}"
        >
            <span class="flex items-center gap-2 text-sm font-medium">
                <x-icon name="cart" class="size-5" />
                {{ $count }} item
            </span>
            <span class="text-sm font-semibold tabular-nums">{{ Rupiah::format($subtotal) }}</span>
            <span class="hidden items-center gap-1 text-xs font-semibold text-terracotta-soft min-[360px]:inline-flex">
                Lihat keranjang
                <x-icon name="arrow-right" class="size-4" />
            </span>
        </a>
    </div>
@endif
