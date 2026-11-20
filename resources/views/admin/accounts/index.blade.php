@extends('layouts.admin')

@section('title', 'Akun Admin')
@section('heading', 'Akun admin')
@section('subheading', 'Maksimal 5 akun aktif. Kelola akses pengelola kedai.')

@section('actions')
    <a
        href="{{ route('admin.accounts.create') }}"
        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-terracotta px-4 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
    >
        <x-icon name="plus" class="size-4" />
        Tambah akun
    </a>
@endsection

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-card border border-line bg-paper px-4 py-3">
        <p class="text-sm text-espresso-soft">
            <span class="font-semibold text-espresso">{{ $activeCount }} dari {{ $maxActive }}</span> akun aktif digunakan.
        </p>

        <a
            href="{{ route('admin.accounts.create') }}"
            class="inline-flex min-h-10 items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold transition hover:border-espresso/50 hover:bg-cream lg:hidden"
        >
            <x-icon name="plus" class="size-3.5" />
            Tambah
        </a>
    </div>

    <div class="overflow-hidden rounded-card border border-line bg-paper">
        <ul class="divide-y divide-line">
            @foreach ($accounts as $account)
                <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate font-display text-lg leading-tight">{{ $account->name }}</p>

                            @if ($account->is(auth()->user()))
                                <span class="rounded-badge bg-espresso/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-espresso">Anda</span>
                            @endif

                            <span @class([
                                'rounded-badge px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide',
                                'bg-leaf/10 text-leaf' => $account->is_active,
                                'bg-espresso/10 text-muted' => ! $account->is_active,
                            ])>
                                {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <p class="mt-0.5 truncate text-xs text-muted">{{ $account->email }}</p>
                    </div>

                    <a
                        href="{{ route('admin.accounts.edit', $account) }}"
                        class="inline-flex min-h-10 w-fit items-center gap-1.5 rounded-full border border-espresso/20 px-3 text-xs font-semibold transition hover:border-espresso/50 hover:bg-cream"
                    >
                        <x-icon name="pencil" class="size-3.5" />
                        Ubah
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <p class="mt-4 text-xs leading-relaxed text-muted">
        Akun nonaktif tidak dapat masuk atau mereset password. Akun admin aktif terakhir tidak dapat dinonaktifkan.
    </p>
@endsection
