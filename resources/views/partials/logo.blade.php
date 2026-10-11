
@php
    $variant = $variant ?? 'biru';
    $height  = $height ?? 40;
    $file    = $variant === 'putih' ? 'images/logo-putih.png' : 'images/logo.png';
@endphp
<img src="{{ asset($file) }}" alt="{{ config('company.name') }}" height="{{ $height }}" style="height: {{ $height }}px; width: auto;">
