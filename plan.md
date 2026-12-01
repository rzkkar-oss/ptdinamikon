# Rencana Implementasi Backend PT Dinamikon

Pertahankan Laravel 13 + Blade + SQLite/MySQL yang sudah dipakai situs publik. Tambahkan login manual berbasis `Hash::check`, session Laravel, middleware `auth`, dashboard, dan CRUD berita, produk (termasuk upload gambar), profil perusahaan, serta galeri. Laporan produk diekspor menggunakan DomPDF. Data company-profile disimpan sebagai satu record editable dan dipakai kembali pada halaman publik.

Database ditambah melalui migration yang dapat dijalankan pada SQLite maupun MySQL. SQL dump disediakan untuk MySQL/XAMPP. Dependensi DomPDF dipasang melalui Composer. File upload menggunakan disk `public` dan URL dari `storage:link`; hosting Wasmer memerlukan konfigurasi PHP package dan DB MySQL terkelola karena filesystem runtime tidak layak dianggap persisten.

Struktur utama: `app/Http/Controllers/Admin` untuk panel; `app/Models` untuk Article, Product, GalleryItem, CompanyProfile; `database/migrations` dan `seeders` untuk skema/data; `resources/views/admin` untuk UI; `routes/web.php` untuk rute publik dan admin; `docs` untuk dump SQL dan panduan demonstrasi/hosting.
