@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="title"><div class="wrap"><h1>Produk Kami</h1></div></div>
<section class="wrap">
    @include('pages.product-cards')
</section>
@endsection
