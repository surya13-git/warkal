@php
    $isEdit = $account->exists;
    $isSelf = $isEdit && $account->is(auth()->user());
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}"
    class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-admin.field name="name" label="Nama" :value="$account->name" required />

    <x-admin.field
        name="email"
        type="email"
        label="Email"
        :value="$account->email"
        required
        hint="Dipakai untuk masuk dan menerima tautan reset password."
    />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field
            name="password"
            type="password"
            label="Password"
            :required="! $isEdit"
            autocomplete="new-password"
            hint="{{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}"
        />

        <x-admin.field
            name="password_confirmation"
            type="password"
            label="Ulangi password"
            :required="! $isEdit"
            autocomplete="new-password"
        />
    </div>

    <x-admin.toggle
        name="is_active"
        label="Akun aktif"
        hint="Hanya akun aktif yang dapat masuk ke panel admin."
        :checked="$account->is_active"
    />

    @if ($isSelf)
        <p class="rounded-input border border-amber/25 bg-amber/10 px-4 py-3 text-xs leading-relaxed text-amber">
            Ini akun yang sedang Anda pakai. Anda tidak dapat menonaktifkan akun sendiri.
        </p>
    @endif

    <x-admin.form-actions
        :cancel="route('admin.accounts.index')"
        :submit="$isEdit ? 'Simpan perubahan' : 'Tambah akun'"
    />
</form>
