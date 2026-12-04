@extends('layouts.app')
@section('title', $article->title)

@section('content')
<div class="title"><div class="wrap"><h1>{{ $article->title }}</h1></div></div>
<section class="wrap">
    <div class="read">
        @if ($article->image)
            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
        @endif
        <p class="pre">{{ $article->content }}</p>
        <a href="{{ route('articles') }}">&larr; Kembali ke daftar artikel</a>
    </div>
</section>
@endsection
