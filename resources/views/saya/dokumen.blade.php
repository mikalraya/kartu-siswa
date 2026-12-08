@extends('layouts.app')

@section('title', 'Dokumen')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Dokumen</h1>
            <p class="lead">Sertifikat, surat PKL, atau dokumen lain dalam bentuk PDF. Hanya dokumen yang kamu tandai publik yang bisa dibuka dari kartu.</p>
        </div>
    </div>

    <details class="add panel" @if ($errors->any()) open @endif>
        <summary>Unggah dokumen</summary>
        <form method="POST" action="{{ route('saya.dokumen.store') }}" enctype="multipart/form-data" class="details-body">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label for="baru-title">Judul</label>
                    <input id="baru-title" type="text" name="title" value="{{ old('title') }}" required maxlength="150" placeholder="contoh: Sertifikat LKS Web Technologies">
                </div>
                <div class="field">
                    <label for="baru-file">File PDF</label>
                    <input id="baru-file" type="file" name="file" accept="application/pdf" required aria-describedby="baru-file-hint">
                    <div class="hint" id="baru-file-hint">Maksimal 5 MB.</div>
                </div>
                <div class="field wide">
                    <input type="hidden" name="is_public" value="0">
                    <label class="check">
                        <input type="checkbox" name="is_public" value="1" @checked(old('is_public'))>
                        <span>Boleh dibuka dari kartu publik
                            <small>Biarkan tidak dicentang untuk dokumen yang hanya untuk kamu sendiri.</small></span>
                    </label>
                </div>
            </div>
            <button class="btn" type="submit">Unggah</button>
        </form>
    </details>

    <section class="panel" aria-labelledby="judul-dokumen">
        <div class="panel-head">
            <h2 id="judul-dokumen">Dokumen kamu</h2>
            <span class="sub">{{ $documents->count() }} file</span>
        </div>
        @if ($documents->isEmpty())
            <div class="empty">
                <strong>Belum ada dokumen.</strong>
                Unggah sertifikat atau surat keterangan PKL supaya bisa ditunjukkan dari kartu.
            </div>
        @else
            <ul class="items">
                @foreach ($documents as $document)
                    <li>
                        <div class="item-row">
                            <div class="item-main">
                                <div>
                                    <div class="item-title">{{ $document->title }}</div>
                                    <div class="sub">
                                        PDF, {{ $document->sizeLabel() }}
                                        <span @class(['chip', 'chip-publik' => $document->is_public, 'chip-privat' => ! $document->is_public])>{{ $document->is_public ? 'Publik' : 'Privat' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="actions">
                                <a class="btn btn-ghost btn-small" href="{{ route('saya.dokumen.show', $document) }}" target="_blank" rel="noopener">Buka<span class="visually-hidden"> {{ $document->title }}</span></a>
                                <form method="POST" action="{{ route('saya.dokumen.destroy', $document) }}"
                                      data-confirm="Hapus &quot;{{ $document->title }}&quot;? File-nya ikut terhapus." onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-small" type="submit">Hapus<span class="visually-hidden"> {{ $document->title }}</span></button>
                                </form>
                            </div>
                        </div>
                        <details class="edit">
                            <summary>Ubah<span class="visually-hidden"> {{ $document->title }}</span></summary>
                            <form method="POST" action="{{ route('saya.dokumen.update', $document) }}">
                                @csrf
                                @method('PUT')
                                <div class="field">
                                    <label for="doc{{ $document->id }}-title">Judul</label>
                                    <input id="doc{{ $document->id }}-title" type="text" name="title" value="{{ $document->title }}" required maxlength="150">
                                </div>
                                <div class="field">
                                    <input type="hidden" name="is_public" value="0">
                                    <label class="check"><input type="checkbox" name="is_public" value="1" @checked($document->is_public)> Boleh dibuka dari kartu publik</label>
                                </div>
                                <button class="btn btn-small" type="submit">Simpan perubahan</button>
                            </form>
                        </details>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
