# Persiapan PT Dinamikon untuk Wasmer Edge

Panduan ini menyiapkan source lokal untuk deployment. Deployment ke akun Wasmer belum dilakukan.

## 1. Isi persiapan source

Source proyek memiliki `wasmer.toml` untuk PHP/Laravel. File `app.wasmer.yaml.example` mencontohkan database MySQL Wasmer dan volume persisten untuk gambar. Salin file contoh menjadi `app.yaml`, lalu ganti `REPLACE_WITH_WASMER_USERNAME` dengan username/namespace akun Wasmer Anda. Nama app `ptdinamikon` harus unik pada namespace tersebut; bila ditolak, ubah `name` menjadi nama unik lain.

Jangan masukkan `.env`, `APP_KEY`, `ADMIN_PASSWORD`, atau kata sandi database ke `app.yaml` atau GitHub. File `.env` memang dikecualikan dari arsip/source. Rahasia akan ditambahkan melalui **Wasmer app dashboard → Settings → Environment Vars**.

## 2. Siapkan build di komputer Anda

Buka terminal pada direktori source terbaru (root proyek, yang berisi `artisan` dan `wasmer.toml`). Jalankan:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

`public/build` berisi CSS/JavaScript produksi dari Vite dan sekarang disertakan untuk packaging. Pastikan directory `public/build/manifest.json` terbentuk. Jangan salin `vendor`, `node_modules`, atau `.env` ke repository secara manual. Untuk deployment lokal, CLI Wasmer harus dijalankan dari root proyek yang sudah memiliki dependency dan build.

## 3. Database MySQL Wasmer

`app.yaml` menyalakan satu database managed MySQL untuk aplikasi. Dokumentasi Wasmer saat ini menyediakan database pada region `fr-roub1`; karena aplikasi dan database ditempatkan bersama, respons ke pengguna di Indonesia mungkin memiliki latensi lebih tinggi. Wasmer mengirimkan variabel runtime `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD`. Source proyek telah disesuaikan agar koneksi MySQL Laravel dapat memakai `DB_NAME` jika `DB_DATABASE` tidak diset.

Tabel aplikasi belum dibuat otomatis hanya karena database tersedia. Setelah database pertama kali diprovisikan, jalankan migration dan seeder satu kali terhadap database tersebut, termasuk `AdminUserSeeder` untuk membuat login admin. Gunakan hanya `php artisan migrate --force`, bukan `migrate:fresh` karena perintah kedua menghapus data. Jangan menjalankan migration berulang secara otomatis saat setiap request/startup aplikasi. Sambungan MySQL Wasmer menggunakan TLS; jangan menonaktifkan TLS. Inisialisasi remote database merupakan tahap setelah app/database Wasmer dibuat, karena koneksi memerlukan host, port, dan credentials dari dashboard Wasmer.

## 4. Foto artikel, produk, dan galeri

Volume pada contoh `app.yaml` dipasang ke `/app/public/storage`. Konfigurasi disk publik membaca `PUBLIC_STORAGE_ROOT=/app/public/storage`, jadi berkas upload disimpan langsung pada volume yang persisten. URL publik gambar tetap menggunakan `/storage/...`; tidak perlu mengandalkan SQLite lokal atau symlink `public/storage` untuk disk Wasmer ini. Volume bertahan setelah restart dan redeploy.

Untuk memastikan gambar tampil:

1. Set `APP_URL` ke URL Wasmer sebenarnya setelah URL deployment tersedia.
2. Pertahankan `UPLOAD_DISK=public` dan `FILESYSTEM_DISK=public` pada konfigurasi contoh.
3. Pastikan volume bernama `uploads` tetap terpasang ke `/app/public/storage` saat redeploy.
4. Uji upload foto satu kali dari panel admin, periksa gambar pada `/berita`, kemudian redeploy dan pastikan gambarnya tetap ada.

## 5. Rahasia runtime yang harus disetel

Pada dashboard aplikasi Wasmer, tambahkan environment variables berikut. Jangan membagikan nilainya lewat chat atau repository:

- `APP_KEY`: buat key unik sekali dari proyek dengan `php artisan key:generate --show`, lalu simpan di dashboard Wasmer. Jangan mengganti key setelah pengguna/sesi mulai memakai situs.
- `APP_URL`: URL publik aplikasi Wasmer, misalnya `https://nama-app-anda.wasmer.app`.
- `ADMIN_EMAIL`: email login administrator.
- `ADMIN_PASSWORD`: password admin yang kuat dan unik.

Variabel umum lain seperti `APP_ENV=production`, `APP_DEBUG=false`, `APP_TIMEZONE=Asia/Jakarta`, dan pengaturan database/upload sudah dicontohkan di `app.wasmer.yaml.example`. Setelah mengubah environment variables, simpan dan redeploy dari dashboard sesuai instruksi Wasmer.

## 6. Autentikasi CLI dan alur deploy

1. Buat akun Wasmer, install CLI sesuai [panduan resmi](https://docs.wasmer.io/install), lalu jalankan `wasmer login` di komputer Anda. Jangan kirim token akses ke saya.
2. Dari root proyek yang sudah disiapkan, jalankan `wasmer run .` untuk menguji paket secara lokal. Hentikan dengan `Ctrl+C` setelah pengujian.
3. Jalankan `wasmer deploy` dan ikuti prompt CLI. Dengan `app.yaml`, Wasmer membuat atau menghubungkan app, database dan volume berdasarkan deklarasi tersebut.
4. Setelah deployment pertama, atur environment variables rahasia di dashboard, lalu redeploy.
5. Inisialisasi schema dan akun admin satu kali terhadap database Wasmer, kemudian uji login, laporan PDF, dan upload.

Wasmer juga dapat menghubungkan repository GitHub dan deploy dari branch produksi. Namun perubahan source yang disiapkan dalam workspace pengerjaan ini belum di-push ke GitHub; jangan memilih import repository sampai Anda memastikan branch tersebut berisi source terbaru. Deploy dari checkout lokal adalah pilihan untuk mencoba sebelum source dipush.

## 7. Batasan dan pengamanan

Paket Wasmer Hobby dimaksudkan untuk proyek personal/nonkomersial dan memiliki kuota penggunaan. Database Wasmer saat ini berada di region Prancis. Pastikan batas penggunaan pada dashboard sesuai untuk demo. Database dan volume adalah komponen persisten; file lain dalam filesystem aplikasi jangan dianggap sebagai penyimpanan permanen. Simpan backup SQL terpisah sebelum perubahan skema.

## Referensi resmi

- [Laravel di Wasmer Edge](https://docs.wasmer.io/edge/guides/laravel)
- [Konfigurasi app.yaml](https://docs.wasmer.io/edge/configuration)
- [Database terkelola Wasmer](https://docs.wasmer.io/edge/learn/databases/)
- [Persistent volume Wasmer](https://docs.wasmer.io/edge/guides/volumes/)
- [Rahasia aplikasi Wasmer](https://docs.wasmer.io/edge/learn/secrets)
- [Harga Wasmer](https://wasmer.io/pricing)
