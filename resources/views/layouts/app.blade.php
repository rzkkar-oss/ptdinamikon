<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a4f82">
    <meta name="description" content="@yield('description', config('company.name') . ' — ' . config('company.tagline') . '.')">
    <title>@hasSection('title')@yield('title') — {{ config('company.name') }}@else{{ config('company.name') }} — Pengadaan Alat Kesehatan @endif</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    @include('partials.header')

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @include('partials.whatsapp-float', ['waText' => trim($__env->yieldContent('wa_text')) ?: null])
</body>
</html>
