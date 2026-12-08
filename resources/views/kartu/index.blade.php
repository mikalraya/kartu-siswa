@extends('layouts.app')

@section('title', 'Siswa & kartu')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Siswa & kartu</h1>
            <p class="lead">Ubah data dan akun siswa, daftarkan kartu NFC, atau nonaktifkan kartu yang hilang.</p>
        </div>
        <a class="btn" href="{{ route('siswa.create') }}">Tambah siswa</a>
    </div>

    <form method="GET" class="manual-row toolbar" role="search">
        <label for="cari" class="visually-hidden">Cari siswa</label>
        <input id="cari" type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama, NIS, atau kelas">
        <button class="btn btn-ghost" type="submit">Cari</button>
        @if ($cari !== '')
            <a class="btn btn-ghost" href="{{ route('kartu.index') }}">Hapus pencarian</a>
        @endif
    </form>

    <div class="panel table-wrap">
        @if ($students->isEmpty())
            <div class="empty">
                @if ($cari)
                    <strong>Tidak ada siswa yang cocok dengan "{{ $cari }}".</strong>
                    Coba cari dengan NIS atau sebagian nama.
                @else
                    <strong>Belum ada data siswa.</strong>
                    <a class="btn" href="{{ route('siswa.create') }}">Tambah siswa pertama</a>
                @endif
            </div>
        @else
            <table class="stack">
                <thead>
                    <tr>
                        <th scope="col">Siswa</th>
                        <th scope="col">Kelas</th>
                        <th scope="col">Kartu</th>
                        <th scope="col"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $s)
                        @php($kartu = $s->activeCard)
                        <tr>
                            <td class="cell-main">
                                <div class="cell-title">{{ $s->name }}</div>
                                <div class="sub">NIS {{ $s->nis }}</div>
                            </td>
                            <td data-label="Kelas" class="nowrap">{{ $s->kelas ?: '-' }}</td>
                            <td data-label="Kartu">
                                <div>
                                    @if ($kartu)
                                        <span class="chip chip-aktif">Aktif</span>
                                        <div class="sub">{{ $kartu->uid ?? 'UID belum terbaca' }}</div>
                                        <a class="tap-link" href="{{ route('profil.show', $kartu->token) }}" target="_blank" rel="noopener">Lihat profil publik</a>
                                    @else
                                        <span class="chip chip-kosong">Belum ada</span>
                                    @endif
                                </div>
                            </td>
                            <td class="actions-cell">
                                <div class="actions">
                                    <a class="btn btn-ghost btn-small" href="{{ route('siswa.edit', $s) }}">Data & akun</a>
                                    <a class="btn btn-ghost btn-small" href="{{ route('nilai.show', $s) }}">Nilai</a>
                                    <a class="btn btn-small" href="{{ route('kartu.create', $s) }}">{{ $kartu ? 'Ganti kartu' : 'Daftarkan kartu' }}</a>
                                    @if ($kartu)
                                        <form method="POST" action="{{ route('kartu.status', $kartu) }}"
                                              data-confirm="Tandai kartu {{ $s->name }} sebagai hilang? Kartu ini tidak bisa dipakai absen lagi."
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="hilang">
                                            <button class="btn btn-danger btn-small" type="submit">Tandai hilang</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{ $students->links('partials.pagination') }}
@endsection
