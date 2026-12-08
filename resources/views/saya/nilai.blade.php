@extends('layouts.app')

@section('title', 'Nilai')

@section('content')
    @php
        $angka = fn (float $nilai) => number_format($nilai, 1, ',', '.');
    @endphp

    <div class="page-head">
        <div class="page-head-text">
            <h1>Nilai</h1>
            <p class="lead">Nilai diisi oleh guru dan admin, jadi hanya bisa kamu lihat di sini.</p>
        </div>
        <div class="actions">
            <span @class(['chip', 'chip-tampil' => $student->show_grades, 'chip-sembunyi' => ! $student->show_grades])>
                {{ $student->show_grades ? 'Tampil di kartu publik' : 'Tidak tampil di kartu publik' }}
            </span>
            <a class="tap-link" href="{{ route('saya.profil.edit') }}">Ubah pengaturan</a>
        </div>
    </div>

    @if (! $dipilih)
        <div class="panel empty">
            <strong>Belum ada nilai.</strong>
            Nilai muncul di sini setelah guru atau admin mengisinya.
        </div>
    @else
        @php
            $nilaiUrut = $dipilih['nilai']->sortByDesc('score');
            $tertinggi = $nilaiUrut->first();
            $terendah = $nilaiUrut->last();
            $selisih = $sebelumnya ? round($dipilih['rata'] - $sebelumnya['rata'], 1) : null;
        @endphp

        <nav class="semester-tabs" aria-label="Pilih semester" id="rapor">
            @foreach ($rekap as $s)
                <a href="{{ route('saya.nilai', ['semester' => $s['semester']]) }}#rapor" class="semester-tab"
                   @if ($s['semester'] === $dipilih['semester']) aria-current="page" @endif>
                    <span>Semester</span>
                    <strong>{{ $s['semester'] }}</strong>
                </a>
            @endforeach
        </nav>

        <section class="panel report" aria-labelledby="judul-semester">
            <div class="report-head">
                <div>
                    <h2 id="judul-semester">Semester {{ $dipilih['semester'] }}</h2>
                    <p class="sub">{{ $dipilih['jumlah'] }} mata pelajaran</p>
                </div>
                <div class="report-avg">
                    <span class="stat-label">Rata-rata</span>
                    <strong>{{ $angka($dipilih['rata']) }}</strong>
                </div>
            </div>

            <dl class="report-facts">
                @if ($selisih !== null)
                    <div>
                        <dt>Dibanding semester {{ $sebelumnya['semester'] }}</dt>
                        <dd @class(['is-up' => $selisih > 0, 'is-down' => $selisih < 0])>
                            @if ($selisih > 0)
                                Naik {{ $angka($selisih) }}
                            @elseif ($selisih < 0)
                                Turun {{ $angka(abs($selisih)) }}
                            @else
                                Sama
                            @endif
                        </dd>
                    </div>
                @endif
                <div>
                    <dt>Tertinggi</dt>
                    <dd>{{ $tertinggi->score }} <span>{{ $tertinggi->subject }}</span></dd>
                </div>
                @if ($dipilih['jumlah'] > 1)
                    <div>
                        <dt>Terendah</dt>
                        <dd>{{ $terendah->score }} <span>{{ $terendah->subject }}</span></dd>
                    </div>
                @endif
            </dl>

            <ul class="subjects">
                @foreach ($dipilih['nilai']->sortBy('subject') as $nilai)
                    <li class="subject">
                        <div class="subject-top">
                            <span class="subject-name">{{ $nilai->subject }}</span>
                            <strong class="subject-score">{{ $nilai->score }}</strong>
                        </div>
                        <div class="subject-bar" aria-hidden="true"><span style="width: {{ min(100, max(0, $nilai->score)) }}%"></span></div>
                        @if ($nilai->description)
                            <p class="subject-note">{{ $nilai->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>

        <p class="sub report-foot">Rata-rata semua semester <strong class="score">{{ $angka($student->averageScore()) }}</strong>.</p>
    @endif
@endsection
