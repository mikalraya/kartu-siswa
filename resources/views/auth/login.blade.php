<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1f3a5f">
    <title>Masuk | {{ config('absensi.nama_sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="@aset('css/app.css')">
</head>
<body>
    <div class="login">
        <header class="login-brand">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true"></span>
                <span class="brand-text">
                    {{ config('absensi.nama_sekolah') }}
                    <small>Kartu siswa digital</small>
                </span>
            </div>

            <div class="login-pitch">
                <p class="login-title">Satu kartu untuk absen dan memperkenalkan diri.</p>
                <p>Tempel kartu di gerbang untuk absen datang dan pulang. Tempel ke HP siapa pun untuk menunjukkan CV, portofolio, dan prestasimu.</p>
                <dl class="login-ways">
                    <div><dt>Guru dan admin</dt><dd>Masuk dengan email sekolah.</dd></div>
                    <div><dt>Siswa</dt><dd>Masuk dengan NIS dan password dari tata usaha.</dd></div>
                </dl>
            </div>
        </header>

        <main class="login-main">
            <form method="POST" action="{{ url('/login') }}" class="panel login-card">
                @csrf
                <h1>Masuk</h1>
                <p class="lead">Kartu siswa {{ config('absensi.nama_sekolah') }}</p>

                <div class="field">
                    <label for="login">Email atau NIS</label>
                    <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false"
                           aria-describedby="login-hint @error('login') login-error @enderror" @error('login') aria-invalid="true" @enderror>
                    <div class="hint" id="login-hint">Guru dan admin pakai email. Siswa pakai NIS.</div>
                    @error('login') <div class="error" id="login-error" role="alert">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>

                <div class="field">
                    <label class="check"><input type="checkbox" name="ingat" value="1"> Tetap masuk di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-block">Masuk</button>
            </form>
            <p class="login-help">Lupa password? Minta password baru ke tata usaha sekolah.</p>
        </main>
    </div>
</body>
</html>
