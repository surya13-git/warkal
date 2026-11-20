# Desain — Warkop Kali Majenang Website Profil & Menu

**Versi:** 1.0 (Draft Desain)  
**Tanggal:** 20 November 2026  
**Produk:** Website profil & menu Warkop Kali Majenang, satu cabang  
**Ruang lingkup:** Paket Standard (tanpa pemesanan/pembayaran)

---

## 1. Arah Desain

Warkop Kali Majenang adalah kedai kopi di Majenang, Cilacap. Desainnya harus terasa seperti **kedai kopi lokal yang punya karakter**, bukan template kafe generik atau dashboard SaaS.

Arah yang dipilih: **editorial coffee bar** — foto suasana kedai yang gelap dan hangat, tipografi serif yang besar, kertas krem sebagai latar, dan terakota sebagai satu-satunya warna aksi. Layout dibuat lapang, foto menjadi fokus, dan elemen dekoratif dijaga minimal.

Dua hal yang membuat arah ini spesifik untuk Warkop Kali Majenang:

1. **Garis kali** — garis tipis bergelombang sebagai pemisah section, terinspirasi dari kata “Kali”. Dipakai hemat, hanya di bawah hero dan sebelum footer.
2. **Stempel Majenang** — label lokasi kecil dengan huruf renggang, seperti stempel pada kemasan kopi. Muncul di hero dan footer, bukan di semua section.

Referensi visual dari pemilik:

![Referensi halaman beranda](public/images/design-reference/home-reference.jpeg)

![Referensi halaman menu](public/images/design-reference/menu-reference.jpeg)

> Gambar di atas adalah mockup referensi, bukan aset final. Foto produk dan suasana kedai akan diganti dengan foto asli Warkop Kali Majenang.

---

## 2. Prinsip Desain

1. **Foto adalah bintangnya.** Jangan menutupi foto dengan card, shadow, atau gradient berlebihan. Biarkan foto produk dan suasana kedai bercerita.
2. **Satu warna aksi.** Terakota hanya untuk tombol utama, harga, chip aktif, dan tautan penting. Hijau khusus status buka. Amber khusus tutup sementara.
3. **Krem adalah ruang napas.** Latar krem dan paper putih hangat menjaga halaman terasa seperti kertas menu, bukan layar aplikasi.
4. **Serif untuk identitas, sans untuk bekerja.** Judul dan nama menu memakai serif. Harga, label, tombol, dan navigasi memakai sans agar cepat dibaca.
5. **Border, bukan shadow.** Hierarki dibangun dari garis tipis, jarak, dan kontras foto. Shadow hanya untuk elemen mengambang seperti dropdown.
6. **Mobile terasa seperti aplikasi, desktop terasa seperti majalah.** Bottom navigation di mobile; top navigation dan layout asimetris di desktop.
7. **Gerak secukupnya.** Satu momen saat hero muncul, sisanya tenang. Hormati `prefers-reduced-motion`.

---

## 3. Token Desain

### 3.1 Warna

| Token | Hex | Penggunaan |
|---|---|---|
| `cream` | `#F8F3E9` | Latar utama halaman |
| `paper` | `#FFFDF8` | Permukaan card, input, bottom nav |
| `espresso` | `#2B1D16` | Teks utama, overlay hero, badge gelap |
| `espresso-soft` | `#4A382E` | Teks sekunder di atas krem |
| `terracotta` | `#B24E31` | Tombol utama, badge Best Seller, chip aktif |
| `terracotta-ink` | `#9C3F26` | Harga dan tautan di atas krem |
| `terracotta-soft` | `#D98A6E` | Aksen dekoratif, garis kali, hover lembut |
| `leaf` | `#2E6B4F` | Status “Buka” |
| `amber` | `#A86A1C` | Status “Tutup sementara” |
| `muted` | `#7C6A5D` | Teks bantu, ikon nonaktif |
| `line` | `#E7DCCB` | Border, pemisah |
| `white` | `#FFFFFF` | Teks di atas warna gelap |

**Aturan kontras:**

- Espresso di atas cream: di atas 12:1.
- Putih di atas terracotta: sekitar 5,2:1.
- Terracotta-ink di atas cream: sekitar 5,4:1.
- Putih di atas leaf: sekitar 6,3:1.
- Muted di atas cream: sekitar 4,6:1 — hanya untuk teks 14 px ke atas.

Jangan memakai terracotta muda untuk teks kecil di atas krem. Gunakan `terracotta-ink`.

