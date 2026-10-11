@extends('layouts.app')

@section('title', 'Produk')
@section('description', 'Katalog alat kesehatan PT Dinamikon Inovasi Teknologi: diagnostik, terapi pernapasan, mobilitas, dan perlengkapan habis pakai.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Produk</li>
            </ol>
        </nav>
        <h1 class="mb-2">Produk Alat Kesehatan</h1>
        <p class="mb-0">Jelajahi katalog alat kesehatan kami. Hubungi kami untuk penawaran sesuai kebutuhan Anda.</p>
    </div>
    <div class="page-header-wave">@include('partials.wave')</div>
</header>

<section class="section pt-4">
    <div class="container">

        {{-- Filter --}}
        <div class="row g-3 align-items-center mb-4">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index', array_filter(['q' => $q])) }}"
                       class="btn btn-sm {{ $kategori ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
                    @foreach ($categories as $key => $cat)
                        <a href="{{ route('products.index', array_filter(['kategori' => $key, 'q' => $q])) }}"
                           class="btn btn-sm {{ $kategori === $key ? 'btn-primary' : 'btn-outline-primary' }}">
                            <i class="bi {{ $cat['icon'] }} me-1"></i>{{ $cat['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2">
                    @if ($kategori)
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari produk…" aria-label="Cari produk">
                    <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
                </form>
            </div>
        </div>

        {{-- Grid --}}
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-md-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12">
                    <div class="card-soft text-center p-5">
                        <i class="bi bi-search display-5 text-muted-2"></i>
                        <h2 class="h5 mt-3">Produk tidak ditemukan</h2>
                        <p class="text-muted-2">Coba kata kunci atau kategori lain, atau hubungi kami untuk kebutuhan khusus.</p>
                        <div>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">Lihat semua produk</a>
                            <a href="{{ route('contact') }}" class="btn btn-primary">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="mt-5">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</section>

@endsection
