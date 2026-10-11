@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('description', 'Profil, visi, misi, dan nilai-nilai PT Dinamikon Inovasi Teknologi.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
            </ol>
        </nav>
        <h1 class="mb-2">Tentang Kami</h1>
        <p class="mb-0">Mengenal {{ config('company.name') }} dan komitmen kami dalam pengadaan alat kesehatan.</p>
    </div>
    <div class="page-header-wave">@include('partials.wave')</div>
</header>

{{-- Profil --}}
<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="eyebrow">Profil Perusahaan</span>
                <h2 class="section-title mb-3">Bergerak di bidang pengadaan alat kesehatan</h2>
                <p class="text-muted-2">
                    {{ config('company.name') }} adalah perusahaan yang bergerak di bidang pengadaan alat kesehatan. Kami membantu klinik, apotek, dan institusi kesehatan memperoleh peralatan yang mereka butuhkan melalui proses yang transparan dan terarah.
                </p>
                <p class="text-muted-2 mb-0">
                    Dengan semangat inovasi dan teknologi, kami terus meningkatkan cara kami melayani pelanggan — mulai dari konsultasi kebutuhan, penyediaan barang, hingga dukungan setelah barang diterima.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    @php
                        $highlights = [
                            ['bi-bullseye', 'Fokus pada kebutuhan', 'Rekomendasi disesuaikan dengan kebutuhan nyata Anda.'],
                            ['bi-clock-history', 'Tepat waktu', 'Perencanaan pengadaan yang rapi dan terukur.'],
                            ['bi-shield-check', 'Terpercaya', 'Komunikasi jelas dan penawaran yang transparan.'],
                            ['bi-lightbulb', 'Inovatif', 'Terus memperbaiki cara kami melayani.'],
                        ];
                    @endphp
                    @foreach ($highlights as [$icon, $title, $text])
                        <div class="col-sm-6">
                            <div class="card-soft p-4 h-100">
                                <span class="icon-tile icon-tile-soft mb-3"><i class="bi {{ $icon }}"></i></span>
                                <h3 class="h6">{{ $title }}</h3>
                                <p class="text-muted-2 small mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="section section-tint">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card-soft p-4 p-lg-5 h-100">
                    <span class="icon-tile mb-3"><i class="bi bi-eye"></i></span>
                    <h2 class="h3">Visi</h2>
                    <p class="text-muted-2 mb-0">{{ config('company.vision') }}</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card-soft p-4 p-lg-5 h-100">
                    <span class="icon-tile mb-3"><i class="bi bi-flag"></i></span>
                    <h2 class="h3">Misi</h2>
                    <ul class="text-muted-2 mb-0 ps-3 d-grid gap-2">
                        @foreach (config('company.missions') as $mission)
                            <li>{{ $mission }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Nilai --}}
<section class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 36rem;">
            <span class="eyebrow">Nilai Kami</span>
            <h2 class="section-title">Prinsip yang kami pegang</h2>
        </div>
        <div class="row g-4">
            @php
                $values = [
                    ['Integritas', 'Bekerja jujur dan terbuka kepada setiap pelanggan.'],
                    ['Inovasi', 'Selalu mencari cara yang lebih baik untuk melayani.'],
                    ['Ketepatan', 'Memenuhi kebutuhan pelanggan dengan teliti.'],
                    ['Kepedulian', 'Memahami bahwa alat kesehatan menyangkut kesehatan manusia.'],
                ];
            @endphp
            @foreach ($values as $i => [$title, $text])
                <div class="col-sm-6 col-lg-3">
                    <div class="card-soft card-hover p-4 h-100 text-center">
                        <span class="step-num mb-3">{{ $i + 1 }}</span>
                        <h3 class="h5">{{ $title }}</h3>
                        <p class="text-muted-2 small mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="cta-band text-center">
            <h2 class="mb-2">Mari berdiskusi tentang kebutuhan Anda</h2>
            <p class="text-white-50 mb-4">Tim kami siap membantu memilih alat kesehatan yang tepat.</p>
            <a href="{{ route('contact') }}" class="btn btn-sky btn-lg">Hubungi Kami</a>
        </div>
    </div>
</section>

@endsection
