<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav>
        <div class="nav-inner">
            <a class="brand" href="{{ route('saranas.index') }}">SISAP</a>
            <span>Sistem Informasi Sarana dan Prasarana</span>
        </div>
    </nav>
    <main class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
