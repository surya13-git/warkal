@extends('layouts.public')

@section('title', $profile->metaTitle)
@section('description', $profile->metaDescription)

@section('content')
    @php
        $heroImage = $profile->heroImageUrl();
        $heroMobileImage = $profile->heroImageMobileUrl();
        $whatsappUrl = $profile->whatsappUrl();
        $today = now()->dayOfWeek;
    @endphp

    <section class="relative isolate flex min-h-[78svh] flex-col justify-end overflow-hidden bg-espresso text-cream md:min-h-[72vh]">
        @if ($heroImage || $heroMobileImage)
            <picture>
                @if ($heroMobileImage)
                    <source
                        media="(max-width: 767px)"
                        srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($profile->heroImageMobilePath) }}"
                        sizes="100vw"
                    >
                @endif
                <img
                    src="{{ $heroImage ?: $heroMobileImage }}"
                    srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($profile->heroImagePath ?: $profile->heroImageMobilePath) }}"
                    sizes="100vw"
                    width="1600"
                    height="900"
                    alt="{{ $profile->heroImageAlt ?: 'Suasana '.$profile->name }}"
                    class="absolute inset-0 -z-20 h-full w-full object-cover"
                    fetchpriority="high"
                >
            </picture>
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-espresso via-espresso/55 to-espresso/15"></div>
        @else

            <div class="absolute inset-0 -z-20 bg-[radial-gradient(120%_100%_at_15%_0%,#4a382e_0%,#2b1d16_55%,#20140f_100%)]"></div>
            <div class="absolute inset-0 -z-10 opacity-40 [background-image:repeating-linear-gradient(115deg,transparent_0,transparent_38px,rgba(248,243,233,0.05)_38px,rgba(248,243,233,0.05)_39px)]"></div>
        @endif

        <div class="mx-auto w-full max-w-[1180px] px-5 pb-10 pt-24 md:px-8 md:pb-16">
            <x-store-status :status="$storeStatus" on-dark class="mt-3" />

            <h1 class="mt-4 max-w-[12ch] font-display text-[clamp(2.75rem,10vw,4.75rem)] leading-[0.95] tracking-[-0.02em]" translate="no">
                {{ $profile->name }}
            </h1>

            <p class="mt-3 max-w-[28ch] text-base leading-relaxed text-cream/80 md:text-lg">
                {{ $profile->tagline }}
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a
                    href="{{ route('menu.index') }}"
                    class="inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                >
                    Lihat Menu
                    <x-icon name="arrow-right" class="size-4" />
                </a>

                @if ($whatsappUrl)
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex min-h-12 items-center gap-2 rounded-full border border-cream/40 px-5 text-sm font-semibold text-cream transition hover:bg-cream/10"
                    >
                        <x-icon name="whatsapp" class="size-4" />
                        WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-5 py-12 md:px-8 md:py-20">
        <div class="flex items-end justify-between gap-4">
            <h2 class="font-display text-[1.75rem] leading-tight text-espresso">Menu Unggulan</h2>
            <a href="{{ route('menu.index') }}" class="text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline">
                Semua menu
            </a>
        </div>

        @if ($menus->isEmpty())
            <div class="mt-6 rounded-card border border-line bg-paper px-6 py-10 text-center">
                <p class="font-display text-xl text-espresso">Menu sedang disiapkan.</p>
                <p class="mt-1 text-sm text-espresso-soft">Datang lagi sebentar, atau hubungi kami untuk bertanya.</p>
            </div>
        @else
            <div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-8 md:grid-cols-4">
                @foreach ($menus as $menu)
                    <x-menu-card :menu="$menu" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="border-y border-line bg-paper">
        <div class="mx-auto grid max-w-[1180px] gap-10 px-5 py-12 md:grid-cols-12 md:px-8 md:py-20">
            <div @class([
                'md:col-span-4' => $photos->isNotEmpty(),
                'md:col-span-10 lg:col-span-8' => $photos->isEmpty(),
            ])>
                <h2 class="font-display text-[1.75rem] leading-tight text-espresso">Tentang</h2>
                <p class="mt-4 max-w-[42ch] text-[0.95rem] leading-relaxed text-espresso-soft">
                    {{ $profile->aboutText }}
                </p>
                <a href="{{ route('info') }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline">
                    Info dan lokasi
                    <x-icon name="arrow-right" class="size-4" />
                </a>
            </div>

            @if ($photos->isNotEmpty())
                <div class="md:col-span-8">
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($photos as $photo)
                            <figure class="overflow-hidden rounded-2xl bg-line/60">
                                @if ($photo->thumb_url)
                                    <img
                                        src="{{ $photo->thumb_url }}"
                                        srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($photo->image_path) }}"
                                        sizes="50vw"
                                        width="640"
                                        height="800"
                                        alt="{{ $photo->image_alt ?: $photo->title ?: 'Foto '.$profile->name }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[4/5] h-full w-full object-cover"
                                    >
                                @else
                                    <div class="grid aspect-[4/5] place-items-center text-muted/70">
                                        <x-icon name="image" class="size-8" />
                                    </div>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-[1180px] px-5 py-12 md:px-8 md:py-20">
        <div class="grid gap-10 md:grid-cols-12">
            <div class="md:col-span-5" id="jam-buka">
                <h2 class="font-display text-[1.75rem] leading-tight text-espresso">Jam buka</h2>
                <p class="mt-2 text-sm text-espresso-soft">Buka setiap hari, tutup tepat tengah malam.</p>

                <dl class="mt-5 divide-y divide-line border-y border-line">
                    @foreach ($storeHours as $hour)
                        <div @class([
                            'flex items-baseline justify-between gap-4 py-2.5 text-sm',
                            'font-semibold text-terracotta-ink' => $hour->day_of_week === $today,
                            'text-espresso-soft' => $hour->day_of_week !== $today,
                        ])>
                            <dt>{{ $hour->dayName() }}</dt>
                            <dd class="tabular-nums">
                                {{ $hour->is_closed ? 'Tutup' : $hour->openLabel().'–'.$hour->closeLabel() }}
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="md:col-span-7" id="lokasi">
                <h2 class="font-display text-[1.75rem] leading-tight text-espresso">Lokasi</h2>
                <p class="mt-3 max-w-[48ch] text-[0.95rem] leading-relaxed text-espresso-soft">
                    {{ $profile->address }}
                </p>

                <div class="mt-5 flex flex-wrap gap-3">
                    @if ($profile->mapsUrl)
                        <a
                            href="{{ $profile->mapsUrl }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex min-h-12 items-center gap-2 rounded-full bg-espresso px-5 text-sm font-semibold text-cream transition hover:bg-espresso-soft"
                        >
                            Buka di Maps
                            <x-icon name="arrow-up-right" class="size-4" />
                        </a>
                    @endif

                    <a
                        href="{{ route('info') }}"
                        class="inline-flex min-h-12 items-center gap-2 rounded-full border border-espresso/25 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
                    >
                        Info lengkap
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
