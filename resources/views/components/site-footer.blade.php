@props(['profile', 'hours' => collect(), 'status' => null])

<footer class="mt-16 bg-espresso text-cream">
    <x-kali-line class="text-terracotta-soft/60" />

    <div class="mx-auto grid max-w-[1180px] gap-10 px-5 py-12 md:grid-cols-12 md:px-8 md:py-16">
        <div class="md:col-span-5">
            <p class="font-display text-3xl leading-none" translate="no">{{ $profile->name }}</p>
            <p class="mt-3 max-w-[32ch] text-sm leading-relaxed text-cream/70">
                {{ $profile->tagline }}
            </p>

            @if ($status)
                <x-store-status :status="$status" on-dark class="mt-5" />
            @endif
        </div>

        <div class="md:col-span-3">
            <h2 class="text-[11px] font-semibold uppercase tracking-[0.18em] text-cream/50">Jam buka</h2>
            <dl class="mt-4 space-y-1.5 text-sm text-cream/75">
                @foreach ($hours as $hour)
                    <div class="flex justify-between gap-4">
                        <dt>{{ $hour->dayName() }}</dt>
                        <dd class="tabular-nums">
                            {{ $hour->is_closed ? 'Tutup' : $hour->openLabel().'–'.$hour->closeLabel() }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="md:col-span-4">
            <h2 class="text-[11px] font-semibold uppercase tracking-[0.18em] text-cream/50">Temukan kami</h2>
            <address class="mt-4 not-italic text-sm leading-relaxed text-cream/75">
                {{ $profile->address }}
            </address>

            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium">
                @if ($profile->mapsUrl)
                    <a href="{{ $profile->mapsUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                        Buka di Maps
                        <x-icon name="arrow-up-right" class="size-3.5" />
                    </a>
                @endif

                @if ($profile->whatsappUrl())
                    <a href="{{ $profile->whatsappUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                        WhatsApp
                        <x-icon name="arrow-up-right" class="size-3.5" />
                    </a>
                @endif

                @if ($profile->instagramUrl())
                    <a href="{{ $profile->instagramUrl() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                        Instagram
                        <x-icon name="arrow-up-right" class="size-3.5" />
                    </a>
                @endif

                @if ($profile->phoneUrl())
                    <a href="{{ $profile->phoneUrl() }}" class="inline-flex items-center gap-1.5 text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                        Telepon
                    </a>
                @endif

                @if (filled($profile->email))
                    <a href="mailto:{{ $profile->email }}" class="inline-flex items-center gap-1.5 text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                        Email
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="border-t border-cream/10">
        <div class="mx-auto flex max-w-[1180px] flex-col gap-1 px-5 py-5 text-xs text-cream/45 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <p>&copy; {{ now()->year }} {{ $profile->name }} — Majenang, Cilacap.</p>
            <p>{{ $profile->footerText }}</p>
        </div>
    </div>
</footer>
