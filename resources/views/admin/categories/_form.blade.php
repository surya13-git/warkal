@php
    $isEdit = $category->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
    class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field
            name="name"
            label="Nama kategori"
            :value="$category->name"
            placeholder="Kopi"
            required
            :data-slug-source="! $isEdit ? '#field-slug' : null"
        />

        <x-admin.field
            name="slug"
            label="Slug"
            :value="$category->slug"
            placeholder="kopi"
            hint="Dipakai di URL filter menu."
            required
        />
    </div>

    <x-admin.textarea
        name="description"
        label="Deskripsi singkat"
        :value="$category->description"
        rows="3"
        hint="Opsional. Tampil sebagai penjelasan kategori."
    />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field
            name="sort_order"
            type="number"
            label="Urutan"
            :value="$category->sort_order ?? 0"
            min="0"
            hint="Angka lebih kecil tampil lebih dulu."
        />

        <div class="flex items-end">
            <x-admin.toggle
                name="is_active"
                label="Tampilkan di website"
                hint="Kategori nonaktif menyembunyikan menunya dari publik."
                :checked="$category->is_active"
            />
        </div>
    </div>

    <x-admin.form-actions
        :cancel="route('admin.categories.index')"
        :submit="$isEdit ? 'Simpan perubahan' : 'Tambah kategori'"
    />
</form>
