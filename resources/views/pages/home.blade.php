@extends('layouts.app')

@section('content')
<section class="hero" style="background-image:url('{{ asset('assets/img/stok.jpg') }}')">
    <div class="wrap">
        <h1>{{ $company->tagline }}</h1>
        <p>Stainless steel, aluminium, baja, tembaga, kuningan, dan material logam lainnya.</p>
        <a class="btn" href="{{ route('products') }}">Lihat Produk</a>
        <a class="btn ghost" href="{{ route('contact') }}">Hubungi Kami</a>
    </div>
</section>

<section class="wrap split">
    <div>
        <h2>Tentang Kami</h2>
        <p>{{ explode("\n", $company->about)[0] }}</p>
        <a class="btn" href="{{ route('about') }}">Selengkapnya</a>
    </div>
    <img src="{{ asset('assets/img/gudang.jpg') }}" alt="Gudang">
</section>

<section class="stats"><div class="wrap cols">
    <div><b>{{ $company->founded_year }}</b>Tahun berdiri</div>
    <div><b>{{ $products->count() }}</b>Kategori produk</div>
    <div><b>PKP</b>Legalitas jelas</div>
</div></section>

<section class="wrap">
    <h2>Divisi Produk Kami</h2>
    @include('pages.product-cards')
</section>

<section class="soft"><div class="wrap">
    <h2>Mengapa Memilih Kami</h2>
    <div class="grid">
        @foreach (['Reputasi Baik' => 'Menjaga integritas dan membangun hubungan jangka panjang.', 'Kepuasan Pelanggan' => 'Produk berkualitas dan layanan yang responsif.', 'Legalitas Jelas' => 'Beroperasi sesuai peraturan yang berlaku.', 'Harga Bersaing' => 'Nilai terbaik dengan harga kompetitif.', 'Quality Control' => 'Pemeriksaan ketat sebelum barang dikirim.'] as $judul => $isi)
            <div class="value"><h3>{{ $judul }}</h3><p>{{ $isi }}</p></div>
        @endforeach
    </div>
</div></section>

<section class="wrap">
    <h2>Artikel Terbaru</h2>
    @include('pages.article-cards')
</section>
@endsection
