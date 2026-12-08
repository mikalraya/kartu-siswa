{{-- Kartu pelajar yang bisa dibalik. Variabel: $student, $card (opsional, kartu NFC yang dipakai). Butuh js/kartu.js. --}}
<div class="flip" data-flip>
    <div class="flip-tilt">
        <div class="flip-inner">
            <div class="flip-face flip-front" data-flip-front>
                @include('profil._kartu', ['student' => $student])
            </div>
            <div class="flip-face flip-back" data-flip-back aria-hidden="true">
                @include('profil._kartu-belakang', ['student' => $student, 'card' => $card ?? null])
            </div>
        </div>
    </div>
    <button type="button" class="flip-hit" data-flip-toggle>
        <span class="flip-label" data-flip-label>Balik kartu, lihat sisi belakang</span>
    </button>
</div>
<p class="flip-hint">Klik atau ketuk kartu untuk membaliknya.</p>
