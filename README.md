# Pendaftaran Website UMKM

## Isi proyek
- `index.php`: halaman utama formulir (desain SEH: hitam-putih, logo Supporter Entrepreneur Hub).
- `success.php`: halaman "Terima kasih" setelah pendaftaran terkirim.
- `public/success.php`: tampilan halaman konfirmasi.
- `public/style.css`: tampilan responsif.
- `public/assets/app.js`: validasi di browser (validasi utama tetap di server).
- `public/assets/logo.jpg`: logo SEH.
- `api/register.php`: validasi per kolom (di server) dan pengiriman data.
- `config/database.php`: koneksi Supabase melalui REST API.
- `supabase.sql`: tabel dan kebijakan database.
- `admin-pendaftaran/admin/`: panel untuk melihat pendaftaran yang masuk ke tabel Supabase yang sama.

## 1. Pasang logo
Logo SEH sudah tersimpan di `public/assets/logo.jpg`. Jika ingin mengganti dengan file PNG, ubah `src` di `public/index.php` dan `public/success.php` menjadi `assets/logo.png`.

## 2. Siapkan Supabase
1. Buat project di https://supabase.com.
2. Buka SQL Editor, jalankan isi `supabase.sql`.
3. Buka Project Settings > API.
4. Salin Project URL dan `anon` key atau publishable key.
5. Atur environment variables `SUPABASE_URL` dan salah satu dari `SUPABASE_ANON_KEY` atau `SUPABASE_PUBLISHABLE_KEY`.

Jangan pernah menaruh `service_role` key di frontend atau membagikannya.

## Panel admin pendaftaran
Panel admin berada di `/admin-pendaftaran/admin/` (lokal WAMP: `http://localhost/pendaftaran-umkm-php-supabase/admin-pendaftaran/admin/`).
Jalankan juga `admin-pendaftaran/supabase-admin.sql` setelah `supabase.sql`, lalu atur `SUPABASE_SERVICE_ROLE_KEY` dan kredensial admin seperti dijelaskan di [panduan panel admin](admin-pendaftaran/ADMIN-README.md). Panel menggunakan URL project Supabase yang sama dengan formulir, sehingga pendaftaran berhasil dikirim akan muncul pada daftar admin.

## 3. Jalankan lokal dengan WAMP
- Pastikan Apache dan PHP aktif.
- Pastikan ekstensi PHP `curl` aktif.
- Atur environment variables di konfigurasi Apache/PHP atau lingkungan server. `.env.example` hanya contoh; PHP tidak memuat file `.env` secara otomatis.
- Letakkan folder proyek di `C:\wamp64\www\pendaftaran-umkm`.
- Buka `http://localhost/pendaftaran-umkm/`; halaman utama tidak lagi memakai `/public` di URL.
- Jika koneksi HTTPS gagal karena sertifikat, atur `curl.cainfo` pada `php.ini` WAMP ke file bundle CA yang valid, lalu restart Apache. Verifikasi SSL tetap aktif.

## Catatan kelengkapan form
Formulir ini memuat pertanyaan nama pemilik, nama usaha/brand, jenis usaha, nomor telepon, email aktif, dan kepemilikan domain. Jika menjawab Ya, pendaftar juga diminta mengisi nama domain. Pertanyaan pada halaman Google Form berikutnya belum tersedia, sehingga belum dimasukkan agar tidak mengarang field.

## Deployment
### Vercel
1. Unggah proyek ke repository GitHub, lalu impor repository tersebut dari dashboard Vercel. Atur **Root Directory** ke folder yang berisi `Dockerfile.vercel` dan `Caddyfile`.
2. Pada **Project Settings > Environment Variables**, tambahkan `SUPABASE_URL` dan `SUPABASE_PUBLISHABLE_KEY` (atau `SUPABASE_ANON_KEY`) untuk environment yang digunakan. Gunakan Project URL dan publishable/anon key dari Supabase; jangan gunakan `service_role`.
3. Pastikan SQL di `supabase.sql` sudah dijalankan pada project Supabase yang sama, lalu deploy/redeploy. Vercel menggunakan container FrankenPHP dari `Dockerfile.vercel`; Caddy menyajikan halaman utama dari `index.php` di root proyek.

Vercel perlu membangun image container saat deploy. Untuk pengujian build lokal, Docker harus tersedia. Jika deployment lama masih memakai pengaturan framework atau build command khusus, pilih preset **Container** pada pengaturan project Vercel.

### Formulir yang tersedia
Formulir saat ini menyimpan nama pemilik, nama usaha/brand, jenis usaha, nomor telepon, email, kepemilikan domain, serta nama domain jika pendaftar menjawab Ya. Kolom lain tidak ditambahkan karena daftar pertanyaan tambahan belum tersedia; samakan field form dan tabel Supabase jika ada pertanyaan tambahan yang harus dimasukkan.

## Catatan validasi
- Setiap kolom divalidasi di server; pesan error tampil di bawah kolom yang salah dan isian tetap terisi.
- Batas panjang di server sama dengan atribut `maxlength` di formulir. Nomor telepon: 8-20 karakter (angka, spasi, `+`, `-`, `(`, `)`).
- Kolom tersembunyi `website` adalah jebakan untuk bot; jangan dihapus dan jangan diisi.
