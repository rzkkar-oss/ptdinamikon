<footer class="site-footer pt-5">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-5">
                <div class="mb-3">
                    @include('partials.logo', ['variant' => 'putih', 'height' => 54])
                </div>
                <p class="mb-0" style="max-width: 26rem;">
                    {{ config('company.tagline') }}. Kami membantu klinik, apotek, dan fasilitas kesehatan memenuhi kebutuhan alat kesehatan dengan layanan yang jelas dan tepat waktu.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="mb-3">Menu</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('products.index') }}">Produk</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="mb-3">Kontak</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li class="d-flex gap-2"><i class="bi bi-geo-alt text-info"></i><span>{{ config('company.address') }}</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-telephone text-info"></i><span>{{ config('company.phone') }}</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-whatsapp text-info"></i><a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener">{{ config('company.whatsapp_display') }}</a></li>
                    <li class="d-flex gap-2"><i class="bi bi-envelope text-info"></i><span>{{ config('company.email') }}</span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom py-3 small d-flex flex-column flex-md-row justify-content-between gap-1">
            <span>&copy; {{ date('Y') }} {{ config('company.name') }}. Hak cipta dilindungi.</span>
            <span>Pengadaan alat kesehatan</span>
        </div>
    </div>
</footer>
