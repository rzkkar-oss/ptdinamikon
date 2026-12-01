# Rekomendasi Hosting Gratis — PT Dinamikon

## Rekomendasi utama: Wasmer Edge

Untuk proyek Laravel ini, Wasmer Edge paling cocok sebagai pilihan pertama karena repository kerja sudah memiliki `wasmer.toml`, dan panduan resmi Wasmer memang menyediakan jalur deploy Laravel/PHP menggunakan `wasmer deploy`.[1] Paket Hobby saat ini ditujukan untuk proyek personal/nonkomersial dan memiliki kuota pemakaian; halaman harga mencantumkan batas penggunaan seperti jam CPU dan bandwidth, sehingga cocok untuk demo tugas kecil, bukan janji hosting produksi tanpa batas.[2]

Data dan upload tidak boleh hanya mengandalkan filesystem sementara. Wasmer menyediakan database terkelola MySQL atau PostgreSQL yang bertahan melewati deployment dan memasukkan variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD` ke aplikasi.[3] Source Laravel proyek ini membaca nama database dari `DB_DATABASE`, jadi perlu pemetaan `DB_NAME` ke `DB_DATABASE` sebelum mengaktifkan database Wasmer. Untuk gambar artikel, gunakan Wasmer persistent volume atau object storage; volume Wasmer tetap ada setelah aplikasi restart dan redeploy.[4]

**Catatan source:** perubahan implementasi yang ada di workspace pengerjaan belum di-push ke repository GitHub. Jangan mengimpor/deploy versi GitHub yang lama bila belum berisi backend admin, migration, serta konfigurasi terbaru. Jangan pernah memasukkan `.env`, `APP_KEY`, password database, atau kredensial admin ke repository.

## Alternatif: Alwaysdata Free

Alwaysdata menyediakan paket gratis personal tanpa batas waktu, dengan kapasitas yang saat ini tercantum 1 GB disk, RAM 256 MB, dan 1/4 CPU. Mereka mendukung PHP, Composer, dan Laravel melalui marketplace. Batas pentingnya: paket gratis hanya untuk penggunaan personal/nonkomersial, menggunakan alamat `alwaysdata.net`, dan tidak dapat dipakai untuk menjalankan layanan/service.[5][6] Ini opsi sederhana untuk mencoba Laravel pada hosting PHP tradisional, tetapi sumber daya servernya kecil.

## Mengapa Render Free bukan pilihan utama

Render dapat menjalankan aplikasi web container untuk demo, tetapi service gratis tidur setelah 15 menit tanpa trafik. Filesystem-nya sementara, sehingga SQLite dan file gambar lokal hilang saat service restart, redeploy, atau tidur. Database PostgreSQL gratis Render juga memiliki masa berlaku 30 hari.[7] Ini berisiko untuk demo yang perlu menyimpan artikel dan foto kecuali database serta media dipindahkan ke layanan persisten terpisah.

## Ringkasan pilihan

Mulai dengan **Wasmer Edge** untuk memanfaatkan konfigurasi yang sudah ada dan fitur database/volume terkelola. Pilih **Alwaysdata Free** jika Anda lebih nyaman dengan hosting PHP tradisional dan menerima batas kapasitas serta domainnya. Hindari menjadikan **Render Free** sebagai hosting demo yang menyimpan upload di filesystem aplikasi.

Untuk melanjutkan deploy Wasmer, sinkronkan source terbaru ke GitHub atau siapkan checkout lokal yang berisi seluruh perubahan, buat akun Wasmer, lalu autentikasi sendiri melalui CLI dengan `wasmer login`. Jangan mengirim password atau token akun melalui chat. Deployment belum dilakukan.

## Referensi

[1]: https://docs.wasmer.io/edge/guides/laravel "Panduan resmi Laravel di Wasmer Edge"
[2]: https://wasmer.io/pricing "Harga Wasmer Edge"
[3]: https://docs.wasmer.io/edge/learn/databases/ "Database terkelola di Wasmer Edge"
[4]: https://docs.wasmer.io/edge/guides/volumes/ "Persistent volume Wasmer Edge"
[5]: https://www.alwaysdata.com/en/pricing/ "Harga Alwaysdata"
[6]: https://help.alwaysdata.com/en/docs/web-hosting/languages/php/ "Dukungan PHP dan Composer Alwaysdata"
[7]: https://render.com/docs/free "Batasan paket gratis Render"
