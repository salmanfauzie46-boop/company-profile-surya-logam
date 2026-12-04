@extends('layouts.app')
@section('title', 'Galeri')

@section('content')
<div class="title"><div class="wrap"><h1>Galeri Produk</h1></div></div>
<section class="wrap">
    <div class="grid">
        @foreach ($galleries as $foto)
            <figure class="card"><img src="{{ asset($foto->image) }}" alt="{{ $foto->title }}"><figcaption class="body">{{ $foto->title }}</figcaption></figure>
        @endforeach
    </div>
</section>
@endsection
