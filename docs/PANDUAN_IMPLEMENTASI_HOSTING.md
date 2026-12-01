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

Wasmer menyediakan alur resmi Laravel/PHP dengan `wasmer.toml` dan `wasmer deploy`. Source ini memiliki `wasmer.toml` serta `app.wasmer.yaml.example` untuk managed MySQL dan volume upload. Panduan rinci tahap persiapan ada di [docs/PANDUAN_PERSIAPAN_WASMER.md](PANDUAN_PERSIAPAN_WASMER.md).

1. Siapkan source terbaru. Dari root proyek jalankan `composer install --no-dev --optimize-autoloader`, `npm ci`, lalu `npm run build`. Pastikan `public/build/manifest.json` tersedia. Jangan unggah `.env`, `vendor/`, `node_modules/`, password, atau `APP_KEY` ke GitHub.
2. Salin `app.wasmer.yaml.example` menjadi `app.yaml` dan ganti `REPLACE_WITH_WASMER_USERNAME`. Jika nama app `ptdinamikon` sudah dipakai pada namespace Anda, pilih nama lain. Contoh mengaktifkan database MySQL dan persistent volume untuk foto di `/app/public/storage`.
3. Buat akun Wasmer dan install CLI dari [petunjuk resmi](https://docs.wasmer.io/install), kemudian jalankan `wasmer login` pada komputer Anda. Dari root source, uji dengan `wasmer run .`; jika berhasil, jalankan `wasmer deploy` dan ikuti prompt.
4. Untuk database, contoh Wasmer membuat managed MySQL. Wasmer memberi variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD`; source Laravel sudah memakai `DB_NAME` sebagai fallback untuk nama database. Dokumentasi Wasmer saat ini hanya mencantumkan database di region `fr-roub1`; aplikasi dengan database akan berada pada region tersebut.
5. Setelah URL app tersedia, di Wasmer Dashboard → app → **Settings → Environment Vars**, isi `APP_KEY` (unik, dibuat sekali dengan `php artisan key:generate --show`), `APP_URL` (URL publik `.wasmer.app` yang Anda terima), `ADMIN_EMAIL`, dan `ADMIN_PASSWORD`. Simpan lalu redeploy. Jangan kirim atau commit nilai-nilai itu.
6. Jalankan migration dan seeder satu kali terhadap database Wasmer sebelum login admin. Pastikan seeder `AdminUserSeeder` dijalankan setelah `ADMIN_EMAIL` dan `ADMIN_PASSWORD` tersedia. Gunakan `php artisan migrate --force`, jangan gunakan `migrate:fresh` di production karena menghapus isi database. Koneksi ke database managed memerlukan host dan port Wasmer; pertahankan TLS.
7. Gambar artikel, produk, dan galeri ditulis ke volume `uploads` pada `/app/public/storage`; `PUBLIC_STORAGE_ROOT` membuat disk Laravel memakai mount tersebut. Uji upload dan akses gambar setelah deployment, lalu redeploy dan pastikan gambar masih ada.
8. Periksa `/`, `/berita`, `/admin/login`, login admin, CRUD, PDF, dan unggahan. Paket Hobby Wasmer ditujukan untuk proyek personal/nonkomersial serta memiliki kuota; cek batas aktual pada dashboard.

**Penting:** perubahan source di workspace pengerjaan belum di-push ke GitHub. Import repo GitHub hanya setelah branch produksi berisi source terbaru. Untuk detail contoh config, volume, rahasia, serta batas paket, lihat panduan persiapan Wasmer. SQLite lokal dan filesystem sementara runtime tidak dipakai sebagai penyimpanan permanen.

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
