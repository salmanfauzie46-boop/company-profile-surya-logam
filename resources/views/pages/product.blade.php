@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="title"><div class="wrap"><h1>{{ $product->name }}</h1></div></div>
<section class="wrap">
    <div class="split">
        <div>
            <p>{{ $product->description }}</p>
            <ul>
                @foreach (explode("\n", $product->items) as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <a class="btn" href="{{ route('contact') }}">Minta Penawaran</a>
        </div>
        @if ($product->image)
            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        @else
            <div class="noimg">{{ $product->name }}</div>
        @endif
    </div>
</section>
@endsection