### 3.2 Tipografi

| Peran | Typeface | Weight | Catatan |
|---|---|---|---|
| Display / judul | **Fraunces** | 400, 600, 700 | Variable font, optical size 9–144, `SOFT 50`, `WONK 1` |
| Body / UI | **Plus Jakarta Sans** | 400, 500, 600, 700 | Typeface Indonesia, netral dan mudah dibaca |

Fallback:

```css
--font-display: "Fraunces", Georgia, "Times New Roman", serif;
--font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
```

**Skala tipe:**

| Token | Ukuran / line-height | Penggunaan |
|---|---|---|
| `display-xl` | `clamp(2.75rem, 10vw, 4.75rem)` / `0.95` | Nama “Warkop Kali Majenang” di hero |
| `display-lg` | `clamp(2.25rem, 6vw, 3.25rem)` / `1.02` | Judul halaman “Menu” |
| `heading-2` | `1.75rem` / `1.15` | “Menu Unggulan”, “Galeri” |
| `heading-3` | `1.125rem` / `1.25` | Nama menu di card |
| `body` | `1rem` / `1.6` | Paragraf, deskripsi |
| `small` | `0.875rem` / `1.5` | Harga, meta, tombol kecil |
| `micro` | `0.6875rem` / `1.2`, tracking `0.16em` | Label lokasi, badge |

Aturan:

- Panjang baris maksimal 70 karakter.
- Judul memakai `text-wrap: balance`.
- Harga memakai `font-variant-numeric: tabular-nums`.
- Jangan memakai huruf kapital untuk seluruh label. Hanya label lokasi dan badge mikro yang boleh kapital.

### 3.3 Spacing, Radius, Border, Shadow

| Token | Nilai |
|---|---|
| Gutter mobile | 20 px |
| Gutter tablet | 32 px |
| Gutter desktop | 48 px |
| Section mobile | 48 px atas/bawah |
| Section desktop | 80 px atas/bawah |
| Max width | 1180 px |
| Radius badge | 8 px |
| Radius input | 12 px |
| Radius card | 16 px |
| Radius pill | 999 px |
| Border | 1 px `line` |
| Shadow | Tidak ada, kecuali dropdown/modal `0 12px 32px rgba(43, 29, 22, 0.12)` |

### 3.4 Motion

| Interaksi | Durasi | Easing |
|---|---|---|
| Hero reveal | 600 ms | `cubic-bezier(0.22, 1, 0.36, 1)` |
| Hover foto | 500 ms | `ease-out` |
| Tombol press | 150 ms | `ease-out` |
| Chip/filter | 180 ms | `ease-out` |

- Hanya hero yang mendapat animasi masuk.
- Tidak ada fade-and-slide pada setiap section.
- `prefers-reduced-motion: reduce` mematikan transform dan animasi.

---

## 4. Layout & Wireframe

### 4.1 Mobile — Beranda

```
┌──────────────────────────────┐
│  foto bar full-bleed         │
│  WARKOP KALI         │
│  (•) Buka — sampai 00.00     │
│                              │
│  Warkop Kali Majenang                    │
│  Ngopi santai, cerita panjang│
│  [ Lihat Menu ] [ WhatsApp ] │
├──────────────────────────────┤
│  Menu Unggulan         Semua │
│  [card] [card] [card] →      │
├──────────────────────────────┤
│  Tentang singkat             │
│  ┌────────┐ ┌────────┐       │
│  │ galeri │ │ galeri │       │
│  └────────┘ └────────┘       │
├──────────────────────────────┤
│  Jam buka & lokasi           │
│  [ Lihat di Maps ]           │
├──────────────────────────────┤
│  Beranda  Menu  Galeri  Info │
└──────────────────────────────┘
```

### 4.2 Mobile — Menu

```
┌──────────────────────────────┐
│  Menu                        │
│  [ 🔍 Cari kopi, camilan... ]│
│  [Semua][Kopi][Non-Kopi][...]│
├──────────────────────────────┤
│  ┌────────┐  ┌────────┐      │
│  │ foto   │  │ foto   │      │
│  │ Best   │  │        │      │
│  └────────┘  └────────┘      │
│  Kopi Susu   Cafe Latte      │
│  Rp 18.000   Rp 22.000       │
│                              │
│  ┌────────┐  ┌────────┐      │
│  │ foto   │  │ foto   │      │
│  └────────┘  └────────┘      │
│  Americano   Espresso        │
│  Rp 15.000   Rp 12.000       │
├──────────────────────────────┤
│  Beranda  Menu  Galeri  Info │
└──────────────────────────────┘
```

