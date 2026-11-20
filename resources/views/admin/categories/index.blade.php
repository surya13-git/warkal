@extends('layouts.admin')

@section('title', 'Kategori')
@section('heading', 'Kategori')
@section('subheading', 'Urutkan dan atur kategori yang tampil di halaman menu.')

@section('actions')
    <a
        href="{{ route('admin.categories.create') }}"
        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
    >
        <x-icon name="plus" class="size-4" />
        Tambah kategori
    </a>
@endsection

@section('content')
    <div class="mb-4 lg:hidden">
        <a
            href="{{ route('admin.categories.create') }}"
            class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            <x-icon name="plus" class="size-4" />
            Tambah kategori
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="rounded-card border border-dashed border-line bg-paper px-6 py-14 text-center">
            <p class="font-display text-2xl">Belum ada kategori.</p>
            <p class="mx-auto mt-2 max-w-[40ch] text-sm leading-relaxed text-espresso-soft">
                Buat kategori pertama seperti Kopi, Non-Kopi, atau Camilan.
            </p>
        </div>
    @else
        <div class="overflow-hidden rounded-card border border-line bg-paper">
            <ul class="divide-y divide-line">
                @foreach ($categories as $category)
                    <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-display text-lg leading-tight">{{ $category->name }}</p>

                                <span @class([
                                    'rounded-badge px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide',
                                    'bg-leaf/10 text-leaf' => $category->is_active,
                                    'bg-espresso/10 text-muted' => ! $category->is_active,
                                ])>
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <p class="mt-0.5 truncate text-xs text-muted">
                                /{{ $category->slug }} · {{ $category->menus_count }} menu · urutan {{ $category->sort_order }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <a
                                href="{{ route('admin.categories.edit', $category) }}"
                                class="inline-flex min-h-10 items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold transition hover:border-espresso/50 hover:bg-cream"
                            >
                                <x-icon name="pencil" class="size-3.5" />
                                Ubah
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.categories.destroy', $category) }}"
                                data-confirm="Hapus kategori {{ $category->name }}?"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-10 items-center gap-1.5 rounded-full border border-terracotta/25 px-3 text-xs font-semibold text-terracotta-ink transition hover:border-terracotta/60 hover:bg-terracotta/5"
                                >
                                    <x-icon name="trash" class="size-3.5" />
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
