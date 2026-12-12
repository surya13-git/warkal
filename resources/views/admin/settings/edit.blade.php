@use('App\Models\SiteSetting')
@use('Illuminate\Support\Facades\Storage')
@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan kedai')
@section('subheading', 'Profil, kontak, media, dan status tutup sementara.')

@section('content')
    @php
        $value = fn (string $key, ?string $default = null) => old($key, $settings[$key] ?? $default);
        $heroPath = $settings[SiteSetting::HERO_IMAGE_PATH] ?? null;
        $heroMobilePath = $settings[SiteSetting::HERO_IMAGE_MOBILE_PATH] ?? null;
        $logoPath = $settings[SiteSetting::LOGO_PATH] ?? null;
        $faviconPath = $settings[SiteSetting::FAVICON_PATH] ?? null;
        $imageUrl = fn (?string $path): ?string => filled($path) ? Storage::disk('public')->url($path) : null;
    @endphp

    <form
        method="POST"
        action="{{ route('admin.settings.update') }}"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @method('PUT')

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">Identitas</h2>
                <p class="mt-1 text-sm text-espresso-soft">Nama, tagline, dan cerita singkat kedai.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="store_name" label="Nama kedai" :value="$value(SiteSetting::STORE_NAME)" required />
                <x-admin.field name="tagline" label="Tagline" :value="$value(SiteSetting::TAGLINE)" maxlength="120" />
            </div>

            <x-admin.textarea
                name="about_text"
                label="Tentang kedai"
                :value="$value(SiteSetting::ABOUT_TEXT)"
                rows="5"
                hint="Tampil di beranda dan halaman info."
            />
        </section>

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">Kontak dan lokasi</h2>
                <p class="mt-1 text-sm text-espresso-soft">Dipakai untuk tombol WhatsApp, maps, dan halaman info.</p>
            </div>

            <x-admin.textarea name="address" label="Alamat" :value="$value(SiteSetting::ADDRESS)" rows="3" required />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="plus_code" label="Plus code" :value="$value(SiteSetting::PLUS_CODE)" placeholder="PQ24+V39" />
                <x-admin.field name="whatsapp" label="WhatsApp" :value="$value(SiteSetting::WHATSAPP)" placeholder="0812-3456-7890" hint="Nomor lokal 08xx otomatis diubah ke format internasional." />
                <x-admin.field name="phone" label="Telepon" :value="$value(SiteSetting::PHONE)" placeholder="0280 123456" hint="Opsional." />
                <x-admin.field name="email" type="email" label="Email" :value="$value(SiteSetting::EMAIL)" placeholder="halo@warkopkali.id" hint="Opsional." />
                <x-admin.field name="instagram" label="Instagram" :value="$value(SiteSetting::INSTAGRAM)" placeholder="@warkopkali" hint="Username atau URL lengkap." />
                <x-admin.field name="maps_url" type="url" label="Link Google Maps" :value="$value(SiteSetting::MAPS_URL)" placeholder="https://maps.app.goo.gl/..." />
            </div>

            <x-admin.field
                name="maps_embed_url"
                type="url"
                label="URL embed peta"
                :value="$value(SiteSetting::MAPS_EMBED_URL)"
                placeholder="https://www.google.com/maps?q=...&output=embed"
                hint="Dipakai pada iframe peta di halaman info."
            />
        </section>

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">Pesanan dan pengantaran</h2>
                <p class="mt-1 text-sm text-espresso-soft">
                    Pesanan masuk lewat WhatsApp dan tidak disimpan di database. Ongkir hanya berlaku untuk pesanan antar.
                </p>
            </div>

            <x-admin.field
                name="delivery_fee"
                type="number"
                label="Ongkir antar (Rp)"
                :value="$value(SiteSetting::DELIVERY_FEE, '0')"
                min="0"
                max="1000000"
                step="500"
                required
                hint="Isi 0 untuk gratis ongkir. Pelanggan tetap bisa memilih ambil sendiri tanpa ongkir."
            />
        </section>

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">Media</h2>
                <p class="mt-1 text-sm text-espresso-soft">Semua gambar otomatis dikonversi ke WebP. SVG dan HEIC ditolak.</p>
            </div>

            <x-admin.image-field
                name="hero_image"
                label="Foto hero beranda (desktop)"
                :current-url="$imageUrl($heroPath)"
                alt-name="hero_image_alt"
                :alt-value="$value(SiteSetting::HERO_IMAGE_ALT)"
                :alt-required="filled($heroPath) || filled($heroMobilePath)"
                remove-name="remove_hero_image"
                aspect="aspect-video"
                hint="Disarankan lanskap 16:9. Maksimal 5 MB."
            />

            <x-admin.image-field
                name="hero_image_mobile"
                label="Foto hero beranda (mobile)"
                :current-url="$imageUrl($heroMobilePath)"
                :alt-name="null"
                remove-name="remove_hero_image_mobile"
                aspect="aspect-[9/16]"
                hint="Disarankan portrait 9:16. Jika kosong, hero mobile memakai foto desktop. Maksimal 5 MB."
            />

            <div class="grid gap-6 sm:grid-cols-2">
                <x-admin.image-field
                    name="logo"
                    label="Logo"
                    :current-url="$imageUrl($logoPath)"
                    :alt-name="null"
                    remove-name="remove_logo"
                    hint="PNG transparan disarankan. Maksimal 5 MB."
                />

                <x-admin.image-field
                    name="favicon"
                    label="Favicon"
                    :current-url="$imageUrl($faviconPath)"
                    :alt-name="null"
                    remove-name="remove_favicon"
                    hint="Gunakan gambar persegi. Maksimal 5 MB."
                />
            </div>
        </section>

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">SEO dan footer</h2>
                <p class="mt-1 text-sm text-espresso-soft">Judul dan deskripsi bawaan untuk mesin pencari.</p>
            </div>

            <x-admin.field name="meta_title" label="Meta title" :value="$value(SiteSetting::META_TITLE)" maxlength="160" />
            <x-admin.textarea name="meta_description" label="Meta description" :value="$value(SiteSetting::META_DESCRIPTION)" rows="3" />
            <x-admin.field name="footer_text" label="Teks footer" :value="$value(SiteSetting::FOOTER_TEXT)" maxlength="160" />
        </section>

        <section class="space-y-5 rounded-card border border-line bg-paper p-5 sm:p-6">
            <div>
                <h2 class="font-display text-xl leading-tight">Tutup sementara</h2>
                <p class="mt-1 text-sm text-espresso-soft">Menimpa jadwal rutin tanpa mengubah jam buka.</p>
            </div>

            <x-admin.toggle
                name="is_temporarily_closed"
                label="Aktifkan tutup sementara"
                hint="Website akan menampilkan status tutup sementara."
                :checked="($settings[SiteSetting::IS_TEMPORARILY_CLOSED] ?? '0') === '1'"
            />

            <x-admin.field
                name="closed_note"
                label="Catatan tutup sementara"
                :value="$value(SiteSetting::CLOSED_NOTE)"
                maxlength="160"
                placeholder="Libur Idulfitri"
                hint="Wajib diisi saat tutup sementara aktif."
            />
        </section>

        <x-admin.form-actions :cancel="route('admin.dashboard')" submit="Simpan pengaturan" />
    </form>
@endsection
