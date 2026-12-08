@extends('layouts.app')

@section('title', 'Rapor '.$student->name)

@section('content')
    <a class="back" href="{{ route('nilai.index') }}">Isi nilai & rapor</a>
    <div class="page-head">
        <div class="page-head-text">
            <h1>Rapor {{ $student->name }}</h1>
            <p class="lead">
                {{ collect([$student->kelas, 'NIS '.$student->nis])->filter()->implode(' · ') }}.
                @if ($student->averageScore() !== null)
                    Rata-rata keseluruhan <strong class="score">{{ number_format($student->averageScore(), 1, ',', '.') }}</strong>.
                @endif
            </p>
        </div>
        <span @class(['chip', 'chip-tampil' => $student->show_grades, 'chip-sembunyi' => ! $student->show_grades])>
            {{ $student->show_grades ? 'Nilai tampil di kartu publik' : 'Nilai tidak tampil di kartu publik' }}
        </span>
    </div>

    <details class="add panel" @if ($errors->any()) open @endif>
        <summary>Tambah atau ubah satu nilai</summary>
        <form method="POST" action="{{ route('nilai.store') }}" class="details-body">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="semester">Semester</label>
                    <select id="semester" name="semester" required>
                        @foreach (range(1, config('absensi.jumlah_semester')) as $s)
                            <option value="{{ $s }}" @selected((int) old('semester') === $s)>Semester {{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="mapel">Mata pelajaran</label>
                    <input id="mapel" type="text" name="mapel" value="{{ old('mapel') }}" list="daftar-mapel" required maxlength="100">
                    <datalist id="daftar-mapel">
                        @foreach ($daftarMapel as $mapel)
                            <option value="{{ $mapel }}">
                        @endforeach
                    </datalist>
                </div>
                <div class="field">
                    <label for="score">Nilai (0 sampai 100)</label>
                    <input id="score" type="number" name="nilai[{{ $student->id }}][score]" min="0" max="100" step="1" inputmode="numeric" required value="{{ old('nilai.'.$student->id.'.score') }}">
                </div>
                <div class="field">
                    <label for="description">Capaian / catatan</label>
                    <input id="description" type="text" name="nilai[{{ $student->id }}][description]" maxlength="500" value="{{ old('nilai.'.$student->id.'.description') }}">
                </div>
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Simpan nilai</button>
                <span class="sub">Kalau mapel di semester itu sudah ada, nilainya diganti.</span>
            </div>
        </form>
    </details>

    @include('partials.rapor', ['rekap' => $rekap, 'hapus' => true])
@endsection
