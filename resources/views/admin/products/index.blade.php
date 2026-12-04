@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <div class="head">
        <h1>Produk</h1>
        <a class="button" href="{{ route('admin.products.create') }}">+ Tambah Data</a>
    </div>

    <div class="table">
        <table>
            <tr><th>Gambar</th><th>Nama Produk</th><th>Aksi</th></tr>
            @forelse ($products as $product)
                <tr>
                    <td>
                        @if ($product->image)
                            <img class="thumb" src="{{ asset($product->image) }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td class="actions">
                        <a class="button edit" href="{{ route('admin.products.edit', $product) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div>

    @include('partials.pager', ['data' => $products])
@endsection
