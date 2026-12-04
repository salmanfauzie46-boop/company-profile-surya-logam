<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Produk</title>
    <style>
        @page { margin: 32px 36px; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop { width: 100%; border-bottom: 3px solid #d21c24; margin-bottom: 18px; }
        .kop td { padding-bottom: 10px; vertical-align: middle; }
        .kop h1 { font-size: 18px; margin: 0 0 4px; color: #8b0f16; }
        h2 { text-align: center; font-size: 14px; margin: 0 0 14px; }
        .data { width: 100%; border-collapse: collapse; }
        .data th { background: #d21c24; color: #fff; text-align: left; }
        .data th, .data td { border: 1px solid #999; padding: 6px 8px; vertical-align: top; }
        .info { margin-top: 14px; }
    </style>
</head>
<body>
    <table class="kop">
        <tr>
            <td style="width:75px">
                <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('assets/img/logo.jpg'))) }}" width="60">
            </td>
            <td>
                <h1>{{ $company->name }}</h1>
                {{ $company->address }}<br>
                Telp/WA: {{ $company->phone }} | {{ $company->website }}
            </td>
        </tr>
    </table>

    <h2>LAPORAN DATA PRODUK</h2>

    <table class="data">
        <thead>
            <tr><th style="width:25px">No</th><th style="width:100px">Nama Produk</th><th style="width:140px">Deskripsi</th><th>Daftar Item</th></tr>
        </thead>
        <tbody>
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
        </tbody>
    </table>

    <p class="info">Total kategori produk: <b>{{ $products->count() }}</b><br>Dicetak pada: {{ $date }} WIB</p>
</body>
</html>
