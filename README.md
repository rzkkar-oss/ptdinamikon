# Website PT Dinamikon Inovasi Teknologi

Website company profile untuk **PT Dinamikon Inovasi Teknologi**, perusahaan yang bergerak di bidang **pengadaan alat kesehatan**. Dibangun dengan Laravel 13, Blade, dan Bootstrap 5 dengan tema **biru laut & biru langit**.

## Fitur

- **Beranda** — hero, layanan, produk unggulan, alur kerja, ajakan hubungi kami
- **Tentang Kami** — profil, visi, misi, nilai perusahaan
- **Produk** — katalog dari database, filter kategori, pencarian, pagination
- **Detail Produk** — deskripsi, fitur, produk terkait, tombol *Minta Penawaran*
- **Kontak** — formulir dengan validasi; pesan tersimpan di tabel `contact_messages`
- Responsif (ponsel, tablet, desktop) dan 10 tes otomatis

## Kebutuhan

| Perangkat lunak | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru | ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` aktif |
| Composer | 2.x | https://getcomposer.org |
| Node.js | 20 LTS atau lebih baru (termasuk npm) | https://nodejs.org |
| Git | terbaru | https://git-scm.com |
| VS Code | terbaru | ekstensi yang berguna: *PHP Intelephense*, *Laravel Blade Snippets* |

Cek di terminal: `php -v`, `composer -V`, `node -v`, `git --version`.

## Menjalankan di VS Code

1. Buka VS Code → **File → Open Folder…** → pilih folder project ini.
2. Buka terminal: **Terminal → New Terminal** (`` Ctrl+` ``).
3. Jalankan perintah berikut satu per satu:

```bash
# 1. Pasang dependensi PHP
composer install

# 2. Salin file pengaturan
#    Windows (CMD / PowerShell):
copy .env.example .env
#    macOS / Linux:
# cp .env.example .env

# 3. Buat kunci aplikasi
php artisan key:generate

# 4. Buat file database SQLite
#    Windows PowerShell:
New-Item database/database.sqlite -ItemType File
#    Windows CMD:
# type nul > database\database.sqlite
#    macOS / Linux:
# touch database/database.sqlite

# 5. Buat tabel dan isi contoh produk
php artisan migrate --seed

# 6. Pasang dependensi front-end
npm install
```

> Cara singkat: `composer setup` menjalankan langkah 1–6 sekaligus (perintah ini membutuhkan `php`, `composer`, dan `npm` sudah terpasang).

4. Jalankan website. Buka **dua terminal** (klik ikon **+** di panel terminal):

```bash
# Terminal 1 — server Laravel
php artisan serve

# Terminal 2 — Vite (CSS & JS, otomatis reload saat file diubah)
npm run dev
```

5. Buka **http://127.0.0.1:8000** di browser.

Jika tidak ingin menjalankan Vite terus-menerus, cukup `npm run build` sekali, lalu hanya `php artisan serve`.

### Menjalankan tes

```bash
php artisan test
```

### Masalah yang sering muncul

| Pesan / gejala | Solusi |
|---|---|
| `could not find driver` | Buka `php.ini`, hapus tanda `;` pada `extension=pdo_sqlite` dan `extension=sqlite3`, lalu jalankan ulang terminal. |
| `Vite manifest not found` | Jalankan `npm run build` (atau `npm run dev` di terminal lain). |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| Halaman tanpa gaya (polos) | Pastikan `npm run dev` sedang berjalan, atau jalankan `npm run build`. |
| Port 8000 dipakai | `php artisan serve --port=8001` |

### Memakai MySQL (XAMPP / Laragon) — opsional

Project ini bisa memakai MySQL/MariaDB seperti project latihan Anda. Langkahnya:

