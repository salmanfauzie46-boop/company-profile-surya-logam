@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
    <h1>Profil Perusahaan</h1>

    <form class="form" method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PUT')

        <label for="name">Nama Perusahaan</label>
        <input id="name" type="text" name="name" value="{{ old('name', $profile->name) }}" required>

        <label for="tagline">Tagline</label>
        <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" required>

        <label for="about">Tentang Perusahaan</label>
        <textarea id="about" name="about" rows="8" required>{{ old('about', $profile->about) }}</textarea>

        <label for="vision">Visi</label>
        <textarea id="vision" name="vision" rows="3" required>{{ old('vision', $profile->vision) }}</textarea>

        <label for="mission">Misi (satu poin per baris)</label>
        <textarea id="mission" name="mission" rows="5" required>{{ old('mission', $profile->mission) }}</textarea>

        <label for="founded_year">Tahun Berdiri</label>
        <input id="founded_year" type="text" name="founded_year" value="{{ old('founded_year', $profile->founded_year) }}" required>

        <label for="address">Alamat</label>
        <textarea id="address" name="address" rows="3" required>{{ old('address', $profile->address) }}</textarea>

        <label for="phone">Telepon / WhatsApp (diawali 08)</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required>

        <label for="website">Website</label>
        <input id="website" type="text" name="website" value="{{ old('website', $profile->website) }}" required>

        <label for="nib">NIB</label>
        <input id="nib" type="text" name="nib" value="{{ old('nib', $profile->nib) }}" required>

        <label for="sppkp">SPPKP</label>
        <input id="sppkp" type="text" name="sppkp" value="{{ old('sppkp', $profile->sppkp) }}" required>

        <div class="actions">
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
@endsection
