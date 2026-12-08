@extends('profil.layout')

@section('title', $student->name)

@section('page-class', 'profile')

@section('meta')
    <meta property="og:title" content="{{ $student->name }}">
    <meta property="og:description" content="{{ $student->headline ?: $student->jurusan.', '.config('absensi.nama_sekolah') }}">
    <meta name="description" content="{{ $student->headline }}">
@endsection

@section('content')
    <div class="profile-aside">
        @include('profil._kartu-flip', ['student' => $student, 'card' => $card])

        <p class="card-status">
            <span class="dot" aria-hidden="true"></span>
            Kartu aktif, diterbitkan {{ config('absensi.nama_sekolah') }}
        </p>

        <section class="intro">
            @if ($student->headline)
                <h1 class="headline">{{ $student->headline }}</h1>
            @else
                <h1 class="headline">{{ $student->name }}</h1>
            @endif

            @if ($student->bio)
                <p class="bio">{{ $student->bio }}</p>
            @endif

            <div class="actions">
                <a class="btn" href="{{ route('profil.vcard', $card->token) }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>
                    Simpan kontak
                </a>
                @if ($student->email)
                    <a class="btn btn-ghost" href="mailto:{{ $student->email }}">Kirim email</a>
                @endif
            </div>
        </section>
    </div>

    <div class="profile-body">
        @if ($cv->isEmpty() && $rekap->isEmpty() && $student->portfolios->isEmpty() && $student->documents->isEmpty())
            <p class="empty-profile">Pemilik kartu belum mengisi CV, portofolio, atau dokumen.</p>
        @endif

        @if ($cv->has('keahlian'))
            <section class="section">
                <h2>Keahlian</h2>
                <ul class="skills">
                    @foreach ($cv['keahlian'] as $skill)
                        <li>{{ $skill->title }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @foreach (['pengalaman' => 'Pengalaman & PKL', 'pendidikan' => 'Pendidikan'] as $tipe => $judul)
            @if ($cv->has($tipe))
                <section class="section">
                    <h2>{{ $judul }}</h2>
                    <ol class="timeline">
                        @foreach ($cv[$tipe] as $item)
                            <li>
                                @if ($item->period)<div class="t-period">{{ $item->period }}</div>@endif
                                <div class="t-title">{{ $item->title }}</div>
                                @if ($item->subtitle)<div class="t-sub">{{ $item->subtitle }}</div>@endif
                                @if ($item->description)<p class="t-desc">{{ $item->description }}</p>@endif
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif
        @endforeach

        @if ($rekap->isNotEmpty())
            <section class="section">
                <h2>Rekap nilai <span class="count">rata-rata {{ number_format($student->averageScore(), 1, ',', '.') }}</span></h2>
                <ul class="rows grades">
                    @foreach ($rekap as $semester)
                        <li>
                            <details>
                                <summary>
                                    <span class="t-title">Semester {{ $semester['semester'] }} <span class="t-sub">· {{ $semester['jumlah'] }} mapel</span></span>
                                    <span class="score">{{ number_format($semester['rata'], 1, ',', '.') }}</span>
                                </summary>
                                <ul class="grade-list">
                                    @foreach ($semester['nilai'] as $nilai)
                                        <li><span>{{ $nilai->subject }}</span><span class="score">{{ $nilai->score }}</span></li>
                                    @endforeach
                                </ul>
                            </details>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @foreach (['prestasi' => 'Prestasi', 'organisasi' => 'Organisasi'] as $tipe => $judul)
            @if ($cv->has($tipe))
                <section class="section">
                    <h2>{{ $judul }}</h2>
                    <ul class="rows">
                        @foreach ($cv[$tipe] as $item)
                            <li>
                                <div>
                                    <div class="t-title">{{ $item->title }}</div>
                                    @if ($item->subtitle)<div class="t-sub">{{ $item->subtitle }}</div>@endif
                                </div>
                                @if ($item->period)<div class="t-period">{{ $item->period }}</div>@endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach

        @if ($student->portfolios->isNotEmpty())
            <section class="section">
                <h2>Portofolio <span class="count">{{ $student->portfolios->count() }}</span></h2>
                <ul class="works">
                    @foreach ($student->portfolios as $p)
                        <li class="work">
                            @if ($p->imageUrl())
                                <img class="work-thumb" src="{{ $p->imageUrl() }}" alt="" loading="lazy">
                            @else
                                <div class="work-thumb" aria-hidden="true">{{ \Illuminate\Support\Str::of($p->title)->explode(' ')->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</div>
                            @endif
                            <div>
                                <div class="work-meta">{{ collect([$p->category, $p->year])->filter()->implode(', ') }}</div>
                                <p class="work-title">{{ $p->title }}</p>
                                @if ($p->description)<p class="work-desc">{{ $p->description }}</p>@endif
                                @if ($p->url)
                                    <a class="work-link" href="{{ $p->url }}" target="_blank" rel="noopener nofollow">Buka proyek</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($student->documents->isNotEmpty())
            <section class="section">
                <h2>Dokumen <span class="count">{{ $student->documents->count() }}</span></h2>
                <ul class="docs">
                    @foreach ($student->documents as $doc)
                        <li class="doc">
                            <svg class="doc-icon" viewBox="0 0 32 40" aria-hidden="true">
                                <path d="M3 1h18l8 8v28a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2z" fill="#fff" stroke="#d3dae3" stroke-width="2"/>
                                <path d="M21 1v8h8" fill="none" stroke="#d3dae3" stroke-width="2"/>
                                <rect x="5" y="22" width="22" height="10" rx="2" fill="#b8352a"/>
                                <text x="16" y="30" text-anchor="middle" font-size="7.5" font-weight="700" fill="#fff" font-family="system-ui, sans-serif">PDF</text>
                            </svg>
                            <div>
                                <div class="doc-title">{{ $doc->title }}</div>
                                <div class="doc-size">{{ $doc->sizeLabel() }}</div>
                            </div>
                            <a class="btn btn-ghost btn-small" href="{{ route('profil.dokumen', [$card->token, $doc]) }}" target="_blank" rel="noopener">Buka</a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <footer class="footer">
            Profil ini terbuka saat kartu pelajar {{ config('absensi.nama_sekolah') }} ditempelkan ke HP.
            Alamat, nomor telepon, dan data absensi tidak ditampilkan di sini. Nilai hanya tampil kalau pemilik kartu mengizinkan.
        </footer>
    </div>
@endsection

@push('scripts')
    <script src="@aset('js/kartu.js')" defer></script>
@endpush
