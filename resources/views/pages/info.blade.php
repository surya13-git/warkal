@extends('layouts.public')

@section('title', 'Info — '.$profile->name)
@section('description', 'Jam buka, alamat, dan kontak '.$profile->name.' di Majenang, Cilacap.')

@section('content')
    @php
        $today = now()->dayOfWeek;
        $whatsappUrl = $profile->whatsappUrl();
    @endphp

    <section class="mx-auto max-w-[1180px] px-5 py-10 md:px-8 md:py-14">
        <h1 class="font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
            Info
        </h1>
        <p class="mt-2 max-w-[46ch] text-[0.95rem] leading-relaxed text-espresso-soft">
            Datang dan ngopi langsung. Berikut jam buka, alamat, dan cara menghubungi kami.
        </p>

        <div class="mt-8 grid gap-10 md:grid-cols-12 md:gap-12">
            <div class="md:col-span-5">
                <div id="jam-buka" class="scroll-mt-24 rounded-card border border-line bg-paper p-6">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="font-display text-2xl leading-tight text-espresso">Jam buka</h2>
                        <x-store-status :status="$storeStatus" />
                    </div>

                    <dl class="mt-5 divide-y divide-line border-t border-line">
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

                    <p class="mt-4 text-xs leading-relaxed text-muted">
                        Jam 00.00 berarti kedai tutup tepat tengah malam.
                    </p>
                </div>
            </div>

            <div class="md:col-span-7">
                <div class="rounded-card border border-line bg-paper p-6">
                    <h2 class="font-display text-2xl leading-tight text-espresso">Alamat</h2>
                    <address class="mt-3 not-italic text-[0.95rem] leading-relaxed text-espresso-soft">
                        {{ $profile->address }}
                    </address>

                    @if ($profile->plusCode)
                        <p class="mt-2 text-sm text-muted">Plus code: {{ $profile->plusCode }}</p>
                    @endif

                    <div class="mt-5 flex flex-wrap gap-3">
                        @if ($profile->mapsUrl)
                            <a
                                href="{{ $profile->mapsUrl }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex min-h-11 items-center gap-2 rounded-full bg-espresso px-4 text-sm font-semibold text-cream transition hover:bg-espresso-soft"
                            >
                                Buka di Maps
                                <x-icon name="arrow-up-right" class="size-4" />
                            </a>
                        @endif

                        @if ($whatsappUrl)
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex min-h-11 items-center gap-2 rounded-full border border-espresso/25 px-4 text-sm font-semibold text-espresso transition hover:border-espresso/60"
                            >
                                <x-icon name="whatsapp" class="size-4" />
                                WhatsApp
                            </a>
                        @endif

                        @if ($profile->instagramUrl())
                            <a
                                href="{{ $profile->instagramUrl() }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex min-h-11 items-center gap-2 rounded-full border border-espresso/25 px-4 text-sm font-semibold text-espresso transition hover:border-espresso/60"
                            >
                                <x-icon name="instagram" class="size-4" />
                                Instagram
                            </a>
                        @endif
                    </div>
                </div>

                @if ($profile->aboutText)
                    <div class="mt-6 rounded-card border border-line bg-paper p-6">
                        <h2 class="font-display text-2xl leading-tight text-espresso">Tentang {{ $profile->name }}</h2>
                        <p class="mt-3 text-[0.95rem] leading-relaxed text-espresso-soft">
                            {{ $profile->aboutText }}
                        </p>
                    </div>
                @endif

                @if ($profile->mapsEmbedUrl)
                    <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-line/40">
                        <iframe
                            src="{{ $profile->mapsEmbedUrl }}"
                            title="Peta lokasi {{ $profile->name }}"
                            class="aspect-[4/3] w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