### 4.3 Desktop — Beranda

```
┌──────────────────────────────────────────────────────────┐
│ WARKOP KALI      Beranda  Menu  Galeri  Info      [WhatsApp]│
├──────────────────────────────────────────────────────────┤
│                                                          │
│   foto bar full-bleed, teks di kiri bawah                 │
│   WARKOP KALI                                    │
│   (•) Buka — sampai 00.00                                │
│   Warkop Kali Majenang                                               │
│   Ngopi santai, cerita panjang.                          │
│   [ Lihat Menu ]  [ WhatsApp ]                           │
│                                                          │
├──────────────────────────────────────────────────────────┤
│ Menu Unggulan                                      Semua │
│ [ card ] [ card ] [ card ] [ card ]                      │
├──────────────────────────────────────────────────────────┤
│ Tentang (4 kolom)          │ Jam buka & lokasi (8 kolom) │
└──────────────────────────────────────────────────────────┘
```

### 4.4 Desktop — Menu

```
┌──────────────────────────────────────────────────────────┐
│ WARKOP KALI      Beranda  Menu  Galeri  Info      [WhatsApp]│
├──────────────────────────────────────────────────────────┤
│ Menu                                                     │
│ [ Cari kopi, camilan... ]                                │
│ [Semua] [Kopi] [Non-Kopi] [Camilan]                      │
│                                                          │
│ [ card ] [ card ] [ card ]                               │
│ [ card ] [ card ] [ card ]                               │
│ [ card ] [ card ] [ card ]                               │
└──────────────────────────────────────────────────────────┘
```

**Alignment:** konten kiri rata. Judul hero dan judul halaman rata kiri, bukan center. Hanya status dan badge yang berbentuk pill.

---

## 5. Komponen

### 5.1 Top Navigation (Desktop)

- Tinggi 72 px, sticky di atas.
- Latar `cream/90` dengan `backdrop-blur`, border bawah `line`.
- Wordmark “Warkop Kali Majenang” memakai Fraunces 24 px.
- Link: 14 px, weight 500, warna `espresso-soft`; aktif `espresso` + garis bawah 2 px terracotta.
- Tombol WhatsApp di kanan: pill outline espresso, ikon WhatsApp.
- Mobile: top navigation diganti bottom navigation.

### 5.2 Hero

- Full-bleed, tinggi `78svh` mobile dan `72vh` desktop.
- Foto suasana bar/kedai, `object-cover`, overlay gradient dari espresso di bawah.
- Urutan konten: label lokasi → status pill → nama kedai → tagline → dua tombol.
- Nama kedai memakai Fraunces, ukuran besar, tracking sedikit rapat.
- Satu animasi reveal saat load: naik 12 px + fade 600 ms.

### 5.3 Status Buka/Tutup

| Status | Tampilan |
|---|---|
| Buka | Pill `leaf`, teks putih, dot putih: `Buka — sampai 00.00` |
| Tutup | Pill `espresso/10`, teks espresso, dot muted: `Tutup — buka besok 08.00` |
| Tutup sementara | Pill `amber`, teks putih: `Tutup sementara — <catatan>` |

- Tinggi minimum 32 px, padding horizontal 12 px.
- Jangan memberi animasi pulse pada dot.

### 5.4 Search & Category Chips

- Search: input pill, tinggi 48 px, latar `paper`, border `line`, ikon kaca pembesar di kiri.
- Placeholder: `Cari kopi, camilan...`
- Chips: horizontal scroll, tinggi 40 px, gap 8 px.
- Aktif: latar `terracotta`, teks putih.
- Nonaktif: latar `paper`, border `line`, teks `espresso/80`.
- Sembunyikan scrollbar, tetapi tetap bisa di-scroll dan dioperasikan keyboard.

### 5.5 Menu Card

- Grid 2 kolom mobile, 3 kolom tablet, 3–4 kolom desktop.
- Foto `aspect-square`, radius 16 px, `object-cover`.
- Tidak ada card putih, shadow, atau border di sekeliling foto.
- Nama menu: Fraunces 18 px, espresso.
- Harga: Plus Jakarta Sans 14 px, weight 600, `terracotta-ink`, tabular.
- Badge `Best Seller`: terracotta, teks putih, 11 px, radius 8 px, posisi kiri atas.
- Status `Habis`: overlay espresso 45%, teks putih “Habis”, foto grayscale/opacity 60%.
- Hover desktop: foto scale 1.02, tanpa menggeser layout.
- Seluruh card dapat diklik; focus ring terlihat.

