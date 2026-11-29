# PRD — Warkop Kali Majenang Website Profil & Menu (Paket Standard)

## 1. Informasi Dokumen

| Item | Keterangan |
|---|---|
| Nama Produk | Warkop Kali Majenang — Website Profil & Menu |
| Paket | Standard |
| Versi | 1.1 |
| Tanggal | 29 November 2026 |
| Status | Final Draft — revisi keranjang & checkout |
| Pemilik Produk | Pemilik Warkop Kali Majenang |
| Platform | Website responsif (Android & iOS) |
| Bahasa | Bahasa Indonesia |
| Teknologi | Laravel 13, PHP 8.3, Tailwind CSS 4, Vite 8 |

### 1.1 Informasi Kedai

| Item | Keterangan |
|---|---|
| Nama Kedai | Warkop Kali Majenang |
| Alamat | PQ24+V39, Cigobang, Jenang, Kec. Majenang, Kabupaten Cilacap, Jawa Tengah 53257 |
| Plus Code | PQ24+V39 |
| Tautan Maps | https://www.google.com/maps/search/?api=1&query=PQ24%2BV39%2C%20Cigobang%2C%20Jenang%2C%20Kec.%20Majenang%2C%20Kabupaten%20Cilacap%2C%20Jawa%20Tengah%2053257 |
| Jam Buka | Lihat 1.2 Jam Operasional |
| WhatsApp | Diisi melalui pengaturan admin |

### 1.2 Jam Operasional

| Hari | Jam Buka |
|---|---|
| Senin | 08.00–00.00 |
| Selasa | 08.00–00.00 |
| Rabu | 08.00–00.00 |
| Kamis | 08.00–00.00 |
| Jumat | 08.00–00.00 |
| Sabtu | 08.00–00.00 |
| Minggu | 13.30–00.00 |

Catatan: `00.00` berarti kedai tutup tepat tengah malam, bukan buka 24 jam.

### 1.3 Riwayat Revisi

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1.0 | 20 November 2026 | Dokumen awal. |
| 1.1 | 29 November 2026 | Menambahkan keranjang & checkout via WhatsApp (antar/ambil, COD, ongkir tetap). |

## 2. Ringkasan Eksekutif

Warkop Kali Majenang membutuhkan website resmi yang menampilkan profil kedai, menu, harga, galeri, jam buka, lokasi, dan kontak. Website menjadi sumber informasi utama bagi pelanggan dan dikelola sendiri oleh admin melalui panel admin.

Paket Standard berfokus pada **informasi, katalog menu, dan pemesanan sederhana via WhatsApp**. Pelanggan dapat menambahkan menu ke keranjang, memilih antar atau ambil di kedai, lalu mengirim ringkasan pesanan melalui WhatsApp. Tidak ada pembayaran online, payment gateway, akun pelanggan, pelacakan pesanan, atau laporan transaksi pada paket ini.

## 3. Latar Belakang & Masalah

- Informasi menu dan harga tersebar di media sosial sehingga cepat usang.
- Pelanggan sulit mengetahui jam buka, lokasi, dan menu yang tersedia.
- Admin membutuhkan cara cepat memperbarui menu tanpa mengubah kode.
- Kedai belum memiliki website resmi yang konsisten dengan identitas brand.
- Foto produk berukuran besar memperlambat akses website, terutama di jaringan seluler.

## 4. Tujuan & Non-Tujuan

### 4.1 Tujuan

- Menyediakan satu sumber informasi resmi tentang Warkop Kali Majenang.
- Memudahkan pelanggan melihat menu, harga, foto, dan status ketersediaan.
- Memudahkan pelanggan memesan antar atau ambil di kedai melalui keranjang dan WhatsApp.
- Meningkatkan kunjungan ke kedai dan interaksi melalui WhatsApp.
- Memungkinkan admin memperbarui konten dalam hitungan menit.
- Menjaga performa dan tampilan tetap baik di Android maupun iOS.
- Memastikan seluruh gambar yang diunggah admin otomatis dikonversi ke WebP.

### 4.2 Non-Tujuan

- Pembayaran online, QRIS, atau payment gateway.
- Pelacakan pesanan (tracking) dan integrasi kurir pihak ketiga.
- Penyimpanan riwayat pesanan di database.
- Laporan penjualan/keuangan.
- Akun pelanggan, loyalty, ulasan, dan reservasi.
- Halaman promo, berita, atau blog terpisah.
- Multi-cabang.
- Aplikasi native Android/iOS.
- Multi-bahasa.
- Integrasi API WhatsApp otomatis.

## 5. Target Pengguna & Persona

| Pengguna | Kebutuhan Utama | Tingkat Teknis |
|---|---|---|
| Pelanggan | Melihat menu, harga, foto, jam buka, lokasi, serta memesan antar/ambil via WhatsApp dengan cepat | Rendah |
| Admin/Owner | Memperbarui menu, kategori, konten, galeri, dan jam buka tanpa developer | Menengah |

Jumlah akun admin dibatasi maksimal **5 akun aktif**. Semua akun menggunakan role `admin`.

## 6. Ruang Lingkup

### 6.1 Termasuk dalam Lingkup

