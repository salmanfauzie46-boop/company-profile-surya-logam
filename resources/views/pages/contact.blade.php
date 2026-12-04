@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<div class="title"><div class="wrap"><h1>Hubungi Kami</h1></div></div>
<section class="wrap">
    <table>
        <tr><th>Alamat</th><td>{{ $company->address }}</td></tr>
        <tr><th>Telp / WhatsApp</th><td>{{ $company->phone }}</td></tr>
        <tr><th>Website</th><td>{{ $company->website }}</td></tr>
    </table>
    <iframe title="Peta lokasi" src="https://maps.google.com/maps?q={{ urlencode('Pergudangan Nusa Indah Jurumudi Benda Tangerang') }}&output=embed" loading="lazy"></iframe>
</section>
@endsection
