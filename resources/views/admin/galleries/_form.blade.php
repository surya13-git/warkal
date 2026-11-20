@php
    $isEdit = $gallery->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
    enctype="multipart/form-data"
    class="space-y-6 rounded-card border border-line bg-paper p-5 sm:p-6"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-admin.image-field
        name="image"
        label="Foto galeri"
        :current-url="$gallery->image_url"
        :alt-value="$gallery->image_alt"
        :alt-required="filled($gallery->image_path)"
        aspect="aspect-[4/5]"
        hint="JPG, PNG, GIF, BMP, WebP, atau AVIF. Maksimal 5 MB. Foto otomatis diubah ke WebP."
    />

    <x-admin.field
        name="title"
        label="Judul foto"
        :value="$gallery->title"
        maxlength="120"
        placeholder="Suasana bar sore hari"
        hint="Opsional. Tampil sebagai keterangan di lightbox."
    />

    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field
            name="sort_order"
            type="number"
            label="Urutan"
            :value="$gallery->sort_order ?? 0"
            min="0"
            hint="Angka lebih kecil tampil lebih dulu."
        />

        <div class="flex items-end">
            <x-admin.toggle
                name="is_active"
                label="Tampilkan di galeri publik"
                :checked="$gallery->is_active"
            />
        </div>
    </div>

    <x-admin.form-actions
        :cancel="route('admin.galleries.index')"
        :submit="$isEdit ? 'Simpan perubahan' : 'Unggah foto'"
    />
</form>
