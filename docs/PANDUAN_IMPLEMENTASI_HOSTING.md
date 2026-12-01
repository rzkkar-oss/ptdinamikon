# Panduan Implementasi dan Hosting — PT Dinamikon

## Ringkasan fitur yang ditambahkan

Backend menggunakan Laravel 13, Blade, session Laravel, dan middleware `auth`. Login dikerjakan langsung melalui controller Laravel (`Auth::attempt`) tanpa Breeze, Laravel UI, Jetstream, Fortify, atau paket autentikasi lain. Password disimpan sebagai hash. Panel berada di `/admin` dan login di `/admin/login`.

Menu admin berisi dashboard ringkasan; CRUD Artikel/Berita; CRUD Produk/Layanan; CRUD Galeri; pengelolaan satu profil perusahaan; dan ekspor laporan produk menjadi PDF menggunakan `barryvdh/laravel-dompdf`. Form menggunakan validasi Laravel. Artikel, produk, dan galeri mendukung gambar JPG/PNG/WEBP maksimal 4 MB. Draft berita tidak ditampilkan; berita baru muncul di `/berita` setelah tanggal terbit diisi.

## Tahap implementasi di source code

1. Pertahankan website publik Laravel yang sudah ada (beranda, tentang, katalog produk, kontak).
2. Tambahkan migration untuk artikel, galeri, profil perusahaan, dan kolom gambar produk. Isi awal produk dan profil tetap dapat dibuat lewat seeder.
3. Buat login/logout manual. Login memeriksa password hash, membatasi percobaan, merotasi session saat berhasil, dan menginvalidasi session saat logout. Semua menu admin berada di bawah middleware `auth`.
4. Buat CRUD artikel, produk, profil perusahaan, dan galeri. Request divalidasi; gambar disimpan melalui filesystem Laravel dan record menyimpan path gambar, bukan binary.
5. Hubungkan produk dan profil database ke situs publik, sediakan halaman berita, lalu tampilkan laporan produk dengan DomPDF.
6. Tambahkan test fitur untuk autentikasi, akses admin, validation, CRUD dan upload. Jalankan ulang setelah dependency terpasang.

## Menjalankan di Windows (XAMPP/Laragon), macOS, atau Linux

Prasyarat: PHP 8.3+, Composer 2, Node.js 20+, npm, dan ekstensi PHP yang dipakai Laravel (termasuk PDO SQLite untuk mode lokal, fileinfo, mbstring, openssl, XML; GD disarankan untuk gambar). Clone repository dan masuk ke folder proyek.

```bash
git clone https://github.com/rzkkar-oss/ptdinamikon.git
cd ptdinamikon
```

Dependency DomPDF beserta versinya sudah tercatat di `composer.json` dan `composer.lock`; cukup install dependency yang terkunci.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell gunakan `Copy-Item .env.example .env` sebagai ganti `cp`. Buka `.env`, isi email admin dan password yang kuat:

```env
ADMIN_EMAIL=alamat-email-admin-anda
ADMIN_PASSWORD=password-kuat-dan-unik
DB_CONNECTION=sqlite
SESSION_DRIVER=database
UPLOAD_DISK=public
```

Buat database SQLite dan tabelnya, isi produk/profile contoh dan buat akun admin:

```bash
# Linux/macOS
mkdir -p database && touch database/database.sqlite
# Windows PowerShell: New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Jika seeder utama sudah dijalankan sebelum mengisi `ADMIN_EMAIL` dan `ADMIN_PASSWORD`, jalankan ulang seeder akun:

```bash
php artisan db:seed --class=AdminUserSeeder
```

Jalankan aplikasi dan buka `http://127.0.0.1:8000` serta `http://127.0.0.1:8000/admin/login`.

```bash
php artisan serve
```

Login menggunakan nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` pada `.env`. Setelah itu coba dashboard, tambah/ubah/hapus berita dan produk, unggah gambar, cetak PDF, lalu logout.

### Menggunakan MySQL/MariaDB atau file SQL

Untuk cara migrasi Laravel (disarankan), buat database kosong `dinamikon` di phpMyAdmin, atur DB di `.env`, kemudian jalankan `php artisan migrate --seed`. Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dinamikon
DB_USERNAME=root
DB_PASSWORD=
```

Untuk impor SQL manual, gunakan `docs/ptdinamikon.sql` di phpMyAdmin atau:

```bash
mysql -u root -p dinamikon < docs/ptdinamikon.sql
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=CompanyProfileSeeder
php artisan db:seed --class=AdminUserSeeder
```

SQL tersebut menyediakan schema aplikasi dan mencatat migration sebagai telah diaplikasikan. Jangan jalankan `php artisan migrate` sesudah impor schema itu. Tetap isi kredensial admin dalam `.env` sebelum menjalankan seeder. Jangan commit `.env` atau menulis password nyata dalam file SQL.

### Tes lokal

```bash
php artisan test
```

Tes yang penting untuk demo: `tests/Feature/AdminBackendTest.php` dan tes publik existing di `tests/Feature/WebsiteTest.php`.

