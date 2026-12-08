@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Portofolio</h1>
            <p class="lead">Proyek, karya desain, video, atau hasil praktik yang pernah kamu buat. Tampil di kartu publik.</p>
        </div>
    </div>

    <details class="add panel" @if ($errors->any()) open @endif>
        <summary>Tambah portofolio</summary>
        <form method="POST" action="{{ route('saya.portofolio.store') }}" enctype="multipart/form-data" class="details-body">
            @csrf
            @include('saya._portofolio-fields', ['portfolio' => null, 'prefix' => 'baru'])
            <button class="btn" type="submit">Tambah ke portofolio</button>
        </form>
    </details>

    <section class="panel" aria-labelledby="judul-karya">
        <div class="panel-head">
            <h2 id="judul-karya">Karya kamu</h2>
            <span class="sub">{{ $portfolios->count() }} karya</span>
        </div>
        @if ($portfolios->isEmpty())
            <div class="empty">
                <strong>Belum ada portofolio.</strong>
                Mulai dari tugas praktik atau proyek PKL yang paling kamu banggakan.
            </div>
        @else
            <ul class="items">
                @foreach ($portfolios as $portfolio)
                    <li>
                        <div class="item-row">
                            <div class="item-main">
                                @if ($portfolio->imageUrl())
                                    <img class="thumb" src="{{ $portfolio->imageUrl() }}" alt="" width="64" height="64" loading="lazy">
                                @else
                                    <span class="thumb" aria-hidden="true">{{ \Illuminate\Support\Str::of($portfolio->title)->explode(' ')->filter()->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('') }}</span>
                                @endif
                                <div>
                                    <div class="item-title">{{ $portfolio->title }}</div>
                                    @if ($portfolio->category || $portfolio->year)
                                        <div class="sub">{{ collect([$portfolio->category, $portfolio->year])->filter()->implode(' · ') }}</div>
                                    @endif
                                    @if ($portfolio->description)
                                        <p class="item-desc">{{ $portfolio->description }}</p>
                                    @endif
                                    @if ($portfolio->url)
                                        <a class="item-link" href="{{ $portfolio->url }}" target="_blank" rel="noopener nofollow">{{ $portfolio->url }}</a>
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('saya.portofolio.destroy', $portfolio) }}"
                                  data-confirm="Hapus &quot;{{ $portfolio->title }}&quot;?" onsubmit="return confirm(this.dataset.confirm)">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small" type="submit">Hapus<span class="visually-hidden"> {{ $portfolio->title }}</span></button>
                            </form>
                        </div>
                        <details class="edit">
                            <summary>Ubah<span class="visually-hidden"> {{ $portfolio->title }}</span></summary>
                            <form method="POST" action="{{ route('saya.portofolio.update', $portfolio) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                @include('saya._portofolio-fields', ['portfolio' => $portfolio, 'prefix' => 'pf'.$portfolio->id])
                                <button class="btn btn-small" type="submit">Simpan perubahan</button>
                            </form>
                        </details>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
