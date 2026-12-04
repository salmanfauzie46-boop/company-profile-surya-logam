@extends('layouts.app')
@section('title', 'Artikel')

@section('content')
<div class="title"><div class="wrap"><h1>Artikel &amp; Berita</h1></div></div>
<section class="wrap">
    @include('pages.article-cards')
    @include('partials.pager', ['data' => $articles])
</section>
@endsection