### 5.6 Tombol

| Varian | Tampilan | Penggunaan |
|---|---|---|
| Primary | Pill terracotta, teks putih, ikon 18 px | “Lihat Menu”, “Kirim”, “Simpan” |
| Secondary | Pill transparan, border espresso 1.5 px, teks espresso | “WhatsApp”, “Batal” |
| Ghost | Teks terracotta-ink, underline saat hover | “Semua”, “Lihat semua” |

- Tinggi minimum 48 px untuk aksi utama, 44 px untuk aksi sekunder.
- Label memakai kata kerja: “Lihat Menu”, bukan “Selengkapnya”.
- Jangan menambahkan panah `→` ke semua tautan.

### 5.7 Section Header

- Judul Fraunces 28 px di kiri.
- Tautan “Semua” di kanan, 14 px, `terracotta-ink`, weight 600.
- Jarak bawah 20 px.
- Tidak memakai label all-caps di atas judul.

### 5.8 Bottom Navigation (Mobile)

- 4 item: Beranda, Menu, Galeri, Info.
- Ikon garis 22 px + label 11 px.
- Aktif: terracotta-ink; nonaktif: muted.
- Latar `paper/95`, border atas `line`, `backdrop-blur`.
- Padding bawah mengikuti `env(safe-area-inset-bottom)`.
- Konten halaman wajib memiliki padding bawah agar tidak tertutup nav.

### 5.9 Info & Lokasi

- Jam buka ditampilkan sebagai tabel dua kolom; hari ini ditandai terracotta.
- Alamat lengkap, plus code, dan tombol “Buka di Maps”.
- Peta statis atau embed maps dengan border radius 16 px.
- Tombol WhatsApp sebagai aksi utama.

### 5.10 Galeri

- Grid 2 kolom mobile, 3 kolom desktop.
- Tanpa card, tanpa caption wajib.
- Foto `aspect-[4/5]` atau `aspect-square` secara konsisten.
- Klik foto membuka lightbox sederhana; fokus keyboard terperangkap di lightbox.

### 5.11 Empty State & 404

- Empty menu: “Belum ada menu di kategori ini.” + tautan “Lihat semua menu”.
- Pencarian kosong: “Menu tidak ditemukan. Coba kata lain atau lihat semua menu.”
- 404: “Halaman ini tidak ada.” + tombol “Kembali ke beranda”.
- Nada tenang, tidak memakai ilustrasi kartun.

---

## 6. Copywriting

| Elemen | Contoh |
|---|---|
| Label lokasi | `WARKOP KALI` |
| Tagline | `Ngopi santai, cerita panjang.` |
| Tombol utama | `Lihat Menu` |
| Tombol sekunder | `WhatsApp` |
| Judul section | `Menu Unggulan` |
| Tautan section | `Semua` |
| Placeholder pencarian | `Cari kopi, camilan...` |
| Status buka | `Buka — sampai 00.00` |
| Status tutup | `Tutup — buka besok 08.00` |
| Status tutup sementara | `Tutup sementara — libur nasional` |
| Menu habis | `Habis` |
| Info | `Datang dan ngopi langsung` |
| Alamat | `PQ24+V39, Cigobang, Jenang, Kec. Majenang, Kabupaten Cilacap, Jawa Tengah 53257` |
| Footer | `Warkop Kali Majenang — Cilacap.` |

**Contoh data menu untuk prototipe:**

| Menu | Harga | Kategori | Badge |
|---|---|---|---|
| Kopi Susu Warkop Kali | Rp 18.000 | Kopi | Best Seller |
| Cafe Latte | Rp 22.000 | Kopi | — |
| Americano | Rp 15.000 | Kopi | — |
| Espresso | Rp 12.000 | Kopi | — |
| Camilan | Rp 10.000+ | Camilan | — |

Gunakan data ini hanya untuk desain/prototipe; data final diisi admin.

---

## 7. Aksesibilitas

- Kontras teks memenuhi WCAG AA.
- Focus ring 2 px espresso dengan offset 2 px; terlihat di latar krem dan foto.
- Semua gambar memiliki alt text deskriptif.
- Touch target minimal 44×44 px.
- Navigasi dapat digunakan dengan keyboard.
- Gunakan elemen semantik: `header`, `nav`, `main`, `section`, `footer`, `h1`–`h3`.
- Tambahkan skip link “Lewati ke konten”.
- Status buka/tutup tidak hanya dibedakan lewat warna; ada teks.
- Hormati `prefers-reduced-motion`.
- Form search memiliki label yang terlihat atau `aria-label`.

