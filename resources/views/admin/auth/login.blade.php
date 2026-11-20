@extends('layouts.admin-auth')

@section('title', 'Masuk Admin')

@section('content')
    <div class="mt-8 lg:mt-0">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-muted">Panel admin</p>
        <h1 class="mt-2 font-display text-[2.25rem] leading-[1.05] tracking-[-0.01em]">Masuk</h1>
        <p class="mt-2 text-sm leading-relaxed text-espresso-soft">
            Gunakan akun admin untuk mengelola konten {{ config('app.name') }}.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6 rounded-card border border-leaf/25 bg-leaf/10 px-4 py-3 text-sm font-medium text-leaf" role="status" aria-live="polite">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-card border border-terracotta/30 bg-terracotta/10 px-4 py-3 text-sm text-terracotta-ink" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-4">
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

        <div>
            <div class="flex items-baseline justify-between gap-3">
                <label for="password" class="block text-sm font-semibold text-espresso">Password</label>
                <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-terracotta-ink underline-offset-4 hover:underline">
                    Lupa password?
                </a>
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                @class([
                    'mt-1.5 h-12 w-full rounded-input border bg-paper px-4 text-sm text-espresso placeholder:text-muted/70 focus:outline-none focus:ring-2',
                    'border-line focus:border-espresso/40 focus:ring-espresso/15' => ! $errors->has('password'),
                    'border-terracotta/60 focus:border-terracotta focus:ring-terracotta/20' => $errors->has('password'),
                ])
                placeholder="••••••••"
            >
        </div>

        <label class="flex items-center gap-2.5 text-sm text-espresso-soft">
            <input
                type="checkbox"
                name="remember"
                value="1"
                @checked(old('remember'))
                class="size-4 rounded border-line text-terracotta focus:ring-terracotta/30"
            >
            Ingat saya di perangkat ini
        </label>

        <button
            type="submit"
            class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
        >
            Masuk
            <x-icon name="arrow-right" class="size-4" />
        </button>
    </form>

    <p class="mt-8 border-t border-line pt-5 text-xs leading-relaxed text-muted">
        Akun admin dibatasi untuk pengelola kedai. Jika akses Anda dinonaktifkan, hubungi admin lain.
    </p>
@endsection
