@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <h1>{{ $product->exists ? 'Ubah' : 'Tambah' }} Produk</h1>

    <form class="form" method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <label for="name">Nama Produk</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" required>{{ old('description', $product->description) }}</textarea>

        <label for="items">Daftar Item (satu item per baris)</label>
        <textarea id="items" name="items" rows="8" required>{{ old('items', $product->items) }}</textarea>

        <label for="image">Gambar (jpg, png, webp, maksimal 2 MB)</label>
        @if ($product->image)
            <img class="preview" src="{{ asset($product->image) }}" alt="">
        @endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" >

        <div class="actions">
            <button type="submit">Simpan</button>
            <a href="{{ route('admin.products.index') }}">Batal</a>
        </div>
    </form>
@endsection