---

## 8. Performa & Aset

- Semua gambar diunggah sebagai WebP oleh sistem.
- Gunakan `srcset` dan `sizes` untuk foto menu dan galeri.
- Hero image: `fetchpriority="high"`, tanpa lazy load.
- Gambar lain: `loading="lazy"` dan `decoding="async"`.
- Font: self-host Fraunces dan Plus Jakarta Sans, subset Latin, `font-display: swap`.
- Hindari JavaScript framework tambahan; filter kategori dan pencarian dapat memakai form GET server-side.
- Animasi memakai CSS; tidak ada library animasi.

---

## 9. Implementasi Tailwind

Tambahkan token ke `resources/css/app.css`:

```css
@import url("https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght,SOFT,WONK@9..144,400..700,50,1&family=Plus+Jakarta+Sans:wght@400..700&display=swap");
@import "tailwindcss";

@theme {
  --color-cream: #f8f3e9;
  --color-paper: #fffdf8;
  --color-espresso: #2b1d16;
  --color-espresso-soft: #4a382e;
  --color-terracotta: #b24e31;
  --color-terracotta-ink: #9c3f26;
  --color-terracotta-soft: #d98a6e;
  --color-leaf: #2e6b4f;
  --color-amber: #a86a1c;
  --color-muted: #7c6a5d;
  --color-line: #e7dccb;

  --font-display: "Fraunces", Georgia, "Times New Roman", serif;
  --font-sans: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
}
```

> Untuk produksi, unduh dan host font sendiri melalui Vite. Import Google Fonts di atas hanya untuk prototipe.

### 9.1 Contoh Hero

```html
<section class="relative isolate min-h-[78svh] overflow-hidden bg-espresso text-cream">
    <img
        src="{{ asset('images/hero-bar.webp') }}"
        alt="Suasana bar Warkop Kali Majenang dengan lampu gantung dan mesin espresso"
        class="absolute inset-0 -z-10 h-full w-full object-cover"
        fetchpriority="high"
    >
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-espresso via-espresso/45 to-espresso/10"></div>

    <div class="mx-auto flex min-h-[78svh] max-w-[1180px] flex-col justify-end px-5 pb-8 pt-24 md:px-8 md:pb-14">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-cream/65">
            WARKOP KALI
        </p>

        <span class="mt-3 inline-flex w-fit items-center gap-2 rounded-full bg-leaf px-3 py-1.5 text-xs font-semibold text-white">
            <span class="size-1.5 rounded-full bg-white"></span>
            Buka — sampai 00.00
        </span>

        <h1 class="mt-4 font-display text-[clamp(2.75rem,10vw,4.75rem)] leading-[0.95] tracking-[-0.02em]">
            Warkop Kali Majenang
        </h1>

        <p class="mt-2 max-w-[26ch] text-base leading-relaxed text-cream/80 md:text-lg">
            Ngopi santai, cerita panjang.
        </p>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('menu.index') }}"
               class="inline-flex min-h-12 items-center gap-2 rounded-full bg-terracotta px-5 text-sm font-semibold text-white transition hover:bg-terracotta-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cream">
                Lihat Menu
            </a>
            <a href="https://wa.me/62812xxxxxxx"
               class="inline-flex min-h-12 items-center gap-2 rounded-full border border-cream/40 px-5 text-sm font-semibold text-cream transition hover:bg-cream/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cream">
                WhatsApp
            </a>
        </div>
    </div>
</section>
```

### 9.2 Contoh Menu Card

```html
<article class="group">
    <a href="{{ route('menu.show', $menu) }}"
       class="block focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-espresso">
        <div class="relative aspect-square overflow-hidden rounded-2xl bg-line">
            <img
                src="{{ $menu->image_url }}"
                alt="{{ $menu->name }}"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02] {{ $menu->is_available ? '' : 'opacity-60 grayscale' }}"
            >

            @if ($menu->is_featured)
                <span class="absolute left-3 top-3 rounded-md bg-terracotta px-2 py-1 text-[11px] font-semibold leading-none text-white">
                    Best Seller
                </span>
            @endif

            @unless ($menu->is_available)
                <span class="absolute inset-0 grid place-items-center bg-espresso/45 text-sm font-semibold text-white">
                    Habis
                </span>
            @endunless
        </div>

        <h3 class="mt-3 font-display text-lg leading-tight text-espresso">
            {{ $menu->name }}
        </h3>
        <p class="mt-1 text-sm font-semibold tabular-nums text-terracotta-ink">
            Rp {{ number_format($menu->price, 0, ',', '.') }}
        </p>
    </a>
</article>
```