- Website publik responsif: beranda, menu, detail menu, tentang, galeri, lokasi & jam buka, kontak.
- Keranjang belanja dan checkout via WhatsApp, termasuk pilihan antar atau ambil di kedai serta pembayaran COD.
- Ongkir antar berupa nominal tetap yang diatur admin.
- Panel admin untuk mengelola kategori, menu, konten profil, galeri, jam buka, dan akun admin.
- Autentikasi admin, termasuk lupa password via email.
- Status buka/tutup otomatis berdasarkan jam operasional.
- Konversi otomatis seluruh gambar yang diunggah admin ke WebP, tanpa pengecualian.
- SEO dasar dan metadata halaman.
- Pengujian otomatis untuk alur kritis.

### 6.2 Di Luar Lingkup

- Pembayaran online/payment gateway.
- Pelacakan pesanan dan integrasi kurir pihak ketiga.
- Penyimpanan riwayat pesanan di database.
- Halaman promo/berita terpisah.
- Akun pelanggan.
- Laporan penjualan.
- Integrasi media sosial otomatis.
- Multi-bahasa.
- Aplikasi mobile native.
- Multi-cabang.

## 7. Alur Pengguna

### 7.1 Alur Pelanggan

1. Pelanggan membuka beranda dan melihat highlight kedai serta menu unggulan.
2. Pelanggan membuka halaman menu, memfilter kategori, atau mencari menu.
3. Pelanggan membuka detail menu untuk melihat foto, deskripsi, dan harga.
4. Pelanggan menambahkan menu ke keranjang dan membuka halaman keranjang.
5. Pelanggan memilih antar atau ambil di kedai, mengisi data penerima, lalu mengirim pesanan melalui WhatsApp.
6. Pelanggan melihat status buka/tutup, jam operasional, dan lokasi.
7. Pelanggan menghubungi kedai melalui WhatsApp atau membuka lokasi di maps.

### 7.2 Alur Admin

1. Admin login ke panel admin.
2. Admin menambah atau mengubah kategori dan menu.
3. Admin mengatur ongkir antar melalui halaman Pengaturan.
4. Admin memperbarui konten profil, jam buka, dan galeri.
5. Perubahan langsung tampil di website publik.
6. Pesanan masuk melalui WhatsApp; admin mengonfirmasi dan memproses pesanan.
7. Jika lupa password, admin meminta tautan reset melalui email.

## 8. Kebutuhan Fungsional

### 8.1 Halaman Publik

| Fitur | Deskripsi |
|---|---|
| Beranda | Hero dengan identitas kedai, menu unggulan, tentang singkat, galeri, jam buka, lokasi, dan CTA WhatsApp |
| Menu | Daftar menu per kategori, pencarian, filter kategori, badge “Best Seller”, label “Habis” |
| Detail Menu | Foto, nama, deskripsi, harga, kategori, status ketersediaan, CTA WhatsApp, dan tombol tambah ke keranjang |
| Keranjang | Daftar item, ubah jumlah, hapus item, subtotal, dan lanjut ke checkout |
| Checkout | Pilih antar atau ambil di kedai, isi data penerima, alamat, catatan, lihat ongkir dan total, lalu kirim pesanan via WhatsApp |
| Konfirmasi Pesanan | Ringkasan pesanan dan tombol untuk mengirim pesan WhatsApp |
| Tentang | Profil kedai, cerita singkat, dan keunggulan |
| Galeri | Grid foto suasana/produk dengan tampilan responsif |
| Lokasi & Jam Buka | Alamat, tautan/embed maps, jam buka per hari, status buka/tutup otomatis |
| Kontak | WhatsApp, telepon, Instagram, email (opsional) |
| Halaman 404 | Tampilan ramah dengan tautan kembali ke beranda |

### 8.2 Panel Admin

| Fitur | Deskripsi |
|---|---|
| Autentikasi | Login, logout, ganti password, lupa password via email |
| Dashboard | Ringkasan jumlah menu, kategori, menu habis, menu unggulan, dan status kedai |
| Kategori | CRUD nama, slug, deskripsi, urutan, status aktif |
| Menu | CRUD nama, slug, kategori, deskripsi singkat, deskripsi lengkap, harga, foto, status tersedia, unggulan, label, urutan |
| Konten Profil | Nama kedai, tagline, deskripsi, logo, favicon, alamat, plus code, link maps, kontak, sosial media |
| Jam Buka | Atur jam buka/tutup per hari, tandai hari libur |
| Tutup Sementara | Aktifkan/nonaktifkan tutup sementara beserta catatan |
| Galeri | Upload, hapus, urutkan, aktif/nonaktifkan |
| Pengaturan | Meta title/description default, teks footer, tautan WhatsApp, dan ongkir antar |
| Akun Admin | Kelola maksimal 5 akun admin aktif, termasuk menonaktifkan akun |

> Pesanan tidak ditampilkan di panel admin karena tidak disimpan ke database. Admin menerima dan mengonfirmasi pesanan melalui WhatsApp.

### 8.3 Status Buka/Tutup Otomatis

- Dihitung berdasarkan data `opening_hours` dan zona waktu **Asia/Jakarta**.
- Jadwal rutin saat ini:
  - Senin–Sabtu: 08.00–00.00
  - Minggu: 13.30–00.00
- `close_time` pukul `00:00` diperlakukan sebagai akhir hari (24:00), bukan buka 24 jam.
- Mendukung jam operasional yang melewati tengah malam (mis. 18:00–02:00) untuk perubahan jadwal di masa depan.
- Contoh tampilan:
  - `Buka — sampai 00.00`
  - `Tutup — buka besok 08.00`
  - `Tutup sementara — <catatan admin>`
- Admin dapat mengaktifkan **Tutup Sementara** tanpa mengubah jadwal rutin.
- Jika semua hari ditandai tutup, status menampilkan “Tutup”.
- Perhitungan dilakukan saat halaman dimuat; tidak memerlukan cron.

