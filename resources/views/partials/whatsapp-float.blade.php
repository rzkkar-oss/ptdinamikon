{{-- Tombol WhatsApp melayang (pojok kanan bawah). Param opsional: $waText --}}
@php
    $waText = $waText ?? 'Halo ' . config('company.name') . ', saya ingin bertanya tentang produk alat kesehatan.';
@endphp
<a href="https://wa.me/{{ config('company.whatsapp') }}?text={{ rawurlencode($waText) }}"
   class="wa-float" target="_blank" rel="noopener"
   aria-label="Chat WhatsApp {{ config('company.whatsapp_display') }}">
    <i class="bi bi-whatsapp"></i>
    <span class="wa-float-label">Chat WhatsApp</span>
</a>
