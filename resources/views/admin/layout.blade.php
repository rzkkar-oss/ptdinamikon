<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Admin') · PT Dinamikon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>body{background:#f3f6fb;color:#172b4d}.admin-nav{background:#0b2d50;min-height:100vh}.admin-nav a{color:#dce9f7;text-decoration:none;display:block;padding:.65rem .8rem;border-radius:.55rem}.admin-nav a:hover{background:#184b78;color:white}.panel-card{border:0;border-radius:1rem;box-shadow:0 5px 24px #102a4310}.table img{width:68px;height:48px;object-fit:cover;border-radius:.45rem}</style>
</head>
<body>
<div class="container-fluid"><div class="row">
    <aside class="col-lg-2 admin-nav p-3">
        <a href="{{ route('admin.dashboard') }}" class="fw-bold fs-5 mb-3">DINAMIKON <small class="d-block fw-normal fs-6">Administrator</small></a>
        <nav class="d-grid gap-1">
            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a>
            <a href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper me-2"></i>Artikel / Berita</a>
            <a href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam me-2"></i>Produk / Layanan</a>
            <a href="{{ route('admin.gallery.index') }}"><i class="bi bi-images me-2"></i>Galeri</a>
            <a href="{{ route('admin.company.edit') }}"><i class="bi bi-building me-2"></i>Profil Perusahaan</a>
            <a href="{{ route('admin.reports.products') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Laporan Produk PDF</a>
            <a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Lihat Website</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-4">@csrf<button class="btn btn-outline-light w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form>
    </aside>
    <main class="col-lg-10 p-3 p-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 mb-1">@yield('heading','Dashboard')</h1><div class="text-secondary">Panel pengelolaan PT Dinamikon</div></div><span class="badge text-bg-light">{{ auth()->user()->name }}</span></div>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger"><strong>Periksa isian:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
