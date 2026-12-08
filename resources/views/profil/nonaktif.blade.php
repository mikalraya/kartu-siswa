@extends('profil.layout')

@section('title', 'Kartu tidak aktif')

@section('content')
    @include('profil._kartu', ['student' => null, 'off' => true])

    <div class="off-msg">
        @if ($card->status === \App\Models\Card::HILANG)
            <h1>Kartu ini dilaporkan hilang</h1>
            <p>Kalau kamu menemukan kartu ini, mohon serahkan ke bagian tata usaha {{ config('absensi.nama_sekolah') }}. Terima kasih.</p>
        @elseif ($card->status === \App\Models\Card::AKTIF)
            <h1>Profil ini disembunyikan</h1>
            <p>Pemilik kartu memilih untuk tidak menampilkan profilnya.</p>
        @else
            <h1>Kartu ini sudah tidak dipakai</h1>
            <p>Kartu sudah diganti dengan yang baru. Profil hanya bisa dibuka dari kartu yang aktif.</p>
        @endif
    </div>
@endsection
