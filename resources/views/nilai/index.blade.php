@extends('layouts.app')

@section('title', 'Isi nilai')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Isi nilai & rapor</h1>
            <p class="lead">Pilih kelas, semester, dan mata pelajaran, lalu isi nilai satu kelas sekaligus. Siswa bisa melihat nilainya, tapi tidak bisa mengubah.</p>
        </div>
    </div>

    <form method="GET" class="panel panel-pad" aria-label="Pilih kelas yang akan dinilai">
        <div class="form-grid cols-3">
            <div class="field">
                <label for="kelas">Kelas</label>
                <select id="kelas" name="kelas" required>
                    <option value="">Pilih kelas</option>
                    @foreach ($daftarKelas as $kelas)
                        <option value="{{ $kelas }}" @selected(($filter['kelas'] ?? null) === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="semester">Semester</label>
                <select id="semester" name="semester" required>
                    <option value="">Pilih semester</option>
                    @foreach (range(1, config('absensi.jumlah_semester')) as $s)
                        <option value="{{ $s }}" @selected((int) ($filter['semester'] ?? 0) === $s)>Semester {{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="mapel">Mata pelajaran</label>
                <input id="mapel" type="text" name="mapel" value="{{ $filter['mapel'] ?? '' }}" list="daftar-mapel" required maxlength="100" placeholder="contoh: Matematika">
                <datalist id="daftar-mapel">
                    @foreach ($daftarMapel as $mapel)
                        <option value="{{ $mapel }}">
                    @endforeach
                </datalist>
            </div>
        </div>
        <button class="btn" type="submit">Tampilkan siswa</button>
    </form>

    @if ($siapIsi)
        <section class="section" aria-labelledby="judul-isi">
            <div class="section-head">
                <h2 id="judul-isi">{{ $filter['mapel'] }} · {{ $filter['kelas'] }} · Semester {{ $filter['semester'] }}</h2>
                <span class="sub">{{ $students->count() }} siswa</span>
            </div>
            <p class="sub section-note">Kolom nilai yang kosong tidak diubah. Untuk menghapus nilai, buka rapor siswanya.</p>
            @if ($students->isEmpty())
                <div class="panel empty"><strong>Tidak ada siswa di kelas ini.</strong></div>
            @else
                <form method="POST" action="{{ route('nilai.store') }}" class="panel">
                    @csrf
                    <input type="hidden" name="semester" value="{{ $filter['semester'] }}">
                    <input type="hidden" name="mapel" value="{{ $filter['mapel'] }}">
                    <div class="table-wrap">
                        <table class="stack">
                            <thead>
                                <tr><th scope="col">Siswa</th><th scope="col">Nilai (0 sampai 100)</th><th scope="col">Capaian / catatan</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $s)
                                    @php($ada = $s->grades->first())
                                    <tr>
                                        <td class="cell-main">
                                            <a class="cell-title" href="{{ route('nilai.show', $s) }}">{{ $s->name }}</a>
                                            <div class="sub">NIS {{ $s->nis }}</div>
                                        </td>
                                        <td data-label="Nilai">
                                            <input class="score-input" type="number" name="nilai[{{ $s->id }}][score]" min="0" max="100" step="1" inputmode="numeric"
                                                   value="{{ old('nilai.'.$s->id.'.score', $ada?->score) }}" aria-label="Nilai {{ $s->name }}">
                                        </td>
                                        <td data-label="Catatan" class="wrap cell-block">
                                            <input type="text" name="nilai[{{ $s->id }}][description]" maxlength="500"
                                                   value="{{ old('nilai.'.$s->id.'.description', $ada?->description) }}" aria-label="Catatan untuk {{ $s->name }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="save-bar save-bar-sticky">
                        <button class="btn" type="submit">Simpan nilai</button>
                    </div>
                </form>
            @endif
        </section>
    @endif

    <section class="section" aria-labelledby="judul-rapor">
        <div class="section-head">
            <h2 id="judul-rapor">Lihat rapor siswa</h2>
        </div>
        <form method="GET" class="manual-row toolbar" role="search">
            <label for="cari" class="visually-hidden">Cari siswa</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau NIS">
            <button class="btn btn-ghost" type="submit">Cari</button>
        </form>
        @if ($cari !== '')
            <div class="panel">
                @if ($hasilCari->isEmpty())
                    <div class="empty"><strong>Tidak ada siswa yang cocok dengan "{{ $cari }}".</strong></div>
                @else
                    <ul class="items">
                        @foreach ($hasilCari as $s)
                            <li class="item-row">
                                <div>
                                    <div class="item-title">{{ $s->name }}</div>
                                    <div class="sub">{{ collect([$s->kelas, 'NIS '.$s->nis])->filter()->implode(' · ') }}</div>
                                </div>
                                <a class="btn btn-ghost btn-small" href="{{ route('nilai.show', $s) }}">Buka rapor</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </section>
@endsection
