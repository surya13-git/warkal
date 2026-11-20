# PRD — Warkop Kali Majenang Website Profil & Menu (Paket Standard)

## 1. Informasi Dokumen

| Item | Keterangan |
|---|---|
| Nama Produk | Warkop Kali Majenang — Website Profil & Menu |
| Paket | Standard |
| Versi | 1.0 |
| Tanggal | 20 November 2026 |
| Status | Final Draft — siap implementasi |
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

## 2. Ringkasan Eksekutif

Warkop Kali Majenang membutuhkan website resmi yang menampilkan profil kedai, menu, harga, galeri, jam buka, lokasi, dan kontak. Website menjadi sumber informasi utama bagi pelanggan dan dikelola sendiri oleh admin melalui panel admin.

Paket Standard berfokus pada **informasi dan katalog menu**. Tidak ada pemesanan online, pembayaran, pengantaran, atau laporan transaksi pada paket ini.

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
- Meningkatkan kunjungan ke kedai dan interaksi melalui WhatsApp.
- Memungkinkan admin memperbarui konten dalam hitungan menit.
- Menjaga performa dan tampilan tetap baik di Android maupun iOS.
- Memastikan seluruh gambar yang diunggah admin otomatis dikonversi ke WebP.

### 4.2 Non-Tujuan

- Keranjang, checkout, dan pemesanan online.
- Pembayaran QRIS, tunai, COD, atau payment gateway.
- Pengantaran, kurir, ongkir, dan lacak pesanan.
- Akun pelanggan, loyalty, ulasan, dan reservasi.
- Halaman promo, berita, atau blog terpisah.
- Laporan penjualan/keuangan.
- Multi-cabang.
- Aplikasi native Android/iOS.
- Multi-bahasa.
- Integrasi API WhatsApp otomatis.

## 5. Target Pengguna & Persona

| Pengguna | Kebutuhan Utama | Tingkat Teknis |
|---|---|---|
| Pelanggan | Melihat menu, harga, foto, jam buka, lokasi, dan kontak dengan cepat | Rendah |
| Admin/Owner | Memperbarui menu, kategori, konten, galeri, dan jam buka tanpa developer | Menengah |

Jumlah akun admin dibatasi maksimal **5 akun aktif**. Semua akun menggunakan role `admin`.

## 6. Ruang Lingkup

### 6.1 Termasuk dalam Lingkup

- Website publik responsif: beranda, menu, detail menu, tentang, galeri, lokasi & jam buka, kontak.
- Panel admin untuk mengelola kategori, menu, konten profil, galeri, jam buka, dan akun admin.
- Autentikasi admin, termasuk lupa password via email.
- Status buka/tutup otomatis berdasarkan jam operasional.
- Konversi otomatis seluruh gambar yang diunggah admin ke WebP, tanpa pengecualian.
- SEO dasar dan metadata halaman.
- Pengujian otomatis untuk alur kritis.

### 6.2 Di Luar Lingkup

- Pemesanan online dan pembayaran.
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
4. Pelanggan melihat status buka/tutup, jam operasional, dan lokasi.
5. Pelanggan menghubungi kedai melalui WhatsApp atau membuka lokasi di maps.

### 7.2 Alur Admin

1. Admin login ke panel admin.
2. Admin menambah atau mengubah kategori dan menu.
3. Admin memperbarui konten profil, jam buka, dan galeri.
4. Perubahan langsung tampil di website publik.
5. Jika lupa password, admin meminta tautan reset melalui email.

## 8. Kebutuhan Fungsional

### 8.1 Halaman Publik

| Fitur | Deskripsi |
|---|---|
| Beranda | Hero dengan identitas kedai, menu unggulan, tentang singkat, galeri, jam buka, lokasi, dan CTA WhatsApp |
| Menu | Daftar menu per kategori, pencarian, filter kategori, badge “Best Seller”, label “Habis” |
| Detail Menu | Foto, nama, deskripsi, harga, kategori, status ketersediaan, CTA WhatsApp |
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
| Pengaturan | Meta title/description default, teks footer, tautan WhatsApp |
| Akun Admin | Kelola maksimal 5 akun admin aktif, termasuk menonaktifkan akun |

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
| `site_settings` | id, key, value | Nama kedai, tagline, alamat, plus code, kontak, meta, `is_temporarily_closed`, `closed_note` |
| `opening_hours` | id, day_of_week, open_time, close_time, is_closed | Satu jadwal per hari |
| `galleries` | id, title, image_path, sort_order, is_active, timestamps | Foto galeri |
| `password_reset_tokens` | email, token, created_at | Bawaan Laravel |

**Catatan:**

- Tidak ada tabel promo, berita, pesanan, pembayaran, atau laporan.
- Soft delete dapat digunakan untuk kategori/menu jika diperlukan.
- `opening_hours.close_time = 00:00:00` disimpan sebagai penanda tutup tengah malam (24:00), bukan buka 24 jam.
- Semua gambar unggahan admin disimpan di storage public dengan nama unik berformat `.webp`; tidak ada file gambar non-WebP yang dipertahankan.

## 12. Rancangan Teknis & Ketergantungan

- **Backend:** Laravel 13, PHP 8.3.
- **Frontend:** Blade, Tailwind CSS 4, Vite 8.
- **Database:** MySQL di produksi; SQLite untuk pengembangan lokal.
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
- Tidak ada integrasi pembayaran atau pengiriman.

## 15. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Konten/foto belum siap | Peluncuran tertunda | Gunakan placeholder dan panduan upload |
| Permintaan fitur ordering di tengah proyek | Scope melebar | Tegaskan out-of-scope dan gunakan change request |
| Foto berukuran besar | Website lambat | Konversi WebP, resize, dan batas upload |
| Admin mengunggah format tidak didukung (mis. HEIC) | Upload gagal | Tampilkan daftar format yang didukung dan sarankan konversi ke JPG/PNG |
| Shared hosting tidak sesuai Laravel | Performa/error | Rekomendasikan hosting yang mendukung PHP 8.3 dan WebP |
| Email reset masuk spam | Admin tidak bisa reset | Verifikasi domain, SPF/DKIM/DMARC, gunakan Resend |
| Kesalahan jadwal lewat tengah malam | Status buka salah | Uji batas waktu dan jadwal overnight |
| Admin lupa menonaktifkan menu habis | Informasi menyesatkan | Status tersedia mudah diubah dari dashboard |

## 16. Milestone

| Tahap | Aktivitas | Estimasi |
|---|---|---|
| 1. Setup & desain | Struktur proyek, wireframe, komponen dasar | 2–3 hari |
| 2. Halaman publik | Beranda, menu, detail, tentang, galeri, kontak | 4–6 hari |
| 3. Panel admin | Auth, CRUD kategori/menu/konten/galeri/jam buka, batas admin | 5–7 hari |
| 4. WebP, email, SEO, testing | Pipeline gambar, reset password, meta, sitemap, pengujian | 3–4 hari |
| 5. Deploy & pelatihan | Hosting, domain, UAT, dokumentasi admin | 1–2 hari |

## 17. Definition of Done

- Semua halaman publik dan fitur admin dalam ruang lingkup berfungsi.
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
