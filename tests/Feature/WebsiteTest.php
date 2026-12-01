<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(PreventRequestForgery::class);
        $this->seed(ProductSeeder::class);
    }

    public function test_halaman_utama_tampil(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PT Dinamikon Inovasi Teknologi')
            ->assertSee('Tensimeter Digital');
    }

    public function test_halaman_tentang_tampil(): void
    {
        $this->get('/tentang')->assertOk()->assertSee('Visi');
    }

    public function test_daftar_produk_tampil_dan_terpaginasi(): void
    {
        $this->get('/produk')->assertOk()->assertSee('Produk Alat Kesehatan');

        // 12 produk, 9 per halaman -> ada halaman 2.
        $this->get('/produk?page=2')->assertOk();
    }

    public function test_filter_kategori_dan_pencarian(): void
    {
        $this->get('/produk?kategori=terapi-pernapasan')
            ->assertOk()
            ->assertSee('Nebulizer')
            ->assertDontSee('Tensimeter Digital');

        $this->get('/produk?q=kursi')
            ->assertOk()
            ->assertSee('Kursi Roda')
            ->assertDontSee('Nebulizer');
    }

    public function test_kategori_tidak_valid_diabaikan(): void
    {
        // Kategori tidak dikenal = tampilkan semua produk (halaman 1, urut abjad).
        $this->get('/produk?kategori=tidak-ada')->assertOk()->assertSee('Glukometer')->assertSee('Nebulizer');
    }

    public function test_detail_produk_tampil(): void
    {
        $product = Product::where('slug', 'tensimeter-digital')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Tensimeter Digital')
            ->assertSee('Minta Penawaran');
    }

    public function test_gambar_produk_dipakai_jika_file_ada_dan_ikon_jika_tidak(): void
    {
        $product = Product::create([
            'name' => 'Temporary Nebulizer', 'slug' => 'temporary-nebulizer', 'category' => 'terapi-pernapasan',
            'summary' => 'Temporary test product.', 'description' => 'Temporary test product description.',
            'features' => [], 'icon' => 'bi-wind', 'is_featured' => false,
        ]);
        $file = public_path('images/products/temporary-nebulizer.png');

        $this->assertNull($product->image_url);

        // PNG 1x1 sementara.
        file_put_contents($file, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='));

        try {
            $this->assertStringEndsWith('images/products/temporary-nebulizer.png', $product->fresh()->image_url);
            $this->get('/produk?kategori=terapi-pernapasan')->assertOk()->assertSee('images/products/temporary-nebulizer.png', false);
        } finally {
            @unlink($file);
        }

        $this->assertNull($product->fresh()->image_url);
    }

    public function test_data_resmi_dan_whatsapp_tampil(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Jl. Anggrek No. 24')
            ->assertSee('(021) 7428650')
            ->assertSee('https://wa.me/6285117359192', false);

        $this->get('/tentang')->assertOk()->assertSee(config('company.vision'));
    }

    public function test_tombol_whatsapp_produk_memuat_nama_produk(): void
    {
        $this->get('/produk/nebulizer')
            ->assertOk()
            ->assertSee('wa.me/6285117359192?text=', false)
            ->assertSee('Nebulizer');
    }

    public function test_legalitas_dan_klien_tersembunyi_saat_kosong(): void
    {
        config(['company.clients' => [], 'company.legal' => []]);
        $this->get('/')->assertOk()->assertDontSee('Dipercaya oleh')->assertDontSee('Perusahaan resmi dan terdaftar');
    }

    public function test_legalitas_dan_klien_tampil_saat_diisi(): void
    {
        config([
            'company.legal'   => [['label' => 'Izin PAK', 'number' => 'ABC-123'], ['label' => 'NIB', 'number' => '']],
            'company.clients' => [['name' => 'Klinik Contoh Sehat']],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Perusahaan resmi dan terdaftar')
            ->assertSee('ABC-123')
            ->assertDontSee('NIB')          // baris tanpa nomor tidak ditampilkan
            ->assertSee('Dipercaya oleh')
            ->assertSee('Klinik Contoh Sehat');
    }

    public function test_detail_produk_tidak_ada_menghasilkan_404(): void
    {
        $this->get('/produk/tidak-ada')->assertNotFound();
    }

    public function test_halaman_kontak_mengisi_subjek_dari_produk(): void
    {
        $this->get('/kontak?produk=nebulizer')
            ->assertOk()
            ->assertSee('Permintaan penawaran: Nebulizer');
    }

    public function test_kirim_pesan_kontak_berhasil(): void
    {
        $this->post('/kontak', [
            'name'    => 'Budi Santoso',
            'email'   => 'budi@example.com',
            'phone'   => '081234567890',
            'subject' => 'Permintaan penawaran',
            'message' => 'Kami membutuhkan 5 unit tensimeter digital.',
        ])->assertRedirect(route('contact'))->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com']);
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_kirim_pesan_kontak_divalidasi(): void
    {
        $this->from('/kontak')
            ->post('/kontak', ['name' => '', 'email' => 'bukan-email', 'subject' => '', 'message' => 'pendek'])
            ->assertRedirect('/kontak')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::count());
    }
}