**Aturan batas waktu:**

- Toko dianggap buka jika `open_time <= waktu sekarang < close_time`.
- Untuk `close_time = 00:00`, batas akhir dianggap `24:00` pada hari yang sama.
- Pada jam tutup tepat, status menjadi tutup.
- Untuk jadwal lewat tengah malam (`close_time < open_time` dan bukan `00:00`), rentang berlaku sampai dini hari hari berikutnya.

### 8.4 Lupa Password via Email

- Tersedia di halaman login admin.
- Admin memasukkan email terdaftar.
- Sistem mengirim tautan reset dengan masa berlaku **60 menit** dan hanya bisa dipakai sekali.
- Respons halaman selalu generik untuk mencegah penebakan email.
- Rate limit: maksimal 1 permintaan per 60 detik per email/IP.
- Token kedaluwarsa atau tidak valid menampilkan pesan yang jelas.
- Hanya akun admin aktif yang dapat mereset password.
- Email dikirim dalam Bahasa Indonesia dengan nama pengirim Warkop Kali Majenang.

### 8.5 Upload & Konversi Gambar

- **Seluruh gambar yang diunggah admin wajib dikonversi ke WebP di server. Tidak ada pengecualian.**
- Cakupan: foto menu, galeri, hero, logo, favicon, gambar konten, dan semua field gambar di panel admin.
- Format sumber yang didukung: JPG, JPEG, PNG, GIF (frame pertama), BMP, WebP, dan AVIF.
- GIF animasi hanya diproses pada frame pertama; animasi tidak dipertahankan pada paket ini.
- Format di luar daftar, termasuk SVG dan HEIC/HEIF, ditolak dengan pesan validasi yang jelas.
- Tidak ada file gambar sumber yang disimpan permanen; file asli dihapus setelah konversi berhasil.
- Validasi: MIME asli, ukuran maksimal 5 MB, dimensi maksimal 6000 px.
- Proses:
  1. Validasi file.
  2. Resize sisi terpanjang maksimal 1600 px.
  3. Konversi ke WebP kualitas 80–85; logo dan favicon memakai kualitas lebih tinggi agar tetap tajam.
  4. Hapus metadata.
  5. Simpan dengan nama unik (UUID/hash) berekstensi `.webp`.
  6. Hapus file asli setelah konversi berhasil.
- Thumbnail juga dibuat dalam WebP.
- Alt text wajib diisi untuk gambar menu dan galeri.
- Logo dan favicon juga disimpan sebagai WebP; tidak ada file PNG/ICO hasil upload yang dipertahankan.
- Tidak boleh ada file gambar non-WebP di storage public untuk konten yang diunggah admin.

### 8.6 Keranjang & Checkout via WhatsApp

- Keranjang disimpan di session Laravel; pelanggan tidak perlu membuat akun.
- Pelanggan dapat menambahkan menu yang tersedia, mengubah jumlah (1–20 per item), dan menghapus item.
- Harga selalu diambil ulang dari database saat halaman dimuat dan saat checkout; harga dari browser tidak dipercaya.
- Menu yang habis, dihapus, atau kategorinya nonaktif otomatis dikeluarkan dari keranjang dengan pemberitahuan.
- Tombol tambah ke keranjang hanya ditampilkan di area menu (halaman menu dan detail menu), bukan di header global atau bottom navigation.
- Bar keranjang melayang menampilkan jumlah item dan subtotal, serta tautan ke halaman keranjang.
- Checkout hanya tersedia saat status kedai **Buka**. Jika kedai tutup atau tutup sementara, tombol tambah dan checkout nonaktif, dengan pesan: **“Mohon maaf toko sudah tutup, silakan pesan kembali nanti.”**
- Pilihan pemenuhan:
  - **Antar:** wajib mengisi alamat; dikenai ongkir tetap dari pengaturan admin.
  - **Ambil di kedai:** tanpa ongkir.
- Ongkir antar bernilai nominal tetap. Jika nilainya 0, tampil “Gratis”.
- Pembayaran menggunakan **COD**: bayar saat antar atau bayar di kedai. Tidak ada pembayaran online.
- Data pelanggan: nama (wajib), nomor WhatsApp (opsional), alamat (wajib jika antar), dan catatan (opsional).
- Checkout menghasilkan ringkasan pesanan dan membuka WhatsApp kedai dengan pesan yang sudah terformat.
- Keranjang dikosongkan setelah checkout dibuat; ringkasan tetap tersedia di halaman konfirmasi.
- Pesanan tidak disimpan ke database; WhatsApp menjadi kanal konfirmasi dan arsip percakapan.
- Jika nomor WhatsApp kedai belum diatur, checkout dinonaktifkan dan pelanggan diarahkan ke halaman info.
- Halaman keranjang dan checkout diberi `noindex` agar tidak masuk mesin pencari.

**Contoh format pesan WhatsApp (antar):**

```text
Halo Warkop Kali Majenang, saya mau pesan antar:

1. Kopi Susu x2 — Rp 36.000
2. Pisang Goreng x1 — Rp 15.000

Subtotal: Rp 51.000
Ongkir: Rp 5.000
Total: Rp 56.000

Nama: Budi
WhatsApp: 0812-3456-7890
Alamat: Jl. Contoh No. 1, Majenang
Catatan: Kopi tanpa gula.

Pembayaran: Bayar saat antar (COD).
```

**Contoh format pesan WhatsApp (ambil di kedai):**

