@extends('layouts.admin')

@section('title', 'Artikel')

@section('content')
    <div class="head">
        <h1>Artikel</h1>
        <a class="button" href="{{ route('admin.articles.create') }}">+ Tambah Data</a>
    </div>

    <div class="table">
        <table>
            <tr><th>Gambar</th><th>Judul</th><th>Aksi</th></tr>
            @forelse ($articles as $article)
                <tr>
                    <td>
                        @if ($article->image)
                            <img class="thumb" src="{{ asset($article->image) }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $article->title }}</td>
                    <td class="actions">
                        <a class="button edit" href="{{ route('admin.articles.edit', $article) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Yakin hapus data ini?')">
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

    @include('partials.pager', ['data' => $articles])
@endsection
