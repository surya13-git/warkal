@extends('layouts.admin')

@section('title', 'Menu')
@section('heading', 'Menu')
@section('subheading', 'Kelola daftar menu, harga, foto, dan ketersediaannya.')

@section('actions')
    <a
        href="{{ route('admin.menus.create') }}"
        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
    >
        <x-icon name="plus" class="size-4" />
        Tambah menu
    </a>
@endsection

@section('content')
    <div class="mb-4 lg:hidden">
        <a
            href="{{ route('admin.menus.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            <x-icon name="plus" class="size-4" />
            Tambah menu
        </a>
    </div>

    <form method="GET" action="{{ route('admin.menus.index') }}" class="mb-5 flex flex-col gap-3 rounded-card border border-line bg-paper p-4 sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="admin-menu-search" class="block text-xs font-semibold text-espresso">Cari menu</label>
            <input
                id="admin-menu-search"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Nama atau deskripsi"
                class="mt-1.5 h-11 w-full rounded-input border border-line bg-cream/60 px-3 text-sm focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
            >
        </div>

        <div class="sm:w-52">
            <label for="admin-menu-category" class="block text-xs font-semibold text-espresso">Kategori</label>
            <select
                id="admin-menu-category"
                name="kategori"
                class="mt-1.5 h-11 w-full rounded-input border border-line bg-cream/60 px-3 text-sm focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
            >
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('kategori') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button
            type="submit"
            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-espresso px-4 text-sm font-semibold text-cream transition hover:bg-espresso-soft"
        >
            <x-icon name="search" class="size-4" />
            Cari
        </button>

        @if ($search !== '' || request()->filled('kategori'))
            <a
                href="{{ route('admin.menus.index') }}"
                class="inline-flex min-h-11 items-center justify-center rounded-full border border-espresso/20 px-4 text-sm font-semibold text-espresso transition hover:border-espresso/50"
            >
                Reset
            </a>
        @endif
    </form>

    @if ($menus->isEmpty())
        <div class="rounded-card border border-dashed border-line bg-paper px-6 py-14 text-center">
            <p class="font-display text-2xl">Belum ada menu.</p>
            <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                Tambahkan menu pertama, lengkapi harga dan fotonya.
            </p>
        </div>
    @else
        <div class="overflow-hidden rounded-card border border-line bg-paper">
            <ul class="divide-y divide-line">
                @foreach ($menus as $menu)
                    <li class="flex gap-3 p-4 sm:gap-4 sm:p-5">
                        <div class="size-16 shrink-0 overflow-hidden rounded-xl bg-line/60 sm:size-20">
                            @if ($menu->thumb_url)
                                <img src="{{ $menu->thumb_url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <div class="grid h-full w-full place-items-center text-muted/70">
                                    <x-icon name="coffee" class="size-6" />
                                </div>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-display text-lg leading-tight">{{ $menu->name }}</p>

                                @if ($menu->is_featured)
                                    <span class="rounded-badge bg-terracotta/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-terracotta-ink">Unggulan</span>
                                @endif

                                <span @class([
                                    'rounded-badge px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide',
                                    'bg-leaf/10 text-leaf' => $menu->is_available,
                                    'bg-amber/10 text-amber' => ! $menu->is_available,
                                ])>
                                    {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>

                            <p class="mt-0.5 text-xs text-muted">
                                {{ $menu->category?->name }} · urutan {{ $menu->sort_order }}
                            </p>

                            <p class="mt-1 text-sm font-semibold tabular-nums text-terracotta-ink">{{ $menu->formatted_price }}</p>

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <a
                                    href="{{ route('admin.menus.edit', $menu) }}"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold transition hover:border-espresso/50 hover:bg-cream"
                                >
                                    <x-icon name="pencil" class="size-3.5" />
                                    Ubah
                                </a>

                                <a
                                    href="{{ route('menu.show', $menu) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold text-espresso-soft transition hover:border-espresso/50 hover:bg-cream"
                                >
                                    <x-icon name="arrow-up-right" class="size-3.5" />
                                    Lihat
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.menus.destroy', $menu) }}"
                                    data-confirm="Hapus menu {{ $menu->name }}? Foto ikut terhapus."
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-terracotta/25 px-3 text-xs font-semibold text-terracotta-ink transition hover:border-terracotta/60 hover:bg-terracotta/5"
                                    >
                                        <x-icon name="trash" class="size-3.5" />
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="mt-6">
            {{ $menus->links() }}
        </div>
    @endif
@endsection
