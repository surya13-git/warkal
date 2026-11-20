@extends('layouts.public')

@section('title', 'Halaman tidak ditemukan — '.$profile->name)
@section('description', 'Halaman yang Anda cari tidak ada.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="mx-auto flex min-h-[60svh] max-w-[1180px] flex-col justify-center px-5 py-16 md:px-8">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">404</p>
        <h1 class="mt-3 max-w-[18ch] font-display text-[clamp(2.25rem,6vw,3.5rem)] leading-[1.02] text-espresso">
            Halaman ini tidak ada.
        </h1>
        <p class="mt-3 max-w-[44ch] text-[0.95rem] leading-relaxed text-espresso-soft">
            Mungkin tautannya salah, atau halaman sudah dipindahkan. Kembali ke beranda dan mulai dari menu.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a
                href="{{ route('home') }}"
                class="inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
            >
                Kembali ke beranda
                <x-icon name="arrow-right" class="size-4" />
            </a>
            <a
                href="{{ route('menu.index') }}"
                class="inline-flex min-h-12 items-center gap-2 rounded-full border border-espresso/25 px-5 text-sm font-semibold text-espresso transition hover:border-espresso/60 hover:bg-paper"
            >
                Lihat menu
            </a>
        </div>
    </section>
@endsection
