<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    {{-- Profil siswa (banyak yang di bawah umur) tidak perlu muncul di Google --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#e9edf2">
    <title>@yield('title') | {{ config('absensi.nama_sekolah') }}</title>
    @yield('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="@aset('css/kartu.css')">
    <link rel="stylesheet" href="@aset('css/profil.css')">
</head>
<body>
    <main class="page @yield('page-class')">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
