@extends('layouts.admin-auth')

@section('title', 'Atur Ulang Password')

@section('content')
    <div class="mt-8 lg:mt-0">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">Keamanan akun</p>
        <h1 class="mt-2 font-display text-[2.25rem] leading-[1.05] tracking-[-0.01em]">Atur ulang password</h1>
        <p class="mt-2 text-sm leading-relaxed text-espresso-soft">
            Buat password baru untuk akun admin Anda. Minimal 8 karakter.
        </p>
    </div>

    @if ($errors->any())
        <div class="mt-6 rounded-card border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta-ink" role="alert">
            <p class="font-semibold">Tautan tidak dapat dipakai.</p>
            <p class="mt-1 leading-relaxed">{{ $errors->first() }}</p>
            <a href="{{ route('admin.password.request') }}" class="mt-2 inline-block font-semibold underline underline-offset-4">
                Minta tautan baru
            </a>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.store') }}" class="mt-7 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-espresso">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                required
                autocomplete="username"
                inputmode="email"
                class="mt-1.5 h-12 w-full rounded-input border border-line bg-paper px-4 text-sm text-espresso placeholder:text-muted/70 focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
                placeholder="nama@email.com"
            >
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-espresso">Password baru</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autofocus
                autocomplete="new-password"
                minlength="8"
                class="mt-1.5 h-12 w-full rounded-input border border-line bg-paper px-4 text-sm text-espresso placeholder:text-muted/70 focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
                placeholder="Minimal 8 karakter"
            >
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-espresso">Ulangi password baru</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                minlength="8"
                class="mt-1.5 h-12 w-full rounded-input border border-line bg-paper px-4 text-sm text-espresso placeholder:text-muted/70 focus:border-espresso/40 focus:outline-none focus:ring-2 focus:ring-espresso/15"
                placeholder="Ketik ulang password"
            >
        </div>

        <button
            type="submit"
            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            Simpan password baru
            <x-icon name="arrow-right" class="size-4" />
        </button>
    </form>

    <p class="mt-8 border-t border-line pt-5 text-xs leading-relaxed text-muted">
        Setelah password diperbarui, semua sesi lain tetap aktif. Keluar lalu masuk kembali jika perangkat ini bukan milik Anda.
    </p>
@endsection
