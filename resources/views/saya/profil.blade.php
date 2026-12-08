@extends('layouts.app')

@section('title', 'Profil & data pribadi')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Profil & data pribadi</h1>
            <p class="lead">Semua di halaman ini kamu yang mengisi, kecuali identitas resmi dari tata usaha. Nilai diisi guru, jadi tidak ada di sini.</p>
        </div>
    </div>

    <div class="with-aside">
        <aside class="aside">
            <section class="panel" aria-labelledby="judul-identitas">
                <div class="panel-head"><h2 id="judul-identitas">Identitas resmi</h2></div>
                <div class="panel-pad">
                    <dl class="facts">
                        <div><dt>Nama</dt><dd>{{ $student->name }}</dd></div>
                        <div><dt>NIS</dt><dd>{{ $student->nis }}</dd></div>
                        <div><dt>Kelas</dt><dd>{{ $student->kelas ?: '-' }}</dd></div>
                        <div><dt>Jurusan</dt><dd>{{ $student->jurusan ?: '-' }}</dd></div>
                        <div><dt>Angkatan</dt><dd>{{ $student->angkatan ?: '-' }}</dd></div>
                    </dl>
                    <p class="hint">Diatur tata usaha. Ada yang salah? Minta tata usaha memperbaikinya.</p>
                </div>
            </section>
        </aside>

        <form method="POST" action="{{ route('saya.profil.update') }}" enctype="multipart/form-data" class="panel aside-main">
            @csrf
            @method('PUT')

            <div class="form-section">
                <div class="form-section-head">
                    <h2>Tampil di kartu publik</h2>
                    <span class="chip chip-tampil">Publik</span>
                </div>
                <p class="form-section-note">Dilihat siapa pun yang menempelkan kartumu ke HP, kalau profilmu tidak disembunyikan.</p>

                <div class="field">
                    <label for="photo">Foto</label>
                    <div class="photo-field">
                        @if ($student->photoUrl())
                            <img class="photo-preview" src="{{ $student->photoUrl() }}" alt="Foto kamu saat ini" width="72" height="96">
                        @else
                            <span class="photo-preview" aria-hidden="true">{{ $student->initials() }}</span>
                        @endif
                        <div>
                            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                                   aria-describedby="photo-hint @error('photo') photo-error @enderror" @error('photo') aria-invalid="true" @enderror>
                            <div class="hint" id="photo-hint">JPG, PNG, atau WebP, maksimal 2 MB. Pakai foto wajah yang jelas, seperti pas foto.</div>
                            @error('photo') <div class="error" id="photo-error">{{ $message }}</div> @enderror
                            @if ($student->photo_path)
                                <label class="check"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto sekarang</label>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field wide">
                        <label for="headline">Headline</label>
                        <input id="headline" type="text" name="headline" value="{{ old('headline', $student->headline) }}" maxlength="120" placeholder="contoh: Web developer junior, fokus di Laravel" aria-describedby="headline-hint">
                        <div class="hint" id="headline-hint">Satu kalimat, maksimal 120 karakter.</div>
                    </div>
                    <div class="field wide">
                        <label for="bio">Tentang saya</label>
                        <textarea id="bio" name="bio" maxlength="1000">{{ old('bio', $student->bio) }}</textarea>
                    </div>
                    <div class="field">
                        <label for="email">Email kontak</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" maxlength="150" autocomplete="email"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email') <div class="error" id="email-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-head">
                    <h2>Data pribadi</h2>
                    <span class="chip chip-privat">Privat</span>
                </div>
                <p class="form-section-note">Hanya kamu, guru, dan tata usaha yang bisa melihat. Tidak pernah tampil di kartu publik.</p>
                <div class="form-grid">
                    <div class="field">
                        <label for="birth_date">Tanggal lahir</label>
                        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->toDateString()) }}" max="{{ today()->subDay()->toDateString() }}" autocomplete="bday"
                               @error('birth_date') aria-invalid="true" aria-describedby="birth_date-error" @enderror>
                        @error('birth_date') <div class="error" id="birth_date-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="phone">Nomor HP</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone', $student->phone) }}" maxlength="30" inputmode="tel" autocomplete="tel">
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
                        <textarea id="address" name="address" maxlength="500" autocomplete="street-address">{{ old('address', $student->address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="form-section-head">
                    <h2>Pengaturan kartu publik</h2>
                </div>
                <div class="field">
                    <input type="hidden" name="is_public" value="0">
                    <label class="check">
                        <input type="checkbox" name="is_public" value="1" @checked(old('is_public', $student->is_public))>
                        <span>Tampilkan profilku saat kartu ditempel ke HP
                            <small>Kalau tidak dicentang, orang hanya melihat pesan "profil disembunyikan".</small></span>
                    </label>
                    <input type="hidden" name="show_grades" value="0">
                    <label class="check">
                        <input type="checkbox" name="show_grades" value="1" @checked(old('show_grades', $student->show_grades))>
                        <span>Tampilkan rekap nilaiku di kartu publik
                            <small>Kalau tidak dicentang, nilai hanya bisa kamu, guru, dan admin lihat.</small></span>
                    </label>
                </div>
            </div>

            <div class="save-bar">
                <button class="btn" type="submit">Simpan profil</button>
            </div>
        </form>
    </div>
@endsection
