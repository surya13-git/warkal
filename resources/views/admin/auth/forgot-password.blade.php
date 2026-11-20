@extends('layouts.admin-auth')

@section('title', 'Lupa Password')

@section('content')
    <div class="mt-8 lg:mt-0">
        <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-espresso-soft transition hover:text-espresso">
            <x-icon name="chevron-left" class="size-4" />
            Kembali ke halaman masuk
        </a>

        <h1 class="mt-4 font-display text-[2.25rem] leading-[1.05] tracking-[-0.01em]">Lupa password</h1>
        <p class="mt-2 text-sm leading-relaxed text-espresso-soft">
            Masukkan email akun admin. Kami akan mengirim tautan untuk membuat password baru.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6 rounded-card border border-leaf/25 bg-leaf/10 px-4 py-3 text-sm leading-relaxed text-leaf" role="status" aria-live="polite">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-card border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta-ink" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.email') }}" class="mt-7 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-espresso">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                inputmode="email"
                @class([
                    'mt-1.5 h-12 w-full rounded-input border bg-paper px-4 text-sm text-espresso placeholder:text-muted/70 focus:outline-none focus:ring-2',
                    'border-line focus:border-espresso/40 focus:ring-espresso/15' => ! $errors->has('email'),
                    'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20' => $errors->has('email'),
                ])
                placeholder="nama@email.com"
            >
        </div>

        <button
            type="submit"
            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            Kirim tautan atur ulang
            <x-icon name="arrow-right" class="size-4" />
        </button>
    </form>

    <p class="mt-8 border-t border-line pt-5 text-xs leading-relaxed text-muted">
        Tautan berlaku 60 menit dan hanya bisa dipakai sekali. Demi keamanan, halaman ini selalu menampilkan pesan yang sama,
        baik email terdaftar maupun tidak.
    </p>
@endsection
