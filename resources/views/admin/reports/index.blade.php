@extends('layouts.admin')

@section('title', 'Laporan Produk')

@section('content')
    <div class="head">
        <h1>Laporan Produk</h1>
        <a class="button" href="{{ route('admin.reports.pdf') }}">Download PDF</a>
    </div>

    <div class="table">
        <table>
            <tr><th>No</th><th>Nama Produk</th><th>Deskripsi</th><th>Daftar Item</th></tr>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ implode(', ', array_filter(array_map('trim', explode("\n", $product->items)))) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