```text
Halo Warkop Kali Majenang, saya mau pesan untuk diambil di kedai:

1. Kopi Susu x2 — Rp 36.000
2. Pisang Goreng x1 — Rp 15.000

Total: Rp 51.000

Nama: Budi
Catatan: Diambil sekitar pukul 19.00.

Pembayaran: Bayar di kedai (COD).
```

## 9. User Story & Acceptance Criteria

### US-01 — Melihat menu per kategori

Sebagai pelanggan, saya ingin melihat menu berdasarkan kategori agar mudah menemukan produk.

- Kategori tampil sesuai urutan yang diatur admin.
- Filter kategori dan pencarian bekerja dengan benar.
- Menu yang tidak aktif atau habis diberi label yang jelas.
- Halaman tetap responsif di layar 360 px.

### US-02 — Melihat detail menu

Sebagai pelanggan, saya ingin melihat foto, deskripsi, dan harga menu.

- Harga tampil dalam format Rupiah (`Rp 25.000`).
- Gambar tampil proporsional, tidak pecah, dan dimuat secara lazy.
- CTA WhatsApp menggunakan nomor dari pengaturan.
- Menu yang tidak tersedia tidak menampilkan CTA pemesanan.

### US-03 — Mengetahui status, lokasi, dan jam buka

Sebagai pelanggan, saya ingin tahu apakah kedai sedang buka dan di mana lokasinya.

- Status buka/tutup berubah tepat pada jam buka/tutup.
- Senin–Sabtu buka pukul 08.00; Minggu buka pukul 13.30.
- Pukul 00.00 status berubah menjadi tutup, bukan buka 24 jam.
- Jadwal lewat tengah malam dihitung dengan benar jika dikonfigurasi.
- Tutup sementara mengalahkan jadwal rutin.
- Alamat dan plus code tampil sesuai pengaturan admin.
- Tautan maps dapat dibuka di Android dan iOS.
- Jam buka ditampilkan per hari.

### US-04 — Admin mengelola menu

Sebagai admin, saya ingin menambah atau mengubah menu tanpa bantuan developer.

- Admin dapat membuat, mengubah, dan menonaktifkan kategori/menu.
- Validasi harga, kategori, dan upload gambar berjalan.
- Perubahan langsung tampil di halaman publik.
- Admin dapat menandai menu habis/tersedia.

### US-05 — Admin mengelola konten

Sebagai admin, saya ingin memperbarui profil, jam buka, dan galeri.

- Perubahan tercermin di beranda dan halaman terkait.
- Logo dan favicon dapat diganti.
- Galeri dapat diurutkan dan dinonaktifkan.
- Jam buka dapat diubah per hari.

### US-06 — Admin mereset password

Sebagai admin, saya ingin mereset password melalui email jika lupa.

- Email terdaftar menerima tautan reset.
- Email tidak terdaftar tidak membocorkan status akun.
- Tautan kedaluwarsa ditolak.
- Password baru dapat dipakai login.
- Token tidak bisa dipakai dua kali.
- Permintaan berulang terlalu cepat dibatasi.

### US-07 — Batas akun admin

Sebagai owner, saya ingin membatasi jumlah akun admin agar akses tetap terkontrol.

- Maksimal 5 akun admin aktif.
- Admin tidak dapat menonaktifkan akun terakhir yang aktif.
- Akun nonaktif tidak dapat login atau mereset password.

### US-08 — Konversi semua gambar ke WebP

Sebagai admin, saya ingin semua gambar yang saya unggah otomatis dikonversi ke WebP.

- Semua field gambar (menu, galeri, hero, logo, favicon, dan konten) menyimpan hasil sebagai `.webp`.
- File JPG, JPEG, PNG, GIF, BMP, WebP, dan AVIF berhasil dikonversi.
- File asli tidak disimpan permanen.
- Tidak ada file gambar non-WebP di storage public untuk unggahan admin.
- Gambar tampil benar di halaman publik dan admin.
- File SVG dan format tidak didukung ditolak dengan pesan validasi.
- Ukuran file berlebih ditolak.
- Logo dan favicon tetap tajam setelah konversi.

### US-09 — Memesan melalui keranjang dan WhatsApp

Sebagai pelanggan, saya ingin menambahkan menu ke keranjang dan mengirim pesanan lewat WhatsApp agar bisa memesan antar atau ambil di kedai tanpa membuat akun.

- Menu yang tersedia dapat ditambahkan ke keranjang dari halaman menu atau detail menu.
- Jumlah dapat diubah antara 1–20 dan item dapat dihapus.
- Subtotal, ongkir, dan total dihitung dengan benar.
- Antar mewajibkan alamat; ambil di kedai tidak dikenai ongkir.
- Checkout menghasilkan pesan WhatsApp berisi item, total, data penerima, dan metode pembayaran COD.
- Saat kedai tutup, tombol tambah dan checkout nonaktif dengan pesan yang jelas.
- Keranjang kosong setelah checkout dibuat, sementara ringkasan tetap tampil di halaman konfirmasi.
- Harga dan ketersediaan menu diverifikasi ulang di server.

### US-10 — Admin mengatur ongkir antar

Sebagai admin, saya ingin mengatur ongkir antar agar total pesanan pelanggan sesuai dengan kebijakan kedai.

- Admin dapat mengisi nominal ongkir pada halaman Pengaturan.
- Nilai 0 berarti gratis ongkir.
- Perubahan ongkir langsung dipakai pada checkout berikutnya.
- Nominal ongkir tampil di ringkasan checkout dan pesan WhatsApp.

