@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <div class="cards">
        @foreach ($totals as $label => $total)
            <div class="stat"><b>{{ $total }}</b>{{ $label }}</div>
        @endforeach
    </div>

    <h2>Artikel Terbaru</h2>
    <div class="table">
        <table>
            <tr><th>Judul</th><th>Tanggal</th></tr>
            @forelse ($latest as $article)
                <tr><td>{{ $article->title }}</td><td>{{ $article->created_at->format('d-m-Y') }}</td></tr>
            @empty
                <tr><td colspan="2">Belum ada artikel.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
