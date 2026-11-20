@extends('layouts.public')

@php
    $featuredPhoto = $photos->firstWhere('image_url', '!==', null);
@endphp

@section('title', 'Galeri — '.$profile->name)
@section('description', 'Foto suasana, minuman, dan detail kecil di '.$profile->name.' Majenang.')

@if ($featuredPhoto)
    @section('ogImage', url($featuredPhoto->image_url))
    @section('ogImageAlt', $featuredPhoto->image_alt ?: $featuredPhoto->title ?: 'Foto '.$profile->name)
@endif

@section('content')
    <section class="mx-auto max-w-[1180px] px-5 py-10 md:px-8 md:py-14">
        <h1 class="font-display text-[clamp(2.25rem,6vw,3.25rem)] leading-[1.02] tracking-[-0.01em] text-espresso">
            Galeri
        </h1>
        <p class="mt-2 max-w-[46ch] text-[0.95rem] leading-relaxed text-espresso-soft">
            Suasana kedai, minuman, dan detail kecil yang membuat ngopi terasa lebih lama.
        </p>

        @if ($photos->isEmpty())
            <div class="mt-8 rounded-card border border-line bg-paper px-6 py-14 text-center">
                <p class="font-display text-2xl text-espresso">Belum ada foto.</p>
                <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                    Foto akan segera hadir. Sementara itu, lihat menu atau datang langsung ke kedai.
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
            <div class="mt-8 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4">
                @foreach ($photos as $photo)
                    @if ($photo->thumb_url)
                        <button
                            type="button"
                            data-lightbox-trigger
                            data-src="{{ $photo->image_url }}"
                            data-alt="{{ $photo->image_alt ?: $photo->title ?: 'Foto '.$profile->name }}"
                            data-caption="{{ $photo->title }}"
                            aria-label="Buka foto: {{ $photo->image_alt ?: $photo->title ?: 'Foto '.$profile->name }}"
                            class="group block overflow-hidden rounded-2xl bg-line/60 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-espresso"
                        >
                            <img
                                src="{{ $photo->thumb_url }}"
                                srcset="{{ app(\App\Services\ImageUploadService::class)->srcsetFor($photo->image_path) }}"
                                sizes="(min-width: 768px) 33vw, 50vw"
                                width="640"
                                height="800"
                                alt="{{ $photo->image_alt ?: $photo->title ?: 'Foto '.$profile->name }}"
                                loading="lazy"
                                decoding="async"
                                class="aspect-[4/5] h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]"
                            >
                        </button>
                    @else
                        <div class="grid aspect-[4/5] place-items-center rounded-2xl bg-line/60 text-muted/70">
                            <x-icon name="image" class="size-10" />
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </section>

    <dialog
        data-lightbox
        aria-label="Penampil foto galeri"
        aria-describedby="lightbox-caption"
        class="m-auto w-[calc(100%-2rem)] max-w-4xl overscroll-contain bg-transparent p-0 backdrop:bg-espresso/85"
    >
        <div class="relative">
            <button
                type="button"
                data-lightbox-close
                class="absolute right-3 top-3 z-10 inline-flex size-11 items-center justify-center rounded-full bg-espresso/70 text-cream backdrop-blur transition hover:bg-espresso"
            >
                <x-icon name="x" class="size-5" />
                <span class="sr-only">Tutup foto</span>
            </button>

            <img data-lightbox-image src="" alt="" class="max-h-[80svh] w-full rounded-2xl object-contain">

            <p id="lightbox-caption" data-lightbox-caption class="mt-3 text-center text-sm text-cream/80"></p>
        </div>
    </dialog>
@endsection