## 10. Kebutuhan Non-Fungsional

### 10.1 Responsif & Kompatibilitas

- Nyaman digunakan pada lebar 360 px hingga 1440 px.
- Diuji pada Chrome Android, Safari iOS, Chrome desktop, Firefox, dan Edge versi terbaru.
- Navigasi tetap dapat digunakan tanpa hover.

### 10.2 Performa

- Target LCP < 2,5 detik pada jaringan 4G.
- Skor Lighthouse mobile minimal 85 untuk Performance dan Accessibility.
- Gambar WebP, lazy loading, dan ukuran thumbnail yang sesuai.
- Aset CSS/JS dibundel melalui Vite.

### 10.3 Keamanan

- Password di-hash menggunakan algoritma bawaan Laravel.
- CSRF protection pada semua form.
- Validasi server untuk seluruh input.
- Harga, ketersediaan menu, dan status kedai diverifikasi ulang di server saat checkout.
- Keranjang disimpan di session Laravel; tidak ada data harga yang dipercaya dari browser.
- Halaman keranjang dan checkout tidak diindeks mesin pencari (`noindex`).
- Rate limit login dan permintaan reset password.
- Pembatasan akses admin berdasarkan autentikasi dan role.
- Upload file divalidasi berdasarkan MIME asli dan ukuran.
- Nama file diacak; tidak menggunakan nama asli dari pengguna.
- HTTPS wajib di produksi.
- Pesan error tidak membocorkan detail sensitif.

### 10.4 SEO

- Meta title dan description unik per halaman.
- Canonical URL.
- `sitemap.xml` dan `robots.txt`.
- Open Graph metadata.
- JSON-LD `LocalBusiness` berisi nama, alamat lengkap, plus code, telepon, jam buka, dan sosial media.
- URL ramah SEO untuk kategori dan menu.

### 10.5 Aksesibilitas

- Struktur heading yang benar.
- Alt text pada gambar konten.
- Kontras warna memadai.
- Navigasi keyboard dan focus state yang jelas.

### 10.6 Lokalisasi

- Bahasa Indonesia untuk seluruh antarmuka dan email.
- Tidak ada language switcher.
- Zona waktu `Asia/Jakarta`.
- Mata uang Rupiah (IDR).
- Format tanggal Indonesia (`20 November 2026`).

### 10.7 Reliabilitas & Pemeliharaan

- Backup database harian dan file mingguan.
- Error logging aktif.
- Monitoring uptime dasar.
- Mengikuti konvensi Laravel dan struktur direktori yang ada.
- Feature test untuk alur kritis.

## 11. Rancangan Data

| Tabel | Field Utama | Keterangan |
|---|---|---|
| `users` | id, name, email, password, role, is_active, remember_token, timestamps | Role `admin`; maksimal 5 akun aktif |
| `categories` | id, name, slug, description, sort_order, is_active, timestamps | Kategori menu |
| `menus` | id, category_id, name, slug, short_description, description, price, image_path, is_available, is_featured, label, sort_order, timestamps | Harga `decimal(12,2)` |
| `site_settings` | id, key, value | Nama kedai, tagline, alamat, plus code, kontak, meta, `is_temporarily_closed`, `closed_note`, `delivery_fee` (ongkir antar) |
| `opening_hours` | id, day_of_week, open_time, close_time, is_closed | Satu jadwal per hari |
| `galleries` | id, title, image_path, sort_order, is_active, timestamps | Foto galeri |
| `password_reset_tokens` | email, token, created_at | Bawaan Laravel |

**Catatan:**

- Tidak ada tabel promo, berita, pesanan, pembayaran, atau laporan.
- Keranjang disimpan di session Laravel; tidak ada tabel keranjang atau pesanan.
- Pesanan dikirim melalui WhatsApp dan tidak disimpan ke database.
- Soft delete dapat digunakan untuk kategori/menu jika diperlukan.
- `opening_hours.close_time = 00:00:00` disimpan sebagai penanda tutup tengah malam (24:00), bukan buka 24 jam.
- Semua gambar unggahan admin disimpan di storage public dengan nama unik berformat `.webp`; tidak ada file gambar non-WebP yang dipertahankan.

## 12. Rancangan Teknis & Ketergantungan

- **Backend:** Laravel 13, PHP 8.3.
- **Frontend:** Blade, Tailwind CSS 4, Vite 8.
- **Database:** MySQL di produksi; SQLite untuk pengembangan lokal.
- **Keranjang:** session Laravel (`cart.items`), tanpa tabel pesanan.
- **Checkout:** tautan `wa.me` dengan pesan terformat; tanpa payment gateway.
- **Ongkir:** nilai tetap dari `site_settings.delivery_fee`.
- **Ekstensi PHP:** `gd` (dengan WebP), `fileinfo`, `mbstring`, `openssl`, `pdo`.
- **Panel admin:** Blade + Tailwind. Paket admin pihak ketiga hanya digunakan jika disetujui.
- **Email transaksional:** Resend (rekomendasi) dengan dukungan mailer `resend` di Laravel 13.
  - Alternatif: Brevo (SMTP).
  - Mailbox manusia opsional: Zoho Mail atau Google Workspace.
  - Wajib konfigurasi SPF, DKIM, dan DMARC pada domain pengirim.
- **Pengembangan lokal email:** Mailpit atau `MAIL_MAILER=log`.
- **Domain & hosting:** belum diputuskan (TBD).
- **Penyimpanan gambar:** disk public Laravel dengan symlink `storage:link`.

