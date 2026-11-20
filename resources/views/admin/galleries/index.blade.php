@extends('layouts.admin')

@section('title', 'Galeri')
@section('heading', 'Galeri')
@section('subheading', 'Foto suasana dan produk yang tampil di halaman galeri.')

@section('actions')
    <a
        href="{{ route('admin.galleries.create') }}"
        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
    >
        <x-icon name="plus" class="size-4" />
        Unggah foto
    </a>
@endsection

@section('content')
    <div class="mb-4 lg:hidden">
        <a
            href="{{ route('admin.galleries.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            <x-icon name="plus" class="size-4" />
            Unggah foto
        </a>
    </div>

    @if ($galleries->isEmpty())
        <div class="rounded-card border border-dashed border-line bg-paper px-6 py-14 text-center">
            <p class="font-display text-2xl">Galeri masih kosong.</p>
            <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                Unggah foto suasana kedai atau minuman. Semua foto otomatis diubah ke WebP.
            </p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($galleries as $gallery)
                <article class="overflow-hidden rounded-card border border-line bg-paper">
                    <div class="relative aspect-[4/5] bg-line/60">
                        @if ($gallery->thumb_url)
                            <img src="{{ $gallery->thumb_url }}" alt="{{ $gallery->image_alt ?: '' }}" class="h-full w-full object-cover">
                        @else
                            <div class="grid h-full w-full place-items-center text-muted/70">
                                <x-icon name="image" class="size-8" />
                            </div>
                        @endif

                        @unless ($gallery->is_active)
                            <span class="absolute left-3 top-3 rounded-badge bg-espresso/80 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-cream">
                                Nonaktif
                            </span>
                        @endunless
                    </div>

                    <div class="space-y-2 p-4">
                        <p class="truncate font-display text-lg leading-tight">{{ $gallery->title ?: 'Tanpa judul' }}</p>
                        <p class="truncate text-xs text-muted">Urutan {{ $gallery->sort_order }}</p>

                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <a
                                href="{{ route('admin.galleries.edit', $gallery) }}"
                                class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold transition hover:border-espresso/50 hover:bg-cream"
                            >
                                <x-icon name="pencil" class="size-3.5" />
                                Ubah
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.galleries.destroy', $gallery) }}"
                                data-confirm="Hapus foto ini dari galeri?"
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
                </article>
            @endforeach
        </div>
    @endif
@endsection
