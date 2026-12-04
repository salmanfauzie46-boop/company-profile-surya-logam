<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $company->tagline) | {{ $company->name }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div class="topbar"><div class="wrap">
        <span>Kota Tangerang, Banten</span>
        <span>Telp / WhatsApp: {{ $company->phone }}</span>
    </div></div>

    <header><div class="wrap">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo SLU">
            <span><b>SURYA LOGAM</b><small>UNIVERSAL</small></span>
        </a>
        <input type="checkbox" id="nav">
        <label for="nav" class="burger">&#9776;</label>
        <nav>
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('about') }}">Tentang Kami</a>
            <a href="{{ route('products') }}">Produk</a>
            <a href="{{ route('articles') }}">Artikel</a>
            <a href="{{ route('gallery') }}">Galeri</a>
            <a href="{{ route('contact') }}">Kontak</a>
            @if (session()->has('admin_id'))
                <a href="{{ route('admin.dashboard') }}" class="btn-admin">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-admin">Login Admin</a>
            @endif
        </nav>
    </div></header>

    <main>@yield('content')</main>

    <footer>
        <div class="wrap cols">
            <div><h4>{{ $company->name }}</h4><p>{{ $company->tagline }}. Berdiri sejak {{ $company->founded_year }}.</p></div>
            <div><h4>Alamat</h4><p>{{ $company->address }}</p></div>
            <div><h4>Kontak</h4><p>{{ $company->phone }}<br>{{ $company->website }}</p></div>
        </div>
        <div class="copy">&copy; {{ date('Y') }} {{ $company->name }}</div>
    </footer>

    <a class="wa" href="https://wa.me/62{{ ltrim(str_replace('-', '', $company->phone), '0') }}" target="_blank" rel="noopener">Chat WhatsApp</a>
</body>
</html>