## 13. Metrik Keberhasilan

Metrik berikut adalah target awal yang dapat disesuaikan:

- Jumlah pengunjung unik per bulan.
- Jumlah tampilan halaman menu.
- Jumlah checkout dan klik kirim pesanan WhatsApp.
- Klik WhatsApp dan klik lokasi/maps.
- Menu yang paling banyak dilihat.
- Waktu admin memperbarui menu (< 5 menit).
- Skor Lighthouse mobile minimal 85.
- Tidak ada error kritis di produksi.

## 14. Asumsi

- Satu cabang, satu bahasa, satu mata uang.
- Konten awal berupa placeholder karena materi belum tersedia.
- Admin mengelola konten sendiri setelah pelatihan singkat.
- Alamat kedai: PQ24+V39, Cigobang, Jenang, Kec. Majenang, Kabupaten Cilacap, Jawa Tengah 53257.
- Jam operasional: Senin–Sabtu 08.00–00.00; Minggu 13.30–00.00; `00.00` berarti tutup tengah malam.
- Domain dan hosting disediakan/diputuskan sebelum deployment.
- Jumlah admin aktif tidak lebih dari 5.
- Pembayaran dilakukan COD (bayar saat antar atau di kedai); tidak ada payment gateway.
- Pengantaran dilakukan oleh kedai sendiri; tidak ada integrasi kurir atau pelacakan pesanan.
- Ongkir antar berupa nominal tetap untuk semua area; admin mengonfirmasi kelayakan alamat melalui WhatsApp.
- Pesanan tidak disimpan di database; WhatsApp menjadi kanal konfirmasi dan arsip percakapan.
- Pelanggan tidak perlu membuat akun untuk memesan.

## 15. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Konten/foto belum siap | Peluncuran tertunda | Gunakan placeholder dan panduan upload |
| Permintaan fitur pembayaran online di tengah proyek | Scope melebar | Tegaskan pembayaran COD dan gunakan change request |
| Foto berukuran besar | Website lambat | Konversi WebP, resize, dan batas upload |
| Admin mengunggah format tidak didukung (mis. HEIC) | Upload gagal | Tampilkan daftar format yang didukung dan sarankan konversi ke JPG/PNG |
| Shared hosting tidak sesuai Laravel | Performa/error | Rekomendasikan hosting yang mendukung PHP 8.3 dan WebP |
| Email reset masuk spam | Admin tidak bisa reset | Verifikasi domain, SPF/DKIM/DMARC, gunakan Resend |
| Kesalahan jadwal lewat tengah malam | Status buka salah | Uji batas waktu dan jadwal overnight |
| Admin lupa menonaktifkan menu habis | Informasi menyesatkan | Status tersedia mudah diubah dari dashboard |
| Pelanggan tidak menekan tombol kirim WhatsApp | Pesanan tidak masuk | Halaman konfirmasi menjelaskan bahwa pesanan baru terkirim setelah tombol WhatsApp ditekan; sediakan tautan kontak alternatif |
| Pesanan palsu atau spam | Admin terganggu | Pesanan hanya masuk melalui WhatsApp; admin memverifikasi sebelum memproses. Tidak ada pembayaran online sehingga tidak ada kerugian finansial langsung |
| Alamat di luar jangkauan | Pesanan gagal diantar | Admin mengonfirmasi area dan ongkir melalui WhatsApp sebelum memproses |
| Tidak ada riwayat pesanan di database | Sulit merekap penjualan | WhatsApp menjadi arsip percakapan; pertimbangkan tabel pesanan pada tahap lanjutan |

## 16. Milestone

| Tahap | Aktivitas | Estimasi |
|---|---|---|
| 1. Setup & desain | Struktur proyek, wireframe, komponen dasar | 2–3 hari |
| 2. Halaman publik | Beranda, menu, detail, tentang, galeri, kontak | 4–6 hari |
| 3. Panel admin | Auth, CRUD kategori/menu/konten/galeri/jam buka, batas admin | 5–7 hari |
| 4. WebP, email, SEO, testing | Pipeline gambar, reset password, meta, sitemap, pengujian | 3–4 hari |
| 4b. Keranjang & checkout WhatsApp | Session cart, checkout WhatsApp, ongkir tetap, COD, pengujian | 2–3 hari |
| 5. Deploy & pelatihan | Hosting, domain, UAT, dokumentasi admin | 1–2 hari |

## 17. Definition of Done

- Semua halaman publik dan fitur admin dalam ruang lingkup berfungsi.
- Keranjang dan checkout via WhatsApp berfungsi untuk antar maupun ambil di kedai.
- Ongkir tetap dari pengaturan admin dihitung dengan benar.
- Checkout nonaktif saat kedai tutup dengan pesan yang ditentukan.
- Pesan WhatsApp memuat ringkasan item, total, data penerima, dan metode pembayaran COD.
- Semua gambar yang diunggah admin (menu, galeri, hero, logo, favicon) tersimpan sebagai `.webp` dan tampil benar.
- Status buka/tutup otomatis akurat, termasuk jadwal lewat tengah malam.
- Lupa password via email berfungsi dan tahan terhadap penyalahgunaan dasar.
- Maksimal 5 akun admin aktif dapat dikelola.
- Website responsif di Android dan iOS.
- Tidak ada bug kritis; feature test utama lulus.
- SEO dasar terpasang.
- Admin menerima panduan dan sesi pelatihan.
- Website live di domain yang ditentukan.

