@props(['profile', 'hours' => collect(), 'status' => null])

@php
    $todayHours = collect($hours)->firstWhere('day_of_week', now()->dayOfWeek);
@endphp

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
            <h2 class="text-sm font-semibold text-cream/80">Jam buka</h2>

            @if ($todayHours)
                <p class="mt-4 text-sm text-cream/75">
                    @if ($todayHours->is_closed)
                        Tutup hari ini
                    @else
                        Hari ini {{ $todayHours->openLabel() }}–{{ $todayHours->closeLabel() }}
                    @endif
                </p>
            @endif

            <a href="{{ route('info') }}#jam-buka" class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-cream underline decoration-cream/30 underline-offset-4 transition hover:decoration-cream">
                Lihat jam buka lengkap
                <x-icon name="arrow-right" class="size-3.5" />
            </a>
        </div>

        <div class="md:col-span-4">
            <h2 class="text-sm font-semibold text-cream/80">Temukan kami</h2>
            <address class="mt-4 not-italic text-[11px] font-semibold uppercase leading-relaxed tracking-[0.18em] text-cream/65">
                Cigobang, Jenang — Majenang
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
        <div class="mx-auto flex max-w-[1180px] flex-col gap-1 px-5 py-5 text-xs text-cream/60 sm:flex-row sm:items-center sm:justify-between md:px-8">
            <p>&copy; {{ now()->year }} {{ $profile->name }}.</p>
            <p>{{ $profile->footerText }}</p>
        </div>
    </div>
</footer>
