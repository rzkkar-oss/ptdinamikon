<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Data produk contoh (katalog umum alat kesehatan).
     * Ganti / tambah sesuai katalog asli perusahaan.
     */
    public function run(): void
    {
        $products = [
            // Diagnostik & Pemantauan
            [
                'name'        => 'Tensimeter Digital',
                'category'    => 'diagnostik',
                'icon'        => 'bi-heart-pulse',
                'is_featured' => true,
                'summary'     => 'Alat ukur tekanan darah digital untuk pemeriksaan di klinik maupun rumah.',
                'description' => 'Tensimeter digital membantu tenaga kesehatan dan pasien memantau tekanan darah secara berkala dengan pembacaan yang mudah dilihat. Cocok untuk klinik, puskesmas, apotek, hingga kebutuhan perawatan di rumah.',
                'features'    => ['Layar digital yang mudah dibaca', 'Penyimpanan riwayat hasil ukur', 'Manset tersedia dalam beberapa ukuran', 'Praktis untuk penggunaan harian'],
            ],
            [
                'name'        => 'Termometer Inframerah',
                'category'    => 'diagnostik',
                'icon'        => 'bi-thermometer-half',
                'is_featured' => true,
                'summary'     => 'Pengukur suhu tubuh cepat tanpa kontak untuk skrining di fasilitas umum.',
                'description' => 'Termometer inframerah memungkinkan pengukuran suhu dalam hitungan detik tanpa menyentuh kulit, sehingga praktis untuk skrining di klinik, sekolah, perkantoran, dan area publik lainnya.',
                'features'    => ['Pengukuran cepat tanpa kontak', 'Layar digital dengan indikator suhu', 'Ringan dan mudah dibawa', 'Cocok untuk skrining massal'],
            ],
            [
                'name'        => 'Pulse Oximeter',
                'category'    => 'diagnostik',
                'icon'        => 'bi-activity',
                'is_featured' => true,
                'summary'     => 'Memantau saturasi oksigen dan denyut nadi melalui jari secara non-invasif.',
                'description' => 'Pulse oximeter digunakan untuk memantau saturasi oksigen dalam darah dan denyut nadi dengan cara dijepitkan pada jari. Ukurannya ringkas sehingga mudah digunakan di fasilitas kesehatan maupun di rumah.',
                'features'    => ['Pengukuran non-invasif', 'Menampilkan saturasi oksigen dan denyut nadi', 'Ukuran ringkas', 'Mudah digunakan'],
            ],
            [
                'name'        => 'Glukometer',
                'category'    => 'diagnostik',
                'icon'        => 'bi-droplet-half',
                'is_featured' => false,
                'summary'     => 'Alat cek gula darah dengan sampel darah kecil untuk pemantauan mandiri.',
                'description' => 'Glukometer membantu pemantauan kadar gula darah secara berkala. Tersedia sebagai paket alat beserta strip tes dan lancet sesuai kebutuhan fasilitas kesehatan atau pengguna perorangan.',
                'features'    => ['Sampel darah kecil', 'Hasil pembacaan cepat', 'Tersedia strip tes dan lancet', 'Praktis dibawa'],
            ],
            [
                'name'        => 'Stetoskop',
                'category'    => 'diagnostik',
                'icon'        => 'bi-clipboard2-pulse',
                'is_featured' => false,
                'summary'     => 'Stetoskop untuk pemeriksaan bunyi jantung, paru-paru, dan pencernaan.',
                'description' => 'Stetoskop merupakan perlengkapan dasar pemeriksaan fisik bagi dokter, perawat, dan mahasiswa kesehatan. Tersedia pilihan model sesuai kebutuhan pemeriksaan.',
                'features'    => ['Tersedia model dewasa dan anak', 'Bahan nyaman dipakai', 'Perlengkapan dasar pemeriksaan fisik'],
            ],

            // Terapi & Pernapasan
            [
                'name'        => 'Nebulizer',
                'category'    => 'terapi-pernapasan',
                'icon'        => 'bi-wind',
                'is_featured' => true,
                'summary'     => 'Mengubah obat cair menjadi uap halus untuk terapi pernapasan.',
                'description' => 'Nebulizer digunakan untuk terapi inhalasi dengan mengubah obat cair menjadi aerosol yang dihirup melalui masker atau mouthpiece. Tersedia untuk kebutuhan klinik maupun perawatan di rumah.',
                'features'    => ['Tersedia masker dewasa dan anak', 'Mudah dioperasikan', 'Cocok untuk terapi inhalasi'],
            ],
            [
                'name'        => 'Konsentrator Oksigen',
                'category'    => 'terapi-pernapasan',
                'icon'        => 'bi-lungs',
                'is_featured' => false,
                'summary'     => 'Perangkat penghasil oksigen untuk dukungan terapi oksigen jangka panjang.',
                'description' => 'Konsentrator oksigen memisahkan oksigen dari udara sekitar sehingga dapat digunakan sebagai sumber oksigen untuk terapi. Spesifikasi dan kapasitas menyesuaikan kebutuhan fasilitas atau pasien.',
                'features'    => ['Sumber oksigen tanpa tabung isi ulang', 'Pilihan kapasitas sesuai kebutuhan', 'Mendukung terapi oksigen'],
            ],

            // Perabot & Mobilitas
            [
                'name'        => 'Kursi Roda',
                'category'    => 'perabot-mobilitas',
                'icon'        => 'bi-person-wheelchair',
                'is_featured' => true,
                'summary'     => 'Alat bantu mobilitas yang nyaman dan mudah dilipat.',
                'description' => 'Kursi roda membantu pasien dengan keterbatasan mobilitas untuk berpindah dengan aman dan nyaman. Tersedia pilihan model manual sesuai kebutuhan fasilitas kesehatan maupun penggunaan pribadi.',
                'features'    => ['Rangka kokoh', 'Dapat dilipat untuk penyimpanan', 'Dudukan dan sandaran nyaman'],
            ],
            [
                'name'        => 'Tempat Tidur Pasien',
                'category'    => 'perabot-mobilitas',
                'icon'        => 'bi-hospital',
                'is_featured' => true,
                'summary'     => 'Tempat tidur perawatan dengan sandaran yang dapat diatur.',
                'description' => 'Tempat tidur pasien dirancang untuk kenyamanan perawatan di rumah sakit, klinik, maupun perawatan di rumah. Pilihan jenis dan fitur menyesuaikan kebutuhan penggunaan.',
                'features'    => ['Sandaran dapat diatur', 'Dilengkapi pagar pengaman', 'Roda untuk memudahkan perpindahan'],
            ],
            [
                'name'        => 'Walker & Tongkat Bantu',
                'category'    => 'perabot-mobilitas',
                'icon'        => 'bi-universal-access',
                'is_featured' => false,
                'summary'     => 'Alat bantu jalan untuk membantu keseimbangan saat berjalan.',
                'description' => 'Walker dan tongkat bantu digunakan untuk menopang pengguna saat berjalan, misalnya pada masa pemulihan atau untuk lansia. Tinggi dapat disesuaikan pada banyak model.',
                'features'    => ['Tinggi dapat disesuaikan', 'Ringan dan mudah dibawa', 'Pegangan nyaman'],
            ],

            // Habis Pakai & Proteksi
            [
                'name'        => 'Masker Medis',
                'category'    => 'habis-pakai',
                'icon'        => 'bi-shield-check',
                'is_featured' => false,
                'summary'     => 'Masker sekali pakai untuk perlindungan di lingkungan layanan kesehatan.',
                'description' => 'Masker medis sekali pakai digunakan sebagai perlindungan dasar di fasilitas kesehatan dan area dengan kebutuhan kebersihan tinggi. Tersedia dalam kemasan boks sesuai jumlah kebutuhan.',
                'features'    => ['Sekali pakai', 'Kemasan boks', 'Tersedia dalam jumlah besar'],
            ],
            [
                'name'        => 'Sarung Tangan Pemeriksaan',
                'category'    => 'habis-pakai',
                'icon'        => 'bi-bandaid',
                'is_featured' => false,
                'summary'     => 'Sarung tangan sekali pakai untuk pemeriksaan dan tindakan medis ringan.',
                'description' => 'Sarung tangan pemeriksaan sekali pakai membantu menjaga kebersihan dan mengurangi risiko kontaminasi selama pemeriksaan. Tersedia pilihan ukuran dan bahan sesuai kebutuhan.',
                'features'    => ['Sekali pakai', 'Pilihan ukuran S, M, dan L', 'Kemasan boks'],
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                $data + ['slug' => Str::slug($data['name'])]
            );
        }
    }
}