## 18. Pertanyaan Terbuka

- Siapa yang menyediakan domain dan hosting?
- Apakah akun Resend dibuat atas nama pemilik atau developer?
- Apakah diperlukan Google Analytics atau alat analitik lain?
- Apakah logo, favicon, dan foto menu final sudah tersedia?
- Apakah ada hari libur atau jam khusus di luar jadwal rutin?
- Apakah ongkir tetap berlaku untuk semua area, atau perlu tarif per zona?
- Apakah perlu batas minimum pesanan untuk antar?
- Apakah perlu riwayat pesanan di database dan halaman pesanan admin di masa depan?
- Apakah nomor WhatsApp untuk pesanan sama dengan nomor kontak yang ada?
- Apakah nomor HP pelanggan perlu diwajibkan untuk pesanan antar di masa depan?

## 19. Rancangan Implementasi Keranjang & Checkout (Tambahan 1.1)

### 19.1 Alur Teknis

1. Pelanggan menekan tombol tambah pada kartu menu atau detail menu.
2. `CartController@store` memvalidasi status kedai, ketersediaan menu, dan jumlah, lalu menyimpan `menu_id => quantity` di session `cart.items`.
3. Halaman menu menampilkan bar keranjang dari `CartService` (jumlah item dan subtotal).
4. Halaman `/keranjang` menampilkan item, stepper jumlah, tombol hapus, dan subtotal.
5. Halaman `/checkout` menampilkan pilihan antar/ambil, data penerima, ongkir, dan total.
6. `CheckoutController@store` memvalidasi ulang semuanya, menyusun pesan WhatsApp, menyimpan snapshot pesanan di session, mengosongkan keranjang, lalu redirect ke halaman konfirmasi.
7. Halaman konfirmasi menampilkan tombol WhatsApp yang membuka `wa.me` dengan pesan yang sudah terformat.

### 19.2 Backend

- **`app/Services/CartService.php`**
  - Menyimpan keranjang di session `cart.items` dalam format `[menu_id => quantity]`.
  - `items()` mengambil ulang menu dari database, memvalidasi kategori aktif dan `is_available`, serta membuang item yang tidak valid.
  - `add(Menu $menu, int $quantity)`, `update(Menu $menu, int $quantity)`, `remove(Menu $menu)`, `clear()`.
  - `subtotal()`, `deliveryFee()`, `total(string $orderType)`, `count()`.
  - Batas jumlah per item 1–20.
  - Harga selalu dihitung dari `menus.price` di database.
- **`app/Http/Controllers/CartController.php`**
  - `index`, `store`, `update`, `destroy`.
  - Guard status kedai dan ketersediaan menu.
  - Redirect kembali ke halaman menu dengan fragment `#menu-{id}` setelah tambah.
- **`app/Http/Controllers/CheckoutController.php`**
  - `create`: tampilkan form checkout dan ringkasan.
  - `store`: validasi ulang keranjang, status kedai, dan data pelanggan; susun pesan WhatsApp; simpan snapshot di session; kosongkan keranjang; redirect ke `checkout.success`.
  - `success`: tampilkan ringkasan dan tautan WhatsApp.
- **`app/Http/Requests/CheckoutRequest.php`**
  - `order_type` wajib: `delivery` atau `pickup`.
  - `customer_name` wajib, maks. 100 karakter.
  - `customer_phone` opsional, maks. 30 karakter.
  - `address` wajib jika `order_type = delivery`, maks. 500 karakter.
  - `notes` opsional, maks. 500 karakter.
- **`app/Support/Rupiah.php`**
  - Helper format Rupiah, mis. `Rp 25.000`.
- **Pesan WhatsApp** disusun di `CheckoutController` menggunakan `StoreProfile::whatsappUrl($message)` yang sudah menangani format nomor `08xx` menjadi `62xx` dan `rawurlencode`.
- **Snapshot pesanan** disimpan di session `checkout.last_order` untuk halaman konfirmasi. Tidak ada tabel atau migration baru.

### 19.3 Route

```php
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{menu}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/keranjang/{menu}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{menu}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/selesai', [CheckoutController::class, 'success'])->name('checkout.success');
```

- Route keranjang menggunakan ID menu, bukan slug, agar tetap valid saat slug berubah.
- Halaman keranjang dan checkout memakai `noindex`.

### 19.4 Tampilan

- **`components/menu-card.blade.php`**
  - Struktur kartu diubah agar tidak seluruh kartu menjadi satu `<a>`.
  - Gambar dan judul tetap link ke detail menu.
  - Baris bawah berisi harga dan tombol **+** untuk menambah ke keranjang.
  - Tombol hanya ditampilkan di halaman menu/detail menu, tidak di beranda.
  - Saat menu habis atau kedai tutup, tombol nonaktif.
- **`components/cart-bar.blade.php`**
  - Bar melayang di halaman menu dan detail menu saat keranjang tidak kosong.
  - Menampilkan jumlah item, subtotal, dan tombol **Lihat keranjang**.
  - Posisi di atas bottom navigation pada mobile; di kanan bawah pada desktop.
- **`pages/cart/index.blade.php`**
  - Daftar item, gambar, harga satuan, stepper jumlah, subtotal per item, dan tombol hapus.
  - Ringkasan subtotal dan catatan bahwa ongkir ditambahkan di checkout.
  - Empty state dengan CTA ke menu.
