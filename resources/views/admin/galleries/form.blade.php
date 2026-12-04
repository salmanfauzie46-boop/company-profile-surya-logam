@extends('layouts.admin')

@section('title', 'Foto Galeri')

@section('content')
    <h1>{{ $gallery->exists ? 'Ubah' : 'Tambah' }} Foto Galeri</h1>

    <form class="form" method="POST" enctype="multipart/form-data"
          action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">
        @csrf
        @if ($gallery->exists)
            @method('PUT')
        @endif

        <label for="title">Judul Foto</label>
        <input id="title" type="text" name="title" value="{{ old('title', $gallery->title) }}" required>

        <label for="image">Gambar (jpg, png, webp, maksimal 2 MB)</label>
        @if ($gallery->image)
            <img class="preview" src="{{ asset($gallery->image) }}" alt="">
        @endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $gallery->exists ? '' : 'required' }}>

        <div class="actions">
            <button type="submit">Simpan</button>
            <a href="{{ route('admin.galleries.index') }}">Batal</a>
        </div>
    </form>
@endsection
