<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1f3a5f">
    <title>@yield('title', 'Panel') | {{ config('absensi.nama_sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="@aset('css/app.css')">
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $siswa = $user->isSiswa() ? $user->student : null;

        /* Menu per peran: [label, nama route, pola route yang menandai halaman aktif, catatan kecil] */
        $menu = $user->isSiswa()
            ? [
                'Kartu saya' => [
                    ['Beranda kartu', 'saya.beranda', ['saya.beranda'], null],
                ],
                'Isi kartu' => [
                    ['Profil & data pribadi', 'saya.profil.edit', ['saya.profil.*'], null],
                    ['CV & pengalaman', 'saya.cv.index', ['saya.cv.*'], null],
                    ['Portofolio', 'saya.portofolio.index', ['saya.portofolio.*'], null],
                    ['Dokumen', 'saya.dokumen.index', ['saya.dokumen.*'], null],
                ],
                'Sekolah' => [
                    ['Nilai', 'saya.nilai', ['saya.nilai'], 'dari guru'],
                ],
                'Akun' => [
                    ['Ganti password', 'saya.password.edit', ['saya.password.*'], null],
                ],
            ]
            : array_filter([
                'Absensi' => [
                    ['Rekap harian', 'dashboard', ['dashboard'], null],
                    ['Scan absen', 'scan', ['scan'], null],
                ],
                'Akademik' => [
                    ['Isi nilai & rapor', 'nilai.index', ['nilai.*'], null],
                ],
                'Data siswa' => $user->isAdmin() ? [
                    ['Siswa & kartu', 'kartu.index', ['kartu.*', 'siswa.edit', 'siswa.update'], null],
                    ['Tambah siswa', 'siswa.create', ['siswa.create', 'siswa.store'], null],
                ] : [],
            ]);

        $peran = match (true) {
            $user->isSiswa() => collect(['Siswa', $siswa?->kelas])->filter()->implode(' · '),
            $user->isAdmin() => 'Admin tata usaha',
            default => 'Guru',
        };
        $inisial = $siswa?->initials()
            ?? \Illuminate\Support\Str::of($user->name)->explode(' ')->filter()->take(2)
                ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('');
    @endphp

    <a class="skip-link" href="#isi">Lewati ke isi halaman</a>

    <div class="shell">
        <header class="appbar">
            <button type="button" class="menu-btn" aria-expanded="false" aria-controls="menu-utama" data-menu-open>
                <svg viewBox="0 0 22 22" aria-hidden="true"><path d="M3 6h16M3 11h16M3 16h16"/></svg>
                Menu
            </button>
            <a href="{{ $user->homeUrl() }}" class="brand">
                <span class="brand-text">{{ config('absensi.nama_sekolah') }}</span>
                <span class="brand-mark" aria-hidden="true"></span>
            </a>
        </header>

        <div class="sidebar" id="menu-utama">
            <div class="sidebar-head">
                <a href="{{ $user->homeUrl() }}" class="brand">
                    <span class="brand-mark" aria-hidden="true"></span>
                    <span class="brand-text">
                        {{ config('absensi.nama_sekolah') }}
                        <small>Kartu siswa digital</small>
                    </span>
                </a>
                <button type="button" class="btn btn-light btn-small sidebar-close" data-menu-close>Tutup</button>
            </div>

            <nav class="nav" aria-label="Menu utama">
                @foreach ($menu as $grup => $tautan)
                    <div class="nav-group" role="group" aria-labelledby="menu-{{ $loop->index }}">
                        <p class="nav-label" id="menu-{{ $loop->index }}">{{ $grup }}</p>
                        @foreach ($tautan as [$label, $namaRoute, $polaAktif, $catatan])
                            <a href="{{ route($namaRoute) }}" class="nav-link"
                               @if (request()->routeIs(...$polaAktif)) aria-current="page" @endif>
                                {{ $label }}
                                @if ($catatan)
                                    <span class="nav-note">{{ $catatan }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="sidebar-foot">
                {{-- Siswa: blok nama membuka halaman ubah profil. Guru/admin belum punya halaman profil, jadi bukan link. --}}
                @php($tagWho = $user->isSiswa() ? 'a' : 'div')
                <{{ $tagWho }} @class(['who', 'who-link' => $user->isSiswa()])
                    @if ($user->isSiswa()) href="{{ route('saya.profil.edit') }}" @endif>
                    @if ($siswa?->photoUrl())
                        <img class="who-avatar" src="{{ $siswa->photoUrl() }}" alt="" width="36" height="36">
                    @else
                        <span class="who-avatar" aria-hidden="true">{{ $inisial }}</span>
                    @endif
                    <div>
                        <div class="who-name">{{ $user->name }}</div>
                        <div class="who-role">{{ $peran }}</div>
                        @if ($user->isSiswa())
                            <span class="visually-hidden">, ubah profil</span>
                        @endif
                    </div>
                </{{ $tagWho }}>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-light btn-small">Keluar</button>
                </form>
            </div>
        </div>
        <div class="scrim" data-menu-close hidden></div>

        <main class="main" id="isi" tabindex="-1">
            <div class="container">
                @if (session('status'))
                    <div class="flash" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="flash flash-error" role="alert">
                        Ada isian yang belum benar:
                        <ul>
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script>
    /* Laci menu untuk HP & tablet: Escape menutup, fokus kembali ke tombol Menu, isi di belakang tidak bisa difokus. */
    (() => {
        const tombolMenu = document.querySelector('[data-menu-open]');
        const laci = document.getElementById('menu-utama');
        const tirai = document.querySelector('.scrim');
        const belakang = [document.getElementById('isi'), document.querySelector('.appbar')];
        const layarLebar = window.matchMedia('(min-width: 1024px)');

        function buka() {
            document.body.classList.add('menu-open');
            tombolMenu.setAttribute('aria-expanded', 'true');
            tirai.hidden = false;
            belakang.forEach((el) => { el.inert = true; });
            (laci.querySelector('[aria-current="page"]') || laci.querySelector('a, button')).focus();
        }

        function tutup(kembalikanFokus = true) {
            if (!document.body.classList.contains('menu-open')) return;
            document.body.classList.remove('menu-open');
            tombolMenu.setAttribute('aria-expanded', 'false');
            tirai.hidden = true;
            belakang.forEach((el) => { el.inert = false; });
            if (kembalikanFokus) tombolMenu.focus();
        }

        tombolMenu.addEventListener('click', buka);
        document.querySelectorAll('[data-menu-close]').forEach((el) => el.addEventListener('click', () => tutup()));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') tutup(); });
        layarLebar.addEventListener('change', (e) => { if (e.matches) tutup(false); });
    })();
    </script>
    @stack('scripts')
</body>
</html>