1. Nyalakan **MySQL** di XAMPP/Laragon.
2. Buat database kosong bernama `dinamikon` lewat phpMyAdmin (http://localhost/phpmyadmin → **New** → nama `dinamikon` → collation `utf8mb4_unicode_ci` → **Create**).
3. Buka file `.env`, lalu ganti bagian database menjadi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dinamikon
DB_USERNAME=root
DB_PASSWORD=
```

(Kata sandi `root` di XAMPP/Laragon biasanya kosong. Hapus tanda `#` di depan baris `DB_HOST` sampai `DB_PASSWORD` kalau ada.)

4. Bersihkan cache pengaturan dan buat tabel:

```bash
php artisan config:clear
php artisan migrate --seed
```

Dengan MySQL, langkah membuat `database.sqlite` tidak diperlukan, dan ekstensi `pdo_sqlite` tidak wajib. Untuk kembali ke SQLite, ubah `DB_CONNECTION=sqlite` dan hapus baris `DB_HOST` sampai `DB_PASSWORD`.

> Catatan: kolom `features` memakai tipe JSON, sehingga butuh MySQL 5.7+ atau MariaDB 10.2.7+ (XAMPP/Laragon versi terbaru sudah memenuhi).

## Menambahkan gambar

**Foto produk** — taruh file di folder `public/images/products/` dengan nama **sama seperti slug produk**. Tidak perlu mengubah kode atau database.

| Produk | Nama file |
|---|---|
| Tensimeter Digital | `tensimeter-digital.jpg` |
| Termometer Inframerah | `termometer-inframerah.jpg` |
| Pulse Oximeter | `pulse-oximeter.jpg` |
| Glukometer | `glukometer.jpg` |
| Stetoskop | `stetoskop.jpg` |
| Nebulizer | `nebulizer.jpg` |
| Konsentrator Oksigen | `konsentrator-oksigen.jpg` |
| Kursi Roda | `kursi-roda.jpg` |
| Tempat Tidur Pasien | `tempat-tidur-pasien.jpg` |
| Walker & Tongkat Bantu | `walker-tongkat-bantu.jpg` |
| Masker Medis | `masker-medis.jpg` |
| Sarung Tangan Pemeriksaan | `sarung-tangan-pemeriksaan.jpg` |

- Format yang dikenali: `.webp`, `.jpg`, `.jpeg`, `.png` (disarankan rasio 4:3 atau 16:9, lebar minimal 800 px).
- Produk yang belum punya foto otomatis menampilkan ikon.
- Untuk produk baru, nama file = nama produk dalam huruf kecil dengan spasi diganti tanda hubung (contoh "Alat Uji Gula" → `alat-uji-gula.jpg`).

**Logo perusahaan** — logo asli sudah terpasang dari dua file di `public/images/`:

| File | Dipakai di |
|---|---|
| `logo.png` | header (latar putih) |
| `logo-putih.png` | footer (latar biru tua) |
| `public/favicon.png` | ikon di tab browser |

Untuk mengganti logo, **timpa file-file tersebut dengan nama yang sama** (logo berlatar transparan format PNG, rasio lebar sekitar 4:1; versi putih untuk footer). Ukuran tampil diatur lewat `'height' => 52` di `resources/views/partials/header.blade.php` dan `'height' => 54` di `footer.blade.php`.

**Gambar lain** (misalnya foto kantor di halaman Tentang Kami) — simpan di `public/images/`, lalu pakai di file Blade dengan `<img src="{{ asset('images/nama-file.jpg') }}" alt="Deskripsi gambar" class="img-fluid rounded-4">`.

## Mengubah isi website

### Info perusahaan (alamat, telepon, email, jam layanan)

Semua info kontak ada di **satu file**: `config/company.php`. Ubah nilainya, simpan, lalu muat ulang browser — footer, halaman Kontak, dan teks lain ikut berubah.

```php
'name'       => 'PT Dinamikon Inovasi Teknologi',
'address'    => 'Jl. Contoh Raya No. 1, Jakarta, Indonesia',   // ← ganti alamat asli
'phone'      => '(021) 000-0000',                              // ← ganti telepon asli
'email'      => 'info@dinamikon.example',                      // ← ganti email asli
'hours'      => 'Senin – Jumat, 08.00 – 17.00 WIB',            // ← ganti jam layanan
```

Jika perubahan belum terlihat: `php artisan config:clear`.

### Menambah, mengubah, dan menghapus produk

**Menambah produk baru**

1. Siapkan datanya: nama produk, kategori, ringkasan satu kalimat, deskripsi, 3–5 fitur, dan fotonya.
2. Buka `database/seeders/ProductSeeder.php`. Salin salah satu blok produk (dari `[` sampai `],`), tempel tepat di bawahnya (sebelum tanda `];`), lalu ubah isinya:

```php
[
    'name'        => 'Alat Uji Gula Darah Lengkap',
    'category'    => 'diagnostik',        // diagnostik | terapi-pernapasan | perabot-mobilitas | habis-pakai
    'icon'        => 'bi-droplet-half',   // nama ikon dari https://icons.getbootstrap.com
    'is_featured' => false,               // true = tampil di Beranda (maksimal 6 produk)
    'summary'     => 'Satu kalimat ringkas yang tampil di kartu produk.',
    'description' => 'Penjelasan lengkap produk yang tampil di halaman detail.',
    'features'    => ['Fitur pertama', 'Fitur kedua', 'Fitur ketiga'],
],
```

3. Simpan file, lalu jalankan di terminal:

```bash
php artisan db:seed --class=ProductSeeder
```

   Perintah ini **aman**: pesan dari formulir kontak tidak terhapus, dan dijalankan berulang kali pun produk tidak ganda (produk dikenali dari nama).
4. Taruh fotonya di `public/images/products/` dengan nama file = nama produk huruf kecil, spasi diganti tanda hubung. Contoh "Alat Uji Gula Darah Lengkap" menjadi `alat-uji-gula-darah-lengkap.jpg`.
5. Muat ulang browser. Produk baru muncul di halaman Produk.

> Untuk memastikan nama file foto, jalankan `php artisan tinker`, lalu ketik `Illuminate\Support\Str::slug('Nama Produk Anda')`.

**Mengubah produk yang sudah ada** — ubah teksnya di `ProductSeeder.php` **tanpa mengganti nama produk**, lalu jalankan lagi `php artisan db:seed --class=ProductSeeder`.

**Menghapus produk, atau mengganti nama produk** — produk lama tidak terhapus otomatis. Hapus dengan:

```bash
php artisan tinker
>>> App\Models\Product::where('slug', 'nama-lama-produk')->delete();
```

**Menambah kategori baru** — di `app/Models/Product.php`, tambahkan satu blok pada konstanta `CATEGORIES`, lalu pakai kuncinya di kolom `category` produk:

```php
'alat-laboratorium' => [
    'label' => 'Alat Laboratorium',
    'icon'  => 'bi-eyedropper',
    'desc'  => 'Peralatan penunjang pemeriksaan laboratorium.',
],
```

> Database tiap komputer terpisah. Jika project dipindah ke komputer lain atau hosting, jalankan juga `php artisan migrate --seed` di sana.

### Visi & misi

Ada di `config/company.php` pada bagian `vision` (satu kalimat) dan `missions` (daftar). Tambah atau ubah poin misi dengan menambah/mengubah barisnya. Teks yang ada sekarang adalah draf — sesuaikan dengan visi misi resmi perusahaan.

### WhatsApp

Nomor diatur di `config/company.php`:

```php
'whatsapp'         => '6285117359192',   // format 62..., tanpa +, spasi, atau strip
'whatsapp_display' => '0851-1735-9192',  // tulisan yang tampil di website
```

Tombol WhatsApp muncul di semua halaman (melayang di pojok kanan bawah), di halaman Kontak, di Beranda, dan di setiap halaman detail produk (pesan otomatis menyebut nama produk). Teks pesan bawaan bisa diubah di `resources/views/partials/whatsapp-float.blade.php`.

### Legalitas (nomor izin PAK, NIB, dll.)

1. Buka `config/company.php`, cari bagian `'legal'`.
2. Isi `'number'` dengan nomor resmi, misalnya `['label' => 'Izin Penyalur Alat Kesehatan (PAK)', 'number' => 'nomor-izin-anda']`.
3. Untuk menambah dokumen lain (misalnya sertifikat ISO), tambahkan baris baru dengan format yang sama.
4. Simpan dan muat ulang. Bagian **Legalitas** otomatis muncul di Beranda. Baris dengan nomor kosong tidak ditampilkan, dan jika semuanya kosong, bagian itu tersembunyi.

### Daftar klien

1. Siapkan logo klien (PNG/SVG berlatar transparan lebih bagus, lebar minimal 300 px). **Pastikan klien mengizinkan nama/logonya ditampilkan.**
2. Simpan logo di folder `public/images/clients/`, misalnya `klinik-sehat.png`.
3. Buka `config/company.php`, cari bagian `'clients'`, lalu isi:

```php
'clients' => [
    ['name' => 'Klinik Sehat Sentosa', 'logo' => 'klinik-sehat.png'],
    ['name' => 'Apotek Maju Jaya'],      // tanpa logo: tampil sebagai teks nama
],
```

4. Simpan dan muat ulang. Bagian **Dipercaya oleh** otomatis muncul di Beranda; selama daftarnya kosong, bagian itu tersembunyi.

### Bagian lain

| Yang ingin diubah | File |
|---|---|
| Daftar produk contoh | `database/seeders/ProductSeeder.php` (lalu `php artisan migrate:fresh --seed`) |
| Kategori produk | `app/Models/Product.php` (konstanta `CATEGORIES`) |
| Warna tema | `resources/css/app.css` (bagian `:root`) |
| Teks halaman (layanan, profil, nilai, dll.) | `resources/views/pages/*.blade.php` |
| Menu & footer | `resources/views/partials/header.blade.php`, `footer.blade.php` |

> **Penting:** alamat, telepon, dan WhatsApp sudah memakai data perusahaan. Yang masih perlu diganti sebelum dipublikasikan: **email** (`info@dinamikon.example` masih contoh), **jam layanan**, nomor **legalitas**, daftar **klien**, serta teks visi/misi, profil, dan deskripsi produk yang masih berupa draf.

Untuk melihat pesan yang masuk dari formulir kontak:

```bash
php artisan tinker
>>> App\Models\ContactMessage::latest()->get(['name','email','subject','created_at']);
```

## Struktur penting

```
app/Http/Controllers/   PageController, ProductController, ContactController
app/Models/             Product, ContactMessage
config/company.php      data perusahaan
database/migrations/    tabel products & contact_messages
database/seeders/       ProductSeeder
resources/views/        layouts/, partials/, pages/
resources/css/app.css   tema biru laut & biru langit
routes/web.php          daftar route
tests/Feature/          WebsiteTest
```

## Mengunggah ke GitHub sebagai repo baru

### 1. Buat repo kosong di GitHub

1. Login ke https://github.com → klik **+** (kanan atas) → **New repository**.
2. Isi **Repository name**, misalnya `dinamikon-inovasi-teknologi`.
3. Pilih **Public** atau **Private**.
4. **Jangan** centang *Add a README*, *.gitignore*, atau *license* (repo harus kosong).
5. Klik **Create repository**.

### 2. Atur identitas Git (cukup sekali per komputer)

```bash
git config --global user.name "Nama Anda"
git config --global user.email "email@anda.com"
```

### 3. Push dari terminal VS Code

Pastikan Anda berada di folder project, lalu:

```bash
git init
git add .
git commit -m "Initial commit: website PT Dinamikon Inovasi Teknologi"
git branch -M main
git remote add origin https://github.com/USERNAME/dinamikon-inovasi-teknologi.git
git push -u origin main
```

Ganti `USERNAME` dengan username GitHub Anda. Saat `git push` pertama, browser akan terbuka untuk login GitHub (atau gunakan *Personal Access Token* sebagai password).

File `.env`, `vendor/`, `node_modules/`, dan `database/database.sqlite` otomatis **tidak** ikut terunggah karena sudah ada di `.gitignore`.

### Alternatif: lewat antarmuka VS Code

Buka panel **Source Control** (`Ctrl+Shift+G`) → **Initialize Repository** → tulis pesan commit → **Commit** → **Publish Branch** → pilih nama repo dan Public/Private.

### Setelah itu

Setiap kali ada perubahan:

```bash
git add .
git commit -m "Deskripsi perubahan"
git push
```

## Lisensi

Berbasis kerangka kerja [Laravel](https://laravel.com) (lisensi MIT).


## Backend Administrator dan tugas sebelum UAS

Backend kini menyediakan login/logout manual berbasis session Laravel, dashboard, CRUD berita, profil perusahaan, produk, dan galeri, validasi Laravel, unggah gambar, serta laporan PDF produk. Tidak menggunakan Laravel Breeze, UI, Jetstream, Fortify, atau paket autentikasi lain. Login admin berada di `/admin/login`; halaman admin memakai middleware `auth`.

Panduan tahap implementasi, setup lokal, impor SQL, demo video, dan hosting: [docs/PANDUAN_IMPLEMENTASI_HOSTING.md](docs/PANDUAN_IMPLEMENTASI_HOSTING.md). Persiapan Wasmer dengan database managed dan volume upload: [docs/PANDUAN_PERSIAPAN_WASMER.md](docs/PANDUAN_PERSIAPAN_WASMER.md). Contoh konfigurasi app Wasmer: `app.wasmer.yaml.example`. Schema SQL: [docs/ptdinamikon.sql](docs/ptdinamikon.sql). Isi sendiri `ADMIN_EMAIL` dan `ADMIN_PASSWORD` pada `.env`; tidak ada password bawaan. Dependency DomPDF sudah terkunci di `composer.lock`, jadi gunakan `composer install`.

Untuk lokal: `php artisan migrate --seed`, `php artisan storage:link`, `npm install && npm run build`, kemudian `php artisan serve`. Pada Wasmer, gunakan database MySQL managed dan volume persisten bagi file gambar; jangan mengandalkan SQLite atau filesystem sementara runtime untuk data produksi.
