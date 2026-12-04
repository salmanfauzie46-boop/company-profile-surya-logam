@extends('layouts.admin')

@section('title', 'Artikel')

@section('content')
    <h1>{{ $article->exists ? 'Ubah' : 'Tambah' }} Artikel</h1>

    <form class="form" method="POST" enctype="multipart/form-data"
          action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
        @csrf
        @if ($article->exists)
            @method('PUT')
        @endif

        <label for="title">Judul</label>
        <input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" required>

        <label for="content">Isi Artikel</label>
        <textarea id="content" name="content" rows="10" required>{{ old('content', $article->content) }}</textarea>

        <label for="image">Gambar (jpg, png, webp, maksimal 2 MB)</label>
        @if ($article->image)
            <img class="preview" src="{{ asset($article->image) }}" alt="">
        @endif
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" >

        <div class="actions">
            <button type="submit">Simpan</button>
            <a href="{{ route('admin.articles.index') }}">Batal</a>
        </div>
    </form>
@endsection