## Checklist video demonstrasi tugas

Rekam layar browser sekurang-kurangnya dengan urutan berikut: buka halaman login dan login; tunjukkan dashboard; tambah satu produk atau artikel; unggah gambar; ubah record yang sama; hapus record demonstrasi; ekspor dan buka laporan PDF; logout; tunjukkan halaman login atau bahwa rute `/admin` meminta login. Simpan video di Google Drive dan ubah akses berbagi menjadi “Anyone with the link can view” sesuai kebijakan akun Anda. Saya tidak membuat/unggah rekaman ini karena perekaman membutuhkan interaksi layar serta akun Drive Anda.

## Hosting bonus: Wasmer Edge

Wasmer mendokumentasikan alur Laravel sebagai paket PHP dengan `wasmer.toml`, CLI, lalu `wasmer deploy`. Panduan resmi: [Laravel on Wasmer Edge](https://docs.wasmer.io/edge/guides/laravel) dan [PHP on Wasmer Edge](https://docs.wasmer.io/edge/guides/php). Kode sumber menyertakan `wasmer.toml` awal.

1. Pastikan repository GitHub `rzkkar-oss/ptdinamikon` berstatus Public. Buat akun Wasmer, install CLI dari [petunjuk install resmi](https://docs.wasmer.io/install), lalu login dengan `wasmer login`.
2. Sebelum deployment, install dependency dari lockfile dengan `composer install --no-dev --optimize-autoloader`. Build front-end: `npm ci && npm run build`.
3. Siapkan database MySQL kompatibel eksternal (contoh yang disebut dokumentasi Wasmer: TiDB Cloud) dan masukkan data koneksi sebagai environment secrets/runtime variables di Wasmer Dashboard. Jangan masukkan `APP_KEY`, password, atau DB credentials ke GitHub atau ke image/package.
4. SQLite dan file lokal dalam runtime deployment tidak boleh dianggap sebagai persistent storage. Untuk data produksi, gunakan MySQL eksternal dan object storage S3-kompatibel untuk upload. Konfigurasi disk `s3` tersedia; isi kredensial di Wasmer dan set `UPLOAD_DISK=s3`, juga `AWS_BUCKET`, `AWS_DEFAULT_REGION`, `AWS_URL` (URL publik/CDN), `AWS_ENDPOINT` jika provider memerlukannya, dan `AWS_USE_PATH_STYLE_ENDPOINT` sesuai provider.
5. Migrasikan schema ke database hosting sekali sebelum website dipakai. Jalankan Artisan dengan environment DB produksi yang sudah disediakan provider, misalnya dari lingkungan deployment yang memiliki PHP/Composer: `php artisan migrate --force`. Lakukan backup database sebelum perubahan schema.
6. Deploy dari root repository dengan `wasmer deploy`. Ikuti prompt untuk memilih namespace dan nama app. Untuk pembaruan source, push kode ke GitHub, ambil versi terbaru di lingkungan deploy, ulangi build/dependency installation, lalu jalankan `wasmer deploy` lagi. Buka URL publik `.wasmer.app` yang dicetak oleh CLI dan periksa `/`, `/berita`, `/admin/login`, unggah gambar, dan ekspor PDF.
7. Pastikan `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` unik disetel sebagai secret, `APP_URL` mengarah ke URL Wasmer, `SESSION_SECURE_COOKIE=true` di HTTPS, DB menunjuk ke database remote, serta uploaded image menunjuk ke object storage. Jangan gunakan `php artisan migrate:fresh` di production karena perintah itu menghapus semua isi database.

**Catatan batasan deploy:** Dokumentasi Wasmer menjelaskan packaging/deploy CLI; konfigurasi akun/namespace, domain, database eksternal, serta kredensial harus dilakukan pemilik akun. Manifest yang disediakan perlu dipakai bersama dependency `vendor` hasil Composer. Uji URL deployment dan penyimpanan upload setelah publish; filesystem sementara Wasmer tidak dijadikan satu-satunya tempat data permanen.

## Lembar identitas pengumpulan

Lengkapi sendiri sebelum diserahkan:

- Nama Lengkap: …
- NIM: …
- Kelas: …
- Judul Project: Backend Company Profile PT Dinamikon Inovasi Teknologi
- Link Repository GitHub: `https://github.com/rzkkar-oss/ptdinamikon`
- Link Google Drive (Video Demo): …
- Link Hosting Wasmer (bonus, jika berhasil deploy): …

## Status verifikasi dan hal yang belum dilakukan

Pada lingkungan pengerjaan, `composer validate --no-check-publish` berhasil dan `php artisan test` lulus dengan 22 tes (108 assertions), termasuk login manual, perlindungan admin, validasi, CRUD, upload, halaman publik, dan unduhan PDF. Ini bukan bukti bahwa aplikasi sudah dideploy. Perubahan source masih lokal dan belum di-push ke GitHub; deployment Wasmer, perekaman/unggah video demo, dan pengisian NIM, kelas, serta tautan Google Drive perlu dilakukan sebelum pengumpulan.
