@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
    <div class="head">
        <h1>Galeri</h1>
        <a class="button" href="{{ route('admin.galleries.create') }}">+ Tambah Data</a>
    </div>

    <div class="table">
        <table>
            <tr><th>Gambar</th><th>Judul Foto</th><th>Aksi</th></tr>
            @forelse ($galleries as $gallery)
                <tr>
                    <td>
                        @if ($gallery->image)
                            <img class="thumb" src="{{ asset($gallery->image) }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $gallery->title }}</td>
                    <td class="actions">
                        <a class="button edit" href="{{ route('admin.galleries.edit', $gallery) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Yakin hapus data ini?')">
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

    @include('partials.pager', ['data' => $galleries])
@endsection
