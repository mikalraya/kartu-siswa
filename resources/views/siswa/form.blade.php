@extends('layouts.app')

@section('title', $student->exists ? 'Data '.$student->name : 'Tambah siswa')

@section('content')
    <a class="back" href="{{ route('kartu.index') }}">Siswa & kartu</a>
    <div class="page-head">
        <div class="page-head-text">
            <h1>{{ $student->exists ? 'Data '.$student->name : 'Tambah siswa' }}</h1>
            <p class="lead">
                @if ($student->exists)
                    Identitas resmi siswa diatur di sini. Headline, bio, CV, portofolio, dan dokumen diisi siswa sendiri setelah login.
                @else
                    Akun login siswa otomatis dibuat. Password awal muncul sekali setelah disimpan.
                @endif
            </p>
        </div>
    </div>

    <div class="with-aside">

        <form method="POST" action="{{ $student->exists ? route('siswa.update', $student) : route('siswa.store') }}" class="panel aside-main">
            @csrf
            @if ($student->exists)
                @method('PUT')
            @endif

            <div class="form-section">
                <div class="form-section-head">
                    <h2>Identitas resmi</h2>
                    <span class="chip chip-tampil">Tampil di kartu</span>
                </div>
                <p class="form-section-note">Hanya admin yang bisa mengubah bagian ini. NIS dipakai siswa untuk login.</p>
                <div class="form-grid">
                    <div class="field">
                        <label for="nis">NIS</label>
                        <input id="nis" type="text" name="nis" value="{{ old('nis', $student->nis) }}" required maxlength="30" inputmode="numeric"
                               @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror>
                        @error('nis') <div class="error" id="nis-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required maxlength="150" autocomplete="off">
                    </div>
                    <div class="field">
                        <label for="kelas">Kelas</label>
                        <input id="kelas" type="text" name="kelas" value="{{ old('kelas', $student->kelas) }}" maxlength="50" placeholder="contoh: X RPL 1">
                    </div>
                    <div class="field">
                        <label for="jurusan">Jurusan</label>
                        <input id="jurusan" type="text" name="jurusan" value="{{ old('jurusan', $student->jurusan) }}" maxlength="100">
                    </div>
                    <div class="field">
                        <label for="angkatan">Angkatan</label>
                        <input id="angkatan" type="text" name="angkatan" value="{{ old('angkatan', $student->angkatan) }}" maxlength="10" inputmode="numeric" placeholder="{{ now()->year }}">
                    </div>
                    <div class="field">
                        <label for="email">Email kontak</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" maxlength="150" autocomplete="off">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-head">
                    <h2>Data pribadi</h2>
                    <span class="chip chip-privat">Privat</span>
                </div>
                <p class="form-section-note">Tidak pernah tampil di kartu publik. Siswa juga bisa memperbarui bagian ini sendiri.</p>
                <div class="form-grid">
                    <div class="field">
                        <label for="birth_date">Tanggal lahir</label>
                        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->toDateString()) }}" max="{{ today()->toDateString() }}">
                    </div>
                    <div class="field">
                        <label for="phone">Nomor HP siswa</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $student->phone) }}" maxlength="30" inputmode="tel">
                    </div>
                    <div class="field">
                        <label for="parent_name">Nama orang tua/wali</label>
                        <input id="parent_name" type="text" name="parent_name" value="{{ old('parent_name', $student->parent_name) }}" maxlength="150">
                    </div>
                    <div class="field">
                        <label for="parent_phone">Nomor HP orang tua/wali</label>
                        <input id="parent_phone" type="tel" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" maxlength="30" inputmode="tel">
                    </div>
                    <div class="field wide">
                        <label for="address">Alamat</label>
                        <textarea id="address" name="address" maxlength="500">{{ old('address', $student->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="save-bar">
                <button class="btn" type="submit">{{ $student->exists ? 'Simpan perubahan' : 'Simpan & buat akun' }}</button>
                <a class="btn btn-ghost" href="{{ route('kartu.index') }}">Batal</a>
            </div>
        </form>

        <aside class="aside">
            <section class="panel" aria-labelledby="judul-akun">
                <div class="panel-head"><h2 id="judul-akun">Akun login siswa</h2></div>
                <div class="panel-pad">
                    @if (! $student->exists)
                        <p class="sub">Siswa masuk dengan NIS dan password awal yang dibuat sistem. Siswa bisa menggantinya sendiri dari menu Ganti password.</p>
                    @else
                        @if ($student->user)
                            <p>Siswa masuk dengan NIS <strong>{{ $student->nis }}</strong>. Kalau siswa lupa password, buat password baru di sini.</p>
                        @else
                            <p>Siswa ini belum punya akun login.</p>
                        @endif
                        <form method="POST" action="{{ route('siswa.password', $student) }}"
                              data-confirm="{{ $student->user ? 'Ganti password '.$student->name.'? Password lama tidak bisa dipakai lagi.' : 'Buat akun login untuk '.$student->name.'?' }}"
                              onsubmit="return confirm(this.dataset.confirm)">
                            @csrf
                            <button class="btn btn-ghost btn-block" type="submit">{{ $student->user ? 'Buat password baru' : 'Buat akun login' }}</button>
                        </form>
                    @endif
                </div>
            </section>
        </aside>
    </div>
@endsection
