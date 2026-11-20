@extends('layouts.admin')

@section('title', 'Akun Saya')
@section('heading', 'Akun saya')
@section('subheading', 'Perbarui password untuk akun yang sedang dipakai.')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="rounded-card border border-line bg-paper p-5 lg:col-span-5">
            <h2 class="text-[11px] font-semibold uppercase tracking-[0.14em] text-muted">Profil</h2>

            <dl class="mt-4 space-y-3 text-sm">
                <div>
                    <dt class="text-xs text-muted">Nama</dt>
                    <dd class="font-semibold">{{ auth()->user()->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-muted">Email</dt>
                    <dd class="break-all font-semibold">{{ auth()->user()->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-muted">Peran</dt>
                    <dd class="font-semibold">Admin</dd>
                </div>
            </dl>

            <p class="mt-5 border-t border-line pt-4 text-xs leading-relaxed text-muted">
                Ingin mengganti nama atau email? Minta admin lain mengubahnya melalui menu Akun admin.
            </p>
        </section>

        <section class="rounded-card border border-line bg-paper p-5 lg:col-span-7">
            <h2 class="font-display text-xl leading-tight">Ganti password</h2>
            <p class="mt-1 text-sm text-espresso-soft">Gunakan minimal 8 karakter yang tidak mudah ditebak.</p>

            <form method="POST" action="{{ route('admin.account.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <x-admin.field
                    name="current_password"
                    type="password"
                    label="Password saat ini"
                    required
                    autocomplete="current-password"
                />

                <x-admin.field
                    name="password"
                    type="password"
                    label="Password baru"
                    required
                    autocomplete="new-password"
                    hint="Minimal 8 karakter dan berbeda dari password saat ini."
                />

                <x-admin.field
                    name="password_confirmation"
                    type="password"
                    label="Ulangi password baru"
                    required
                    autocomplete="new-password"
                />

                <div class="border-t border-line pt-5">
                    <button
                        type="submit"
                        class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink"
                    >
                        <x-icon name="check" class="size-4" />
                        Simpan password
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
