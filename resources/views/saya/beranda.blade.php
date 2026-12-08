@extends('layouts.app')

@section('title', 'Kartu saya')

@push('styles')
    <link rel="stylesheet" href="@aset('css/kartu.css')">
@endpush

@section('content')
    @php
        $isian = [
            [
                'judul' => 'Foto',
                'ket' => 'Tampil di kartu pelajar digital.',
                'selesai' => (bool) $student->photo_path,
                'route' => 'saya.profil.edit',
                'aksi' => $student->photo_path ? 'Ganti' : 'Unggah',
            ],
            [
                'judul' => 'Headline & tentang saya',
                'ket' => $student->headline ?: 'Satu kalimat tentang dirimu, lalu cerita singkat.',
                'selesai' => filled($student->headline) && filled($student->bio),
                'route' => 'saya.profil.edit',
                'aksi' => 'Ubah',
            ],
            [
                'judul' => 'CV & pengalaman',
                'ket' => $student->cv_entries_count.' isian: pendidikan, PKL, organisasi, prestasi, keahlian.',
                'selesai' => $student->cv_entries_count > 0,
                'route' => 'saya.cv.index',
                'aksi' => $student->cv_entries_count > 0 ? 'Ubah' : 'Isi',
            ],
            [
                'judul' => 'Portofolio',
                'ket' => $student->portfolios_count.' karya atau proyek.',
                'selesai' => $student->portfolios_count > 0,
                'route' => 'saya.portofolio.index',
                'aksi' => $student->portfolios_count > 0 ? 'Ubah' : 'Isi',
            ],
            [
                'judul' => 'Dokumen',
                'ket' => $student->documents_count.' file PDF, misalnya sertifikat atau surat PKL.',
                'selesai' => $student->documents_count > 0,
                'route' => 'saya.dokumen.index',
                'aksi' => $student->documents_count > 0 ? 'Ubah' : 'Unggah',
            ],
            [
                'judul' => 'Data pribadi',
                'ket' => 'Tanggal lahir dan kontak orang tua. Privat, tidak tampil di kartu.',
                'selesai' => $student->birth_date !== null && filled($student->parent_name) && filled($student->parent_phone),
                'route' => 'saya.profil.edit',
                'aksi' => 'Ubah',
            ],
        ];
        $jumlahSelesai = collect($isian)->where('selesai', true)->count();
        $belumDiisi = collect($isian)->where('selesai', false);
    @endphp

    <div class="page-head">
        <div class="page-head-text">
            <h1>Halo, {{ \Illuminate\Support\Str::of($student->name)->explode(' ')->first() }}</h1>
            <p class="lead">Ini kartu pelajar digitalmu. Lengkapi isinya supaya orang yang menempelkan kartumu ke HP langsung tahu kemampuan dan pengalamanmu.</p>
        </div>
    </div>

    <div class="split">
        <section aria-labelledby="judul-kartu">
            <h2 id="judul-kartu" class="visually-hidden">Kartu pelajar</h2>
            <div class="my-card">
                @include('profil._kartu-flip', ['student' => $student])
            </div>

            <div class="card-state">
                @if ($student->activeCard)
                    <span class="chip chip-aktif">Kartu NFC aktif</span>
                    <span @class(['chip', 'chip-tampil' => $student->is_public, 'chip-sembunyi' => ! $student->is_public])>
                        {{ $student->is_public ? 'Profil tampil' : 'Profil disembunyikan' }}
                    </span>
                @else
                    <span class="chip chip-kosong">Kartu NFC belum didaftarkan</span>
                @endif
            </div>
            <p class="sub">
                @if ($student->activeCard)
                    Saat kartumu ditempel ke HP, orang lain membuka profil publikmu.
                    @unless ($student->is_public)
                        Sekarang yang terlihat hanya pesan "profil disembunyikan".
                    @endunless
                @else
                    Hubungi tata usaha untuk mendaftarkan kartu. Isi profilmu tetap bisa dilengkapi dari sekarang.
                @endif
            </p>
            <div class="actions">
                @if ($student->activeCard)
                    <a class="btn" href="{{ route('profil.show', $student->activeCard->token) }}" target="_blank" rel="noopener">Lihat kartu publik saya</a>
                @endif
                <a class="btn btn-ghost" href="{{ route('saya.profil.edit') }}">Ubah profil</a>
            </div>
        </section>

        <section class="panel" aria-labelledby="judul-isi">
            <div class="panel-head">
                <h2 id="judul-isi">Isi kartumu</h2>
                <span class="progress-count"><strong>{{ $jumlahSelesai }}</strong>/{{ count($isian) }}</span>
            </div>
            <div class="progress">
                <div class="meter" role="img" aria-label="{{ $jumlahSelesai }} dari {{ count($isian) }} bagian sudah diisi">
                    @foreach ($isian as $item)
                        <span @class(['meter-seg', 'is-on' => $loop->index < $jumlahSelesai])></span>
                    @endforeach
                </div>
                <p class="progress-note">
                    @if ($belumDiisi->isEmpty())
                        Semua bagian sudah terisi. Perbarui kapan saja kalau ada yang berubah.
                    @else
                        Tinggal {{ $belumDiisi->count() }} lagi: {{ $belumDiisi->pluck('judul')->map(fn ($judul) => strtolower($judul))->implode(', ') }}.
                    @endif
                </p>
            </div>
            <ul class="checklist">
                {{-- Yang belum diisi di atas, supaya langsung terlihat --}}
                @foreach (collect($isian)->sortBy('selesai') as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" @class(['check-row', 'is-done' => $item['selesai'], 'is-todo' => ! $item['selesai']])>
                            <span class="check-mark" aria-hidden="true">
                                @if ($item['selesai'])
                                    <svg viewBox="0 0 16 16"><path d="M3.5 8 6.5 11 12.5 5"/></svg>
                                @endif
                            </span>
                            <span class="check-body">
                                <span class="check-title">
                                    {{ $item['judul'] }}
                                    <span class="visually-hidden">({{ $item['selesai'] ? 'sudah diisi' : 'belum diisi' }})</span>
                                </span>
                                <span class="check-note">{{ $item['ket'] }}</span>
                            </span>
                            @if ($item['selesai'])
                                <span class="check-go ikon-kanan" aria-hidden="true"></span>
                            @else
                                <span class="check-cta">{{ $item['aksi'] }}</span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="section" aria-labelledby="judul-nilai">
        <div class="section-head">
            <h2 id="judul-nilai">Perkembangan nilai</h2>
            <a class="tap-link" href="{{ route('saya.nilai') }}">Lihat rapor lengkap</a>
        </div>
        @if ($rekap->isEmpty())
            <div class="panel empty">
                <strong>Belum ada nilai.</strong>
                Nilai muncul di sini setelah guru mengisinya.
            </div>
        @else
            @php
                $semesters = $rekap->values();
                $angka = fn (float $nilai) => number_format($nilai, 1, ',', '.');

                /* Rentang sumbu: garis bantu di angka bulat (per 5, atau per 10 kalau rentangnya lebar), paling sempit 10 poin, tetap di 0-100 */
                $rentang = fn (int $langkah) => [
                    max(0, (int) floor(($semesters->min('rata') - 2) / $langkah) * $langkah),
                    min(100, (int) ceil(($semesters->max('rata') + 2) / $langkah) * $langkah),
                ];
                [$bawah, $atas] = $rentang(5);
                $langkah = $atas - $bawah > 20 ? 10 : 5;
                [$bawah, $atas] = $rentang($langkah);
                if ($atas - $bawah < 10) {
                    $bawah = max(0, $atas - 10);
                    $atas = $bawah + 10;
                }
                $garisBantu = range($atas, $bawah, $langkah);
                $tinggiPersen = fn (float $nilai) => round(($atas - $nilai) / ($atas - $bawah) * 100, 2);
                $titik = $semesters->map(fn ($s, $i) => [
                    ...$s,
                    'x' => round(($i + 0.5) / $semesters->count() * 100, 2),
                    'y' => $tinggiPersen($s['rata']),
                ]);

                $terakhir = $semesters->last();
                $sebelumnya = $semesters->count() > 1 ? $semesters[$semesters->count() - 2] : null;
                $selisih = $sebelumnya ? round($terakhir['rata'] - $sebelumnya['rata'], 1) : null;
                $jumlahNilai = $semesters->sum('jumlah');
            @endphp
            <div class="panel trend">
                <div class="trend-summary">
                    <div class="stat-label">Rata-rata semua semester</div>
                    <div class="trend-hero">{{ $angka($student->averageScore()) }}</div>
                    @if ($selisih !== null)
                        <p @class(['trend-delta', 'is-up' => $selisih > 0, 'is-down' => $selisih < 0])>
                            @if ($selisih > 0)
                                Naik {{ $angka($selisih) }} poin
                            @elseif ($selisih < 0)
                                Turun {{ $angka(abs($selisih)) }} poin
                            @else
                                Sama
                            @endif
                            <span>di semester {{ $terakhir['semester'] }} dibanding semester {{ $sebelumnya['semester'] }}</span>
                        </p>
                    @endif
                    <p class="sub">{{ $semesters->count() }} semester, {{ $jumlahNilai }} nilai mapel</p>
                    <span @class(['chip', 'chip-tampil' => $student->show_grades, 'chip-privat' => ! $student->show_grades])>
                        {{ $student->show_grades ? 'Tampil di kartu publik' : 'Tidak tampil di kartu publik' }}
                    </span>
                </div>

                <figure class="trend-chart">
                    <figcaption class="visually-hidden">
                        Rata-rata nilai per semester:
                        {{ $semesters->map(fn ($s) => 'semester '.$s['semester'].' '.$angka($s['rata']))->implode(', ') }}.
                    </figcaption>
                    <div class="trend-plot" aria-hidden="true">
                        @foreach ($garisBantu as $garis)
                            <div class="trend-grid" style="top: {{ $tinggiPersen($garis) }}%"><span>{{ $garis }}</span></div>
                        @endforeach
                        <svg viewBox="0 0 100 100" preserveAspectRatio="none">
                            <polyline points="{{ $titik->map(fn ($t) => $t['x'].','.$t['y'])->implode(' ') }}"/>
                        </svg>
                        @foreach ($titik as $t)
                            <span @class(['trend-dot', 'is-last' => $loop->last]) style="left: {{ $t['x'] }}%; top: {{ $t['y'] }}%"
                                  title="Semester {{ $t['semester'] }}: {{ $angka($t['rata']) }} ({{ $t['jumlah'] }} mapel)"></span>
                        @endforeach
                    </div>
                    <ol class="trend-axis" style="--kolom: {{ $semesters->count() }}" aria-hidden="true">
                        @foreach ($semesters as $s)
                            <li @class(['is-last' => $loop->last])>
                                <span>Smt {{ $s['semester'] }}</span>
                                <strong>{{ $angka($s['rata']) }}</strong>
                            </li>
                        @endforeach
                    </ol>
                </figure>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="@aset('js/kartu.js')" defer></script>
@endpush
