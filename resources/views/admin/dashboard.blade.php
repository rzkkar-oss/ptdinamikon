@extends('admin.layout')
@section('title','Dashboard')
@section('heading','Dashboard Admin')
@section('content')
<div class="row g-3 mb-4">
@foreach(['Artikel'=>'articles','Produk'=>'products','Galeri'=>'gallery','Pesan kontak'=>'messages'] as $label=>$key)
<div class="col-6 col-xl-3"><div class="card panel-card"><div class="card-body"><div class="text-secondary">{{ $label }}</div><div class="display-6 fw-semibold">{{ $counts[$key] }}</div></div></div></div>
@endforeach
</div>
<div class="row g-3"><div class="col-xl-8"><div class="card panel-card"><div class="card-body"><div class="d-flex justify-content-between"><h2 class="h5">Artikel terbaru</h2><a href="{{ route('admin.articles.create') }}">Tambah</a></div><div class="list-group list-group-flush">@forelse($recentArticles as $article)<a class="list-group-item px-0" href="{{ route('admin.articles.edit',$article) }}">{{ $article->title }} <small class="text-secondary">{{ $article->created_at->format('d/m/Y') }}</small></a>@empty<p class="text-secondary">Belum ada artikel.</p>@endforelse</div></div></div></div>
<div class="col-xl-4"><div class="card panel-card"><div class="card-body"><h2 class="h5">Menu pengelolaan</h2><div class="d-grid gap-2"><a class="btn btn-outline-primary" href="{{ route('admin.products.create') }}">Tambah produk</a><a class="btn btn-outline-primary" href="{{ route('admin.gallery.create') }}">Unggah foto galeri</a><a class="btn btn-outline-primary" href="{{ route('admin.company.edit') }}">Ubah profil perusahaan</a><a class="btn btn-primary" href="{{ route('admin.reports.products') }}">Cetak laporan produk PDF</a></div></div></div></div></div>
@endsection
