{{-- Sisi belakang kartu pelajar. Variabel: $student, $card (opsional). Berisi link yang tertulis di chip NFC dan alamat pengembalian kartu. --}}
@php($kartuAktif = ($card ?? null) ?: $student->activeCard)
<div class="id-card id-back">
    <div class="id-school">
        {{ config('absensi.nama_sekolah') }}
        <small>Kartu pelajar digital</small>
    </div>

    <div class="id-back-main">
        <svg class="id-nfc id-nfc-big" viewBox="0 0 26 26" aria-hidden="true">
            <path d="M8 9a6 6 0 0 1 0 8"/>
            <path d="M12.5 6a10.5 10.5 0 0 1 0 14"/>
            <path d="M17 3a15 15 0 0 1 0 20"/>
        </svg>
        <div>
            @if ($kartuAktif)
                <p class="id-back-title">Tempelkan ke HP untuk membuka profil</p>
                <p class="id-url">{{ \Illuminate\Support\Str::after($kartuAktif->profileUrl(), '://') }}</p>
            @else
                <p class="id-back-title">Chip NFC belum didaftarkan</p>
                <p class="id-back-text">Setelah tata usaha mendaftarkannya, kartu ini bisa ditempel ke HP untuk membuka profilmu.</p>
            @endif
        </div>
    </div>

    <p class="id-return">Menemukan kartu ini? Serahkan ke tata usaha {{ config('absensi.nama_sekolah') }}.</p>
</div>
