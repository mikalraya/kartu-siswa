{{-- Kartu pelajar digital. Variabel: $student (boleh null untuk kartu nonaktif), $off (bool) --}}
@php($off = $off ?? false)
<div @class(['id-card', 'is-off' => $off]) role="img"
     aria-label="{{ $student ? 'Kartu pelajar '.$student->name : 'Kartu pelajar tidak aktif' }}">
    <div class="id-top">
        <div class="id-school">
            {{ config('absensi.nama_sekolah') }}
            <small>Kartu pelajar</small>
        </div>
        <svg class="id-nfc" viewBox="0 0 26 26" aria-hidden="true">
            <path d="M8 9a6 6 0 0 1 0 8"/>
            <path d="M12.5 6a10.5 10.5 0 0 1 0 14"/>
            <path d="M17 3a15 15 0 0 1 0 20"/>
        </svg>
    </div>

    <div class="id-main">
        @if ($student && $student->photoUrl())
            <img class="id-photo" src="{{ $student->photoUrl() }}" alt="">
        @else
            <div class="id-photo" aria-hidden="true">{{ $student?->initials() ?? '?' }}</div>
        @endif
        <div>
            <p class="id-name">{{ $student?->name ?? 'Kartu tidak aktif' }}</p>
            @if ($student)
                <p class="id-dept">{{ $student->jurusan }}<br>{{ $student->kelas }}</p>
            @endif
        </div>
    </div>

    <div class="id-bottom">
        @if ($student)
            <div class="id-fields">
                <div><span>NIS</span><strong>{{ $student->nis }}</strong></div>
                @if ($student->angkatan)
                    <div><span>Angkatan</span><strong>{{ $student->angkatan }}</strong></div>
                @endif
            </div>
        @else
            <div></div>
        @endif
        <div class="holo" aria-hidden="true"></div>
    </div>
</div>
