@extends('layouts.app')

@section('title', 'Rekap absensi')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Rekap absensi</h1>
            <p class="lead">
                {{ $tanggal->translatedFormat('l, j F Y') }}
                @if ($tanggal->isToday())
                    (hari ini)
                @endif
            </p>
        </div>
        <form method="GET" class="actions" aria-label="Pilih tanggal rekap">
            <label for="tanggal" class="visually-hidden">Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal->toDateString() }}" max="{{ today()->toDateString() }}" class="input-auto">
            <button class="btn btn-ghost" type="submit">Tampilkan</button>
            @unless ($tanggal->isToday())
                <a href="{{ route('dashboard') }}" class="btn btn-ghost">Hari ini</a>
            @endunless
        </form>
    </div>

    <div class="stats">
        @foreach ($stat as $label => $nilai)
            <div class="stat">
                <div class="stat-value">{{ $nilai }}</div>
                <div class="stat-label">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <section class="section" aria-labelledby="judul-datang">
        <div class="section-head">
            <h2 id="judul-datang">Sudah datang</h2>
            <span class="sub">{{ $absen->count() }} siswa, urut dari yang terakhir datang</span>
        </div>
        <div class="panel table-wrap">
            @if ($absen->isEmpty())
                <div class="empty">
                    <strong>Belum ada yang absen pada tanggal ini.</strong>
                    Tap kartu dari menu Scan absen atau alat di gerbang akan muncul di sini.
                </div>
            @else
                <table class="stack">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Kelas</th>
                            <th scope="col">Datang</th>
                            <th scope="col">Pulang</th>
                            <th scope="col">Status</th>
                            <th scope="col">Dicatat oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($absen as $a)
                            <tr>
                                <td class="cell-main">
                                    <div class="cell-title">{{ $a->student->name }}</div>
                                    <div class="sub">NIS {{ $a->student->nis }}</div>
                                </td>
                                <td data-label="Kelas" class="nowrap">{{ $a->student->kelas ?: '-' }}</td>
                                <td data-label="Datang" class="num">{{ $a->check_in_at?->format('H:i') ?? '-' }}</td>
                                <td data-label="Pulang" class="num">{{ $a->check_out_at?->format('H:i') ?? 'Belum' }}</td>
                                <td data-label="Status"><span class="chip chip-{{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                                <td data-label="Dicatat oleh" class="sub">{{ $a->check_in_source }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>

    <section class="section" aria-labelledby="judul-belum">
        <div class="section-head">
            <h2 id="judul-belum">Belum datang</h2>
            <span class="sub">{{ $belumDatang->count() }} siswa</span>
        </div>
        <div class="panel table-wrap">
            @if ($belumDatang->isEmpty())
                <div class="empty"><strong>Semua siswa sudah absen.</strong></div>
            @else
                <table class="stack">
                    <thead><tr><th scope="col">Nama</th><th scope="col">NIS</th><th scope="col">Kelas</th></tr></thead>
                    <tbody>
                        @foreach ($belumDatang as $s)
                            <tr>
                                <td class="cell-main"><div class="cell-title">{{ $s->name }}</div></td>
                                <td data-label="NIS" class="num">{{ $s->nis }}</td>
                                <td data-label="Kelas" class="nowrap">{{ $s->kelas ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection
