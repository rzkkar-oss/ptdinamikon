{{-- Kartu produk. Param: $product --}}
<div class="card-soft card-hover h-100 d-flex flex-column overflow-hidden">
    <div class="product-thumb">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <i class="bi {{ $product->icon }}"></i>
        @endif
    </div>
    <div class="p-4 d-flex flex-column flex-grow-1">
        <span class="badge-cat align-self-start small mb-2">{{ $product->category_label }}</span>
        <h3 class="h5 mb-2">{{ $product->name }}</h3>
        <p class="text-muted-2 small flex-grow-1">{{ $product->summary }}</p>
        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary w-100 mt-2">
            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>
