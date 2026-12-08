@extends('layouts.app')

@section('title', 'CV & pengalaman')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>CV & pengalaman</h1>
            <p class="lead">Catat pendidikan, pengalaman PKL, organisasi, prestasi, dan keahlianmu sejak awal sekolah. Semuanya tampil di kartu publik.</p>
        </div>
    </div>

    <details class="add panel" @if ($errors->any()) open @endif>
        <summary>Tambah isian CV</summary>
        <form method="POST" action="{{ route('saya.cv.store') }}" class="details-body">
            @csrf
            @include('saya._cv-fields', ['entry' => null, 'prefix' => 'baru'])
            <button class="btn" type="submit">Tambah ke CV</button>
        </form>
    </details>

    <div class="stack-y">
        @foreach (\App\Models\CvEntry::TYPES as $type => $label)
            <section class="panel" aria-labelledby="judul-{{ $type }}">
                <div class="panel-head">
                    <h2 id="judul-{{ $type }}">{{ $label }}</h2>
                    <span class="sub">{{ $cv->has($type) ? $cv[$type]->count().' isian' : 'kosong' }}</span>
                </div>
                @if (! $cv->has($type))
                    <div class="empty">Belum ada isian {{ strtolower($label) }}. Tambahkan lewat tombol "Tambah isian CV" di atas.</div>
                @else
                    <ul class="items">
                        @foreach ($cv[$type] as $entry)
                            <li>
                                <div class="item-row">
                                    <div class="item-main">
                                        <div>
                                            <div class="item-title">{{ $entry->title }}</div>
                                            @if ($entry->subtitle || $entry->period)
                                                <div class="sub">{{ collect([$entry->subtitle, $entry->period])->filter()->implode(' · ') }}</div>
                                            @endif
                                            @if ($entry->description)
                                                <p class="item-desc">{{ $entry->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('saya.cv.destroy', $entry) }}"
                                          data-confirm="Hapus &quot;{{ $entry->title }}&quot;?" onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-small" type="submit">Hapus<span class="visually-hidden"> {{ $entry->title }}</span></button>
                                    </form>
                                </div>
                                <details class="edit">
                                    <summary>Ubah<span class="visually-hidden"> {{ $entry->title }}</span></summary>
                                    <form method="POST" action="{{ route('saya.cv.update', $entry) }}">
                                        @csrf
                                        @method('PUT')
                                        @include('saya._cv-fields', ['entry' => $entry, 'prefix' => 'cv'.$entry->id])
                                        <button class="btn btn-small" type="submit">Simpan perubahan</button>
                                    </form>
                                </details>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>
@endsection
