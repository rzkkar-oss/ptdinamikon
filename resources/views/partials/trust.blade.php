@php
    $legalItems = collect(config('company.legal', []))
        ->filter(fn ($row) => filled($row['number'] ?? null))
        ->values();

    $clients = collect(config('company.clients', []))
        ->filter(fn ($row) => filled($row['name'] ?? null))
        ->map(function ($row) {
            $row['logo_url'] = null;
            if (filled($row['logo'] ?? null) && file_exists(public_path('images/clients/' . $row['logo']))) {
                $row['logo_url'] = asset('images/clients/' . $row['logo']);
            }
            return $row;
        })
        ->values();
@endphp

@if ($legalItems->isNotEmpty())
<section class="section section-tint">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 40rem;">
            <span class="eyebrow">Legalitas</span>
            <h2 class="section-title">Perusahaan resmi dan terdaftar</h2>
            <p class="text-muted-2 mb-0">Kami menjalankan usaha pengadaan alat kesehatan sesuai ketentuan yang berlaku.</p>
        </div>
        <div class="row g-3 justify-content-center">
            @foreach ($legalItems as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="legal-item">
                        <i class="bi bi-patch-check-fill"></i>
                        <div>
                            <strong>{{ $item['label'] }}</strong>
                            <small>{{ $item['number'] }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($clients->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 40rem;">
            <span class="eyebrow">Klien Kami</span>
            <h2 class="section-title">Dipercaya oleh</h2>
        </div>
                <div class="marquee">
            <div class="marquee-track">
                {{-- Salinan 1 --}}
                @foreach ($clients as $client)
                    <div class="marquee-item">
                        <div class="client-tile" title="{{ $client['name'] }}">
                            @if ($client['logo_url'])
                                <img src="{{ $client['logo_url'] }}" alt="{{ $client['name'] }}" loading="lazy">
                            @else
                                {{ $client['name'] }}
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Salinan 2 (kembar, agar putaran tidak terputus) --}}
                @foreach ($clients as $client)
                    <div class="marquee-item" aria-hidden="true">
                        <div class="client-tile">
                            @if ($client['logo_url'])
                                <img src="{{ $client['logo_url'] }}" alt="" loading="lazy">
                            @else
                                {{ $client['name'] }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
