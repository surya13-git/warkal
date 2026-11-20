@php
    $isEdit = $menu->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
    enctype="multipart/form-data"
    class="space-y-6"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field
                name="name"
                label="Nama menu"
                :value="$menu->name"
                placeholder="Kopi Susu Warkop Kali"
                required
                :data-slug-source="! $isEdit ? '#field-slug' : null"
            />

            <x-admin.field
                name="slug"
                label="Slug"
                :value="$menu->slug"
                placeholder="kopi-susu-warkop-kali"
                hint="Dipakai di URL detail menu."
                required
            />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.select
                name="category_id"
                label="Kategori"
                :options="$categories->pluck('name', 'id')->all()"
                :selected="$menu->category_id"
                placeholder="Pilih kategori"
                required
            />

            <x-admin.field
                name="price"
                type="number"
                label="Harga (Rp)"
                :value="$menu->price"
                min="0"
                step="500"
                placeholder="18000"
                required
            />
        </div>

        <x-admin.field
            name="short_description"
            label="Deskripsi singkat"
            :value="$menu->short_description"
            maxlength="160"
            placeholder="Espresso, susu segar, dan gula aren."
            hint="Tampil di kartu menu. Maksimal 160 karakter."
        />

        <x-admin.textarea
            name="description"
            label="Deskripsi lengkap"
            :value="$menu->description"
            rows="4"
            hint="Opsional. Tampil di halaman detail menu."
        />
    </section>

    <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl leading-tight">Foto menu</h2>
            <p class="mt-1 text-sm text-espresso-soft">Gunakan foto persegi agar tampil rapi di semua halaman.</p>
        </div>

        <x-admin.image-field
            name="image"
            label="Foto menu"
            :current-url="$menu->image_url"
            :alt-value="$menu->image_alt"
            :alt-required="filled($menu->image_path)"
        />
    </section>

    <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
        <div>
            <h2 class="font-display text-xl leading-tight">Status dan urutan</h2>
            <p class="mt-1 text-sm text-espresso-soft">Atur ketersediaan, label, dan posisi menu di daftar.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.toggle
                name="is_available"
                label="Menu tersedia"
                hint="Jika dimatikan, menu tetap tampil dengan label Habis."
                :checked="$menu->is_available"
            />

            <x-admin.toggle
                name="is_featured"
                label="Tampilkan sebagai unggulan"
                hint="Menu unggulan muncul di beranda dan mendapat badge Best Seller."
                :checked="$menu->is_featured"
            />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-admin.field
                name="label"
                label="Label tambahan"
                :value="$menu->label"
                maxlength="40"
                placeholder="Baru, Favorit, dll."
                hint="Opsional. Badge kecil di kartu menu."
            />

            <x-admin.field
                name="sort_order"
                type="number"
                label="Urutan"
                :value="$menu->sort_order ?? 0"
                min="0"
                hint="Angka lebih kecil tampil lebih dulu."
            />
        </div>
    </section>

    <x-admin.form-actions
        :cancel="route('admin.menus.index')"
        :submit="$isEdit ? 'Simpan perubahan' : 'Tambah menu'"
    />
</form>
