@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->body), 150))

@section('content')
<article class="container py-5" style="max-width: 900px">
    <a href="{{ route('articles.index') }}" class="text-decoration-none">← Semua berita</a>
    <p class="text-secondary mt-4">{{ $article->published_at->format('d F Y') }}</p>
    <h1 class="display-5 fw-bold mb-4">{{ $article->title }}</h1>

    @if ($article->image_url)
        <img src="{{ $article->image_url }}" class="img-fluid rounded-4 mb-4 w-100" alt="{{ $article->title }}">
    @endif

    @if ($article->excerpt)
        <p class="lead">{{ $article->excerpt }}</p>
    @endif

    <div class="fs-5" style="white-space: pre-line">{{ $article->body }}</div>
</article>
@endsection
