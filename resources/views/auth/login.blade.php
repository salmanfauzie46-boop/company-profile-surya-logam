<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Surya Logam Universal</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login">
    <form method="POST" action="{{ route('login.process') }}" class="box">
        @csrf
        <img src="{{ asset('assets/img/logo.jpg') }}" alt="Logo SLU">
        <h1>Login Admin</h1>

        @if (session('success'))
            <div class="alert ok">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert err">{{ $errors->first() }}</div>
        @endif

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit">Masuk</button>
        <a href="{{ route('home') }}">&larr; Kembali ke website</a>
    </form>
</body>
</html>
