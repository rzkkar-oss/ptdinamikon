@extends('layouts.app')

@section('description', 'PT Dinamikon Inovasi Teknologi — mitra pengadaan alat kesehatan untuk klinik, apotek, dan fasilitas kesehatan.')

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow">Pengadaan Alat Kesehatan</span>
                <h1 class="fw-bold mb-3">Mitra andal untuk kebutuhan alat kesehatan fasilitas Anda</h1>
                <p class="lead mb-4">
                    {{ config('company.name') }} membantu klinik, apotek, dan institusi kesehatan menemukan, mengadakan, dan menerima alat kesehatan yang tepat — dengan proses yang jelas dari konsultasi hingga pengiriman.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-sky btn-lg">
                        Lihat Produk <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">Minta Penawaran</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-panel">
                    <p class="text-white-50 small fw-semibold text-uppercase mb-3" style="letter-spacing:.1em;">Kategori produk</p>
                    @foreach ($categories as $key => $cat)
                        <a class="item" href="{{ route('products.index', ['kategori' => $key]) }}">
                            <i class="bi {{ $cat['icon'] }}"></i>
                            <span>
                                {{ $cat['label'] }}
                                <small>{{ $cat['desc'] }}</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave">@include('partials.wave')</div>
</section>

{{-- ============ LAYANAN ============ --}}
<section class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 40rem;">
            <span class="eyebrow">Layanan Kami</span>
            <h2 class="section-title">Dari kebutuhan hingga barang sampai di tempat</h2>
            <p class="text-muted-2">Kami mendampingi setiap tahap pengadaan agar fasilitas kesehatan Anda bisa fokus melayani pasien.</p>
        </div>

        <div class="row g-4">
            @php
                $services = [
                    ['bi-search-heart', 'Pengadaan Alat Kesehatan', 'Penyediaan berbagai alat kesehatan sesuai kebutuhan klinik, apotek, dan institusi.'],
                    ['bi-chat-dots', 'Konsultasi Kebutuhan', 'Diskusi untuk menentukan jenis dan jumlah alat yang paling sesuai dengan anggaran Anda.'],
                    ['bi-truck', 'Pengiriman', 'Pengiriman barang ke lokasi Anda dengan pengemasan yang aman.'],
                    ['bi-headset', 'Dukungan Purna Jual', 'Tim kami siap membantu pertanyaan setelah barang diterima.'],
                ];
            @endphp
            @foreach ($services as [$icon, $title, $text])
                <div class="col-sm-6 col-lg-3">
                    <div class="card-soft card-hover h-100 p-4">
                        <span class="icon-tile mb-3"><i class="bi {{ $icon }}"></i></span>
                        <h3 class="h5">{{ $title }}</h3>
                        <p class="text-muted-2 mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PRODUK UNGGULAN ============ --}}
<section class="section section-tint">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow">Produk Unggulan</span>
                <h2 class="section-title mb-0">Alat kesehatan yang paling sering dicari</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($featured as $product)
                <div class="col-md-6 col-lg-4">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">Belum ada produk. Jalankan <code>php artisan db:seed</code> untuk mengisi contoh data.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ ALUR KERJA ============ --}}
<section class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 40rem;">
            <span class="eyebrow">Cara Kerja</span>
            <h2 class="section-title">Empat langkah sederhana</h2>
        </div>

        <div class="row g-4">
            @php
                $steps = [
                    ['Sampaikan kebutuhan', 'Ceritakan jenis alat, jumlah, dan waktu yang Anda perlukan.'],
                    ['Terima penawaran', 'Kami menyiapkan penawaran yang sesuai dengan kebutuhan Anda.'],
                    ['Pengadaan & pengiriman', 'Setelah disetujui, barang kami siapkan dan kirim ke lokasi Anda.'],
                    ['Dukungan lanjutan', 'Hubungi kami kapan saja bila ada pertanyaan setelah barang diterima.'],
                ];
            @endphp
            @foreach ($steps as $i => [$title, $text])
                <div class="col-sm-6 col-lg-3">
                    <div class="d-flex gap-3">
                        <span class="step-num flex-shrink-0">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="h6 mb-1">{{ $title }}</h3>
                            <p class="text-muted-2 small mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ LEGALITAS & KLIEN (tampil otomatis bila diisi di config/company.php) ============ --}}
@include('partials.trust')

{{-- ============ CTA ============ --}}
<section class="pb-5 pt-4">
    <div class="container">
        <div class="cta-band text-center text-lg-start">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <h2 class="mb-2">Butuh alat kesehatan untuk fasilitas Anda?</h2>
                    <p class="mb-0 text-white-50">Sampaikan kebutuhan Anda dan tim kami akan menghubungi Anda secepatnya.</p>
                </div>
                <div class="col-lg-5 text-lg-end d-flex flex-wrap gap-2 justify-content-center justify-content-lg-end">
                    <a href="https://wa.me/{{ config('company.whatsapp') }}?text={{ rawurlencode('Halo ' . config('company.name') . ', saya ingin bertanya tentang produk alat kesehatan.') }}"
                       class="btn btn-wa btn-lg" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i> WhatsApp</a>
                    <a href="{{ route('contact') }}" class="btn btn-sky btn-lg">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
