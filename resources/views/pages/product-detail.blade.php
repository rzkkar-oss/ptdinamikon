@extends('layouts.app')

@section('title', $product->name)
@section('description', $product->summary)
@section('wa_text', 'Halo ' . config('company.name') . ', saya tertarik dengan produk ' . $product->name . '. Mohon info harga dan ketersediaannya.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
        <h1 class="mb-2">{{ $product->name }}</h1>
        <p class="mb-0">{{ $product->summary }}</p>
    </div>
    <div class="page-header-wave">@include('partials.wave')</div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                @if ($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-hero-img mb-4">
                @endif

                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="icon-tile icon-tile-lg"><i class="bi {{ $product->icon }}"></i></span>
                    <div>
                        <a href="{{ route('products.index', ['kategori' => $product->category]) }}" class="badge-cat text-decoration-none small">
                            {{ $product->category_label }}
                        </a>
                        <h2 class="h4 mt-2 mb-0">{{ $product->name }}</h2>
                    </div>
                </div>

                <h3 class="h5">Deskripsi</h3>
                <p class="text-muted-2 mb-4">{{ $product->description }}</p>

                @if (! empty($product->features))
                    <h3 class="h5">Fitur utama</h3>
                    <ul class="list-unstyled d-grid gap-2 mb-4">
                        @foreach ($product->features as $feature)
                            <li class="d-flex gap-2">
                                <i class="bi bi-check-circle-fill text-info"></i>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="alert alert-info mb-0" role="note">
                    <i class="bi bi-info-circle me-1"></i>
                    Spesifikasi dapat berbeda sesuai merek dan tipe. Hubungi kami untuk informasi dan penawaran yang sesuai kebutuhan Anda.
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-soft p-4 position-sticky" style="top: 6rem;">
                    <h3 class="h5">Tertarik dengan produk ini?</h3>
                    <p class="text-muted-2 small">Kirim permintaan penawaran dan tim kami akan menghubungi Anda.</p>
                    <a href="{{ route('contact', ['produk' => $product->slug]) }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-envelope me-1"></i> Minta Penawaran
                    </a>
                    <a href="https://wa.me/{{ config('company.whatsapp') }}?text={{ rawurlencode('Halo ' . config('company.name') . ', saya tertarik dengan produk ' . $product->name . '. Mohon info harga dan ketersediaannya.') }}"
                       class="btn btn-wa w-100 mb-2" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1"></i> Tanya via WhatsApp
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Produk
                    </a>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <hr class="my-5">
            <h2 class="h4 mb-4">Produk terkait</h2>
            <div class="row g-4">
                @foreach ($related as $item)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.product-card', ['product' => $item])
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
