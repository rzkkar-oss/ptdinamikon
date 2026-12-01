<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ArticlePageController;
use App\Http\Controllers\GalleryPageController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductReportController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/berita', [ArticlePageController::class, 'index'])->name('articles.index');
Route::get('/berita/{article:slug}', [ArticlePageController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryPageController::class, 'index'])->name('gallery.index');

Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/laporan/produk.pdf', ProductReportController::class)->name('reports.products');
    Route::get('/profil-perusahaan', [CompanyProfileController::class, 'edit'])->name('company.edit');
    Route::put('/profil-perusahaan', [CompanyProfileController::class, 'update'])->name('company.update');
    Route::delete('/profil-perusahaan', [CompanyProfileController::class, 'destroy'])->name('company.destroy');
    Route::resource('/artikel', AdminArticleController::class)->names('articles')->parameters(['artikel' => 'article'])->except(['show']);
    Route::resource('/produk', AdminProductController::class)->names('products')->parameters(['produk' => 'product'])->except(['show']);
    Route::resource('/galeri', GalleryController::class)->names('gallery')->parameters(['galeri' => 'gallery'])->except(['show']);
});
