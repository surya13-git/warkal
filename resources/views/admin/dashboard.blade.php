@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan konten dan status kedai hari ini.')

@section('content')
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Menu', 'value' => $stats['menus'], 'icon' => 'coffee'],
                ['label' => 'Kategori', 'value' => $stats['categories'], 'icon' => 'tag'],
                ['label' => 'Menu habis', 'value' => $stats['soldOut'], 'icon' => 'clock'],
                ['label' => 'Unggulan', 'value' => $stats['featured'], 'icon' => 'image'],
                ['label' => 'Foto galeri', 'value' => $stats['galleries'], 'icon' => 'image'],
                ['label' => 'Admin aktif', 'value' => $stats['admins'].'/5', 'icon' => 'users'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-card border border-line bg-paper p-4 sm:p-5">
                <div class="flex items-center justify-between gap-2 text-muted">
                    <span class="text-[11px] font-semibold uppercase tracking-[0.14em]">{{ $card['label'] }}</span>
                    <x-icon :name="$card['icon']" class="size-4" />
                </div>
                <p class="mt-3 font-display text-3xl leading-none tabular-nums">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-12">
        <section class="rounded-card border border-line bg-paper p-5 lg:col-span-5">
            <h2 class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Status kedai</h2>
            <div class="mt-3">
                <x-store-status :status="$storeStatus" />
            </div>
            <p class="mt-4 text-sm leading-relaxed text-espresso-soft">
                Status dihitung otomatis dari jam buka. Untuk menutup kedai sementara, gunakan pengaturan jam buka.
            </p>
            <a
                href="{{ route('home') }}"
                target="_blank"
                rel="noopener"
                class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-terracotta-ink underline-offset-4 hover:underline"
            >
                Lihat tampilan publik
                <x-icon name="arrow-up-right" class="size-4" />
            </a>
        </section>

        <section class="rounded-card border border-line bg-paper p-5 lg:col-span-7">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Menu terakhir diperbarui</h2>
            </div>

            @if ($recentMenus->isEmpty())
                <p class="mt-4 rounded-input border border-dashed border-line px-4 py-8 text-center text-sm text-muted">
                    Belum ada menu. Tambahkan menu pertama untuk mulai mengisi website.
                </p>
            @else
                <ul class="mt-3 divide-y divide-line">
                    @foreach ($recentMenus as $menu)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $menu->name }}</p>
                                <p class="text-xs text-muted">{{ $menu->category?->name }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-semibold tabular-nums text-terracotta-ink">
                                {{ $menu->formatted_price }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="mt-6 rounded-card border border-line bg-cream/60 p-5">
        <h2 class="font-display text-xl leading-tight">Langkah berikutnya</h2>
        <p class="mt-1 text-sm leading-relaxed text-espresso-soft">
            Kelola kategori dan menu, unggah foto galeri, lalu lengkapi profil kedai. Semua gambar otomatis diubah ke WebP.
        </p>
    </section>
@endsection
