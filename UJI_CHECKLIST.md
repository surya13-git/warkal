# Checklist Uji — Warkop Kali Majenang

> Daftar pengujian manual sebelum rilis. Tandai `[x]` setelah lulus.

## A. Halaman Publik

- [ ] Beranda tampil: hero, status buka/tutup, menu unggulan, tentang, jam buka, lokasi, CTA WhatsApp.
- [ ] Status buka/tutup sesuai jam operasional (Senin–Sabtu 08.00–00.00, Minggu 13.30–00.00).
- [ ] Pukul 00.00 status berubah menjadi tutup (bukan buka 24 jam).
- [ ] Tutup sementara (admin) mengalahkan jadwal rutin.
- [ ] Menu: filter kategori, pencarian, badge Best Seller, label Habis.
- [ ] Menu detail: foto, nama, deskripsi, harga format Rupiah, status ketersediaan, CTA WhatsApp.
- [ ] Menu habis: CTA menampilkan "Tanya ketersediaan" (atau disembunyikan sesuai keputusan).
- [ ] Galeri: grid responsif, lightbox buka/tutup, fokus keyboard.
- [ ] Info: alamat, plus code, jam buka per hari, maps, WhatsApp/telepon/Instagram/email.
- [ ] 404: tampilan ramah + tautan kembali ke beranda.
- [ ] Bottom nav (mobile) tidak menutupi konten terakhir.

## B. Panel Admin

- [ ] Login, logout, ganti password, lupa password via email.
- [ ] Reset password: token 60 menit, sekali pakai, rate limit 60 detik.
- [ ] Dashboard: jumlah menu, kategori, menu habis, unggulan, galeri, admin aktif, status kedai.
- [ ] CRUD kategori (nama, slug, deskripsi, urutan, aktif).
- [ ] CRUD menu (nama, slug, kategori, deskripsi, harga, foto, tersedia, unggulan, label, urutan).
- [ ] Konten profil: nama, tagline, deskripsi, logo, favicon, alamat, plus code, maps, kontak, sosial media.
- [ ] Jam buka: atur per hari, tandai libur, jadwal lewat tengah malam.
- [ ] Tutup sementara: aktif/nonaktif + catatan.
- [ ] Galeri: upload, hapus, urutkan, aktif/nonaktif.
- [ ] Pengaturan: meta title/description, footer, WhatsApp.
- [ ] Akun admin: maksimal 5 aktif, tidak bisa menonaktifkan akun terakhir.

## C. Gambar & WebP

- [ ] Semua upload (menu, galeri, hero, logo, favicon) tersimpan sebagai `.webp`.
- [ ] Format JPG, JPEG, PNG, GIF, BMP, WebP, AVIF berhasil dikonversi.
- [ ] SVG dan HEIC/HEIF ditolak dengan pesan validasi.
- [ ] File asli tidak disimpan permanen.
- [ ] Ukuran >5MB atau dimensi >6000px ditolak.
- [ ] Logo/favicon tetap tajam.
- [ ] Tidak ada file non-WebP di storage public.

## D. SEO & Aksesibilitas

- [ ] Meta title/description unik per halaman.
- [ ] Canonical URL, sitemap.xml, robots.txt.
- [ ] Open Graph metadata.
- [ ] JSON-LD LocalBusiness (nama, alamat, plus code, telepon, jam buka, sosial media).
- [ ] URL ramah SEO untuk kategori dan menu.
- [ ] Struktur heading benar, alt text pada gambar, kontras warna, focus state, navigasi keyboard.
- [ ] Skip link "Lewati ke konten".
- [ ] `prefers-reduced-motion` menonaktifkan animasi.

## E. Performa & Responsif

- [ ] Nyaman di lebar 360–1440 px.
- [ ] Diuji di Chrome Android, Safari iOS, Chrome, Firefox, Edge.
- [ ] LCP < 2,5s pada 4G; Lighthouse mobile ≥85 (Performance & Accessibility).
- [ ] Gambar WebP, lazy loading, thumbnail sesuai, aset via Vite.

## F. Status Buka/Tutup (Edge Cases)

- [ ] Jadwal lewat tengah malam (mis. 18:00–02:00) dihitung benar.
- [ ] Semua hari ditandai tutup → status "Tutup".
- [ ] Perhitungan saat halaman dimuat, tanpa cron.

## G. Keamanan

- [ ] Password di-hash Laravel, CSRF pada semua form, validasi server.
- [ ] Rate limit login & reset password.
- [ ] Upload divalidasi MIME asli & ukuran, nama file diacak.
- [ ] HTTPS di produksi, pesan error tidak bocorkan detail sensitif.

## H. Deployment

- [ ] `APP_URL` di `.env` sesuai domain produksi.
- [ ] `php artisan storage:link` dijalankan di server.
- [ ] HTTPS aktif (force HTTPS di produksi).
- [ ] Domain & hosting mendukung PHP 8.3, ekstensi gd (WebP), fileinfo, mbstring, openssl, pdo.
- [ ] Email transaksional (Resend/Brevo) terkonfigurasi + SPF/DKIM/DMARC.
- [ ] Backup database harian & file mingguan aktif.
- [ ] Error logging & monitoring uptime aktif.
- [ ] `npm run build` dijalankan, aset terbundel.
- [ ] Migrasi & seeder dijalankan, akun admin awal dibuat.
- [ ] UAT dengan pemilik kedai selesai.