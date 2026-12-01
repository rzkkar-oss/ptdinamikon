<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin Test', 'email' => 'admin@test.local', 'password' => Hash::make('secret-pass')]);
    }

    public function test_admin_routes_are_protected_and_manual_login_works(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.login.store'), ['email' => 'admin@test.local', 'password' => 'secret-pass'])->assertSessionHasErrors('email');
        $this->admin();
        $this->post(route('admin.login.store'), ['email' => 'admin@test.local', 'password' => 'secret-pass'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_can_create_and_delete_article_with_image(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post(route('admin.articles.store'), [
            'title' => 'Berita Baru', 'excerpt' => 'Ringkasan berita', 'body' => 'Isi artikel cukup panjang untuk lolos validasi.',
            'published_at' => now()->format('Y-m-d H:i:s'), 'image' => UploadedFile::fake()->image('news.jpg'),
        ])->assertRedirect(route('admin.articles.index'));
        $article = Article::firstOrFail();
        Storage::disk('public')->assertExists($article->image_path);
        $this->delete(route('admin.articles.destroy', $article))->assertSessionHas('success');
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_all_crud_forms_validate_required_fields(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.articles.store'), [])->assertSessionHasErrors(['title', 'body']);
        $this->post(route('admin.products.store'), [])->assertSessionHasErrors(['name', 'category', 'summary', 'description', 'icon']);
        $this->post(route('admin.gallery.store'), [])->assertSessionHasErrors(['title', 'image']);
        $this->put(route('admin.company.update'), [])->assertSessionHasErrors(['name']);
    }

    public function test_admin_can_manage_products_and_company_profile(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post(route('admin.products.store'), [
            'name' => 'Alat Contoh', 'category' => 'diagnostik', 'summary' => 'Ringkasan alat.',
            'description' => 'Deskripsi produk cukup lengkap.', 'features_text' => "Cepat\nAkurat", 'icon' => 'bi-heart-pulse',
        ])->assertRedirect(route('admin.products.index'));
        $product = Product::firstOrFail();
        $this->put(route('admin.company.update'), ['name' => 'PT Dinamikon Baru', 'email' => 'info@example.test'])->assertSessionHas('success');
        $this->assertDatabaseHas('company_profiles', ['name' => 'PT Dinamikon Baru']);
        $this->delete(route('admin.products.destroy', $product))->assertSessionHas('success');
    }

    public function test_gallery_image_upload_and_dashboard_counts(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $this->post(route('admin.gallery.store'), ['title' => 'Kegiatan', 'caption' => 'Foto kegiatan', 'image' => UploadedFile::fake()->image('gallery.png')])->assertRedirect(route('admin.gallery.index'));
        $gallery = GalleryItem::firstOrFail();
        Storage::disk('public')->assertExists($gallery->image_path);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('1');
    }

    public function test_product_report_returns_a_pdf_download(): void
    {
        $this->actingAs($this->admin());
        $response = $this->get(route('admin.reports.products'));
        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_published_articles_and_gallery_are_publicly_visible(): void
    {
        Storage::fake('public');
        $article = Article::create(['title' => 'Artikel Publik', 'excerpt' => 'Ringkasan', 'body' => 'Isi berita publik yang cukup panjang.', 'published_at' => now()]);
        Storage::disk('public')->put('gallery/foto.jpg', 'image');
        GalleryItem::create(['title' => 'Foto kegiatan', 'caption' => 'Keterangan foto', 'image_path' => 'gallery/foto.jpg']);

        $this->get(route('articles.index'))->assertOk()->assertSee('Artikel Publik');
        $this->get(route('articles.show', $article))->assertOk()->assertSee('Isi berita publik');
        $this->get(route('gallery.index'))->assertOk()->assertSee('Foto kegiatan');
    }
}
