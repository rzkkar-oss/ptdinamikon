@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Hubungi PT Dinamikon Inovasi Teknologi untuk konsultasi dan permintaan penawaran alat kesehatan.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>
        <h1 class="mb-2">Hubungi Kami</h1>
        <p class="mb-0">Sampaikan kebutuhan alat kesehatan Anda. Kami akan menghubungi Anda secepatnya.</p>
    </div>
    <div class="page-header-wave">@include('partials.wave')</div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4 g-lg-5">

            {{-- Form --}}
            <div class="col-lg-7">
                <div class="card-soft p-4 p-lg-5">
                    <h2 class="h4 mb-4">Kirim pesan</h2>

                    @if (session('success'))
                        <div class="alert alert-success d-flex gap-2" role="alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            Mohon periksa kembali isian Anda.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" novalidate>
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor telepon</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" id="subject" name="subject"
                                       value="{{ old('subject', $selected ? 'Permintaan penawaran: ' . $selected->name : '') }}"
                                       class="form-control @error('subject') is-invalid @enderror" required>
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="6"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Tuliskan jenis alat, jumlah, dan kebutuhan lainnya…" required>{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-send me-1"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info --}}
            <div class="col-lg-5">
                <div class="card-soft p-4 p-lg-5 mb-4">
                    <h2 class="h4 mb-4">Informasi kontak</h2>
                    <ul class="list-unstyled d-grid gap-4 mb-0">
                        <li class="d-flex gap-3">
                            <span class="icon-tile icon-tile-soft flex-shrink-0"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <strong class="d-block">Alamat</strong>
                                <span class="text-muted-2">{{ config('company.address') }}</span>
                                <a class="d-block small mt-1" target="_blank" rel="noopener"
                                   href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('company.name') . ', ' . config('company.address')) }}">
                                    <i class="bi bi-box-arrow-up-right me-1"></i>Buka di Google Maps
                                </a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <span class="icon-tile icon-tile-soft flex-shrink-0"><i class="bi bi-telephone"></i></span>
                            <div>
                                <strong class="d-block">Telepon</strong>
                                <a class="text-muted-2 text-decoration-none" href="tel:{{ preg_replace('/[^0-9+]/', '', config('company.phone')) }}">{{ config('company.phone') }}</a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <span class="icon-tile icon-tile-soft flex-shrink-0"><i class="bi bi-whatsapp"></i></span>
                            <div>
                                <strong class="d-block">WhatsApp</strong>
                                <a class="text-muted-2 text-decoration-none" target="_blank" rel="noopener"
                                   href="https://wa.me/{{ config('company.whatsapp') }}">{{ config('company.whatsapp_display') }}</a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <span class="icon-tile icon-tile-soft flex-shrink-0"><i class="bi bi-envelope"></i></span>
                            <div>
                                <strong class="d-block">Email</strong>
                                <span class="text-muted-2">{{ config('company.email') }}</span>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <span class="icon-tile icon-tile-soft flex-shrink-0"><i class="bi bi-clock"></i></span>
                            <div>
                                <strong class="d-block">Jam layanan</strong>
                                <span class="text-muted-2">{{ config('company.hours') }}</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="card-soft p-4">
                    <h3 class="h6 mb-1">Butuh jawaban cepat?</h3>
                    <p class="text-muted-2 small">Chat langsung dengan tim kami lewat WhatsApp.</p>
                    <a href="https://wa.me/{{ config('company.whatsapp') }}?text={{ rawurlencode('Halo ' . config('company.name') . ', saya ingin bertanya tentang produk alat kesehatan.') }}"
                       class="btn btn-wa w-100" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