- **`pages/checkout/create.blade.php`**
  - Pilihan **Antar** / **Ambil di kedai**.
  - Field nama, WhatsApp, alamat, dan catatan.
  - Ringkasan subtotal, ongkir, dan total.
  - Tombol **Pesan via WhatsApp**.
  - JS kecil untuk menampilkan/menyembunyikan alamat dan ongkir sesuai pilihan.
- **`pages/checkout/success.blade.php`**
  - Ringkasan pesanan.
  - Tombol **Kirim pesanan lewat WhatsApp**.
  - Penjelasan bahwa pesanan baru terkirim setelah tombol ditekan.
- **`components/public-flash.blade.php`**
  - Notifikasi sukses/gagal dengan `role="status"` / `role="alert"`.
- **`components/order-closed-notice.blade.php`**
  - Banner saat kedai tutup, berisi pesan: **“Mohon maaf toko sudah tutup, silakan pesan kembali nanti.”**

### 19.5 Pengaturan Admin

- Tambah konstanta `SiteSetting::DELIVERY_FEE` dengan key `delivery_fee`.
- Tambah field **“Ongkir antar (Rp)”** pada halaman Pengaturan.
- Validasi: angka bulat 0–1.000.000.
- Nilai 0 berarti gratis ongkir.
- `StoreProfile` mengekspos `deliveryFee` agar mudah dipakai di checkout.
- Tambahkan juga catatan bahwa pesanan masuk melalui WhatsApp dan tidak tersimpan di database.

### 19.6 Validasi & Edge Case

- Menu habis, dihapus, atau kategorinya nonaktif tidak bisa ditambahkan; item yang sudah ada di keranjang otomatis dibuang dengan peringatan.
- Harga berubah → harga di keranjang mengikuti harga terbaru.
- Kedai tutup di tengah proses → checkout ditolak di server, bukan hanya di tampilan.
- Keranjang kosong → halaman checkout dialihkan ke keranjang.
- Nomor WhatsApp kedai belum diatur → checkout dinonaktifkan dan pelanggan diarahkan ke halaman info.
- Semua form memakai CSRF; tidak ada harga yang dipercaya dari browser.
- Jumlah item dibatasi 1–20 per menu.
- Ongkir 0 ditampilkan sebagai “Gratis”.

### 19.7 Pengujian

- **`tests/Feature/CartTest.php`**
  - Tambah, ubah jumlah, dan hapus item.
  - Tolak menu habis, kategori nonaktif, dan saat kedai tutup.
  - Keranjang bertahan antar halaman.
  - Item tidak tersedia otomatis dibersihkan.
- **`tests/Feature/CheckoutTest.php`**
  - Ongkir masuk saat memilih antar; tidak masuk saat ambil sendiri.
  - Alamat wajib untuk antar.
  - Pesan WhatsApp berisi item, total, alamat, dan COD.
  - Keranjang kosong setelah checkout.
  - Checkout ditolak saat kedai tutup atau keranjang kosong.
- **`tests/Feature/PublicPagesTest.php`**
  - Tombol tambah keranjang muncul di halaman menu.
  - Bar keranjang muncul setelah ada item.
  - Banner tutup tampil saat kedai tutup.
- **`tests/Feature/AdminContentTest.php`**
  - Ongkir tersimpan dan validasinya bekerja.
- Jalankan `vendor/bin/pint --dirty --format agent` dan `npm run build` setelah perubahan.

### 19.8 File yang Disentuh

**Baru:**

- `app/Services/CartService.php`
- `app/Http/Controllers/CartController.php`
- `app/Http/Controllers/CheckoutController.php`
- `app/Http/Requests/CheckoutRequest.php`
- `app/Support/Rupiah.php`
- `resources/views/pages/cart/index.blade.php`
- `resources/views/pages/checkout/create.blade.php`
- `resources/views/pages/checkout/success.blade.php`
- `resources/views/components/cart-bar.blade.php`
- `resources/views/components/public-flash.blade.php`
- `resources/views/components/order-closed-notice.blade.php`
- `tests/Feature/CartTest.php`
- `tests/Feature/CheckoutTest.php`

**Diubah:**

- `routes/web.php`
- `app/Models/SiteSetting.php`
- `app/Support/StoreProfile.php`
- `app/Http/Controllers/MenuController.php`
- `app/Http/Requests/Admin/SiteSettingRequest.php`
- `app/Http/Controllers/Admin/SiteSettingController.php`
- `resources/views/admin/settings/edit.blade.php`
- `resources/views/layouts/public.blade.php`
- `resources/views/components/menu-card.blade.php`
- `resources/views/pages/menu/index.blade.php`
- `resources/views/pages/menu/show.blade.php`
- `resources/js/app.js`
- `tests/Feature/PublicPagesTest.php`
- `tests/Feature/AdminContentTest.php`

### 19.9 Catatan Scope

- Rancangan ini adalah perubahan scope dari PRD 1.0 yang sebelumnya menetapkan keranjang/checkout sebagai non-tujuan.
- Tidak ada database pesanan; WhatsApp menjadi kanal konfirmasi dan arsip percakapan.
- Jika nanti diperlukan riwayat pesanan dan halaman pesanan admin, perlu tabel `orders` dan `order_items` sebagai tahap lanjutan.
- Area pengantaran tidak dibatasi otomatis; admin mengonfirmasi kelayakan alamat melalui WhatsApp.
- Nomor HP pelanggan bersifat opsional karena percakapan WhatsApp sudah membawa nomor pengirim.
- Tidak ada dependency baru; implementasi memakai Laravel session, Blade, Tailwind, dan JavaScript vanilla yang sudah ada.
