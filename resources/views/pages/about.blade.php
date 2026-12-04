@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<div class="title"><div class="wrap"><h1>Tentang Kami</h1></div></div>
<section class="wrap">
    <p class="pre">{{ $company->about }}</p>
    <h2>Visi</h2>
    <p>{{ $company->vision }}</p>
    <h2>Misi</h2>
    <ul>
        @foreach (explode("\n", $company->mission) as $misi)
            <li>{{ $misi }}</li>
        @endforeach
    </ul>
    <h2>Legalitas</h2>
    <table>
        <tr><th>NIB</th><td>{{ $company->nib }}</td></tr>
        <tr><th>SPPKP</th><td>{{ $company->sppkp }}</td></tr>
    </table>
</section>
@endsection