### 9.3 Contoh Category Chips

```html
<nav class="flex gap-2 overflow-x-auto pb-1 [scrollbar-width:none]" aria-label="Kategori menu">
    <a href="{{ route('menu.index') }}"
       class="shrink-0 rounded-full bg-terracotta px-4 py-2 text-sm font-semibold text-white"
       aria-current="page">
        Semua
    </a>

    @foreach ($categories as $category)
        <a href="{{ route('menu.index', ['kategori' => $category->slug]) }}"
           class="shrink-0 rounded-full border border-line bg-paper px-4 py-2 text-sm font-medium text-espresso/80 transition hover:border-espresso/30">
            {{ $category->name }}
        </a>
    @endforeach
</nav>
```

### 9.4 Contoh Bottom Navigation

```html
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-paper/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden"
     aria-label="Navigasi utama">
    <div class="grid grid-cols-4">
        <a href="{{ route('home') }}"
           @if (request()->routeIs('home')) aria-current="page" @endif
           class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium text-muted aria-[current=page]:text-terracotta-ink">
            <svg class="size-[22px]" aria-hidden="true"><!-- ikon home --></svg>
            Beranda
        </a>

        <a href="{{ route('menu.index') }}"
           @if (request()->routeIs('menu.*')) aria-current="page" @endif
           class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium text-muted aria-[current=page]:text-terracotta-ink">
            <svg class="size-[22px]" aria-hidden="true"><!-- ikon cup --></svg>
            Menu
        </a>

        <a href="{{ route('gallery') }}"
           @if (request()->routeIs('gallery')) aria-current="page" @endif
           class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium text-muted aria-[current=page]:text-terracotta-ink">
            <svg class="size-[22px]" aria-hidden="true"><!-- ikon image --></svg>
            Galeri
        </a>

        <a href="{{ route('info') }}"
           @if (request()->routeIs('info')) aria-current="page" @endif
           class="flex min-h-16 flex-col items-center justify-center gap-1 text-[11px] font-medium text-muted aria-[current=page]:text-terracotta-ink">
            <svg class="size-[22px]" aria-hidden="true"><!-- ikon map pin --></svg>
            Info
        </a>
    </div>
</nav>
```

---

## 10. Do & Don't

### Do

- Gunakan foto asli Warkop Kali Majenang; utamakan suasana bar, produk, dan detail seperti cangkir atau biji kopi.
- Beri ruang kosong yang cukup di sekitar judul dan foto.
- Gunakan terracotta hanya untuk aksi dan harga.
- Pertahankan satu set ikon garis (Lucide) dengan ketebalan konsisten.
- Uji di layar 360 px dan 390 px sebelum desktop.
- Sediakan fallback gambar dan alt text.

### Don't

- Jangan memakai card putih dengan shadow lembut untuk setiap konten.
- Jangan memakai gradient dekoratif selain overlay foto hero.
- Jangan memakai biru/ungu default atau warna neon.
- Jangan memakai all-caps di semua label.
- Jangan menambahkan animasi pada setiap section.
- Jangan mencampur ikon filled dan outline.
- Jangan menaruh teks panjang di atas foto tanpa overlay yang cukup.

---

## 11. Checklist QA Desain

- [ ] Hero tampil baik di 360 px, 390 px, 768 px, dan 1440 px.
- [ ] Status buka/tutup terbaca jelas dan sesuai jam operasional.
- [ ] Bottom nav tidak menutupi konten terakhir.
- [ ] Semua foto berformat WebP dan memiliki alt text.
- [ ] Harga memakai format Rupiah dan tabular numbers.
- [ ] Kontras teks memenuhi WCAG AA.
- [ ] Focus ring terlihat pada tombol, chip, card, dan input.
- [ ] Pencarian dan filter dapat digunakan dengan keyboard.
- [ ] Empty state dan 404 memiliki arahan yang jelas.
- [ ] `prefers-reduced-motion` menonaktifkan animasi.
- [ ] Tidak ada shadow atau gradient di luar aturan.
- [ ] Font dimuat tanpa layout shift.
