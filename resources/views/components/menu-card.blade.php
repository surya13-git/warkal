@props(['menu'])

@php
    $badge = $menu->is_featured ? 'Best Seller' : $menu->label;
@endphp

<article class="group h-full">
    <a
        href="{{ route('menu.show', $menu) }}"
        class="flex h-full flex-col rounded-card focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-espresso"
    >
        <div class="relative aspect-square overflow-hidden rounded-2xl bg-line/60">
            @if ($menu->thumb_url)
                <img
                    src="{{ $menu->thumb_url }}"
                    srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($menu->image_path) }}"
                    sizes="(min-width: 768px) 25vw, 50vw"
                    width="640"
                    height="640"
                    alt="{{ $menu->image_alt ?: $menu->name }}"
                    loading="lazy"
                    decoding="async"
                    class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02] {{ $menu->is_available ? '' : 'opacity-60 grayscale' }}"
                >
            @else
                <div class="grid h-full w-full place-items-center bg-[linear-gradient(135deg,#efe6d6,#f8f3e9)] text-muted/70">
                    <x-icon name="coffee" class="size-10" />
                </div>
            @endif

            @if ($badge)
                <span class="absolute left-3 top-3 rounded-badge bg-terracotta px-2 py-1 text-[11px] font-semibold leading-none text-white">
                    {{ $badge }}
                </span>
            @endif

            @unless ($menu->is_available)
                <span class="absolute inset-0 grid place-items-center bg-espresso/45 text-sm font-semibold text-white">
                    Habis
                </span>
            @endunless
        </div>

        <h3 class="mt-3 line-clamp-2 min-h-[2.5em] break-words font-display text-lg leading-tight text-espresso">
            {{ $menu->name }}
        </h3>

        <p class="mt-auto pt-1 text-sm font-semibold tabular-nums text-terracotta-ink">
            {{ $menu->formatted_price }}
        </p>
    </a>
</article>
