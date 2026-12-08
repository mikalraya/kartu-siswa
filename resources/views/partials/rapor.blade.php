{{--
    Rapor per semester. Variabel:
    $rekap   : hasil Student::gradeSummary()
    $hapus   : bool, tampilkan tombol hapus (guru/admin)
--}}
@php($hapus = $hapus ?? false)

<div class="stack-y">
    @forelse ($rekap as $semester)
        <section class="panel" aria-labelledby="semester-{{ $semester['semester'] }}">
            <div class="panel-head">
                <h2 id="semester-{{ $semester['semester'] }}">Semester {{ $semester['semester'] }}</h2>
                <span class="sub">Rata-rata <strong class="score">{{ number_format($semester['rata'], 1, ',', '.') }}</strong> dari {{ $semester['jumlah'] }} mapel</span>
            </div>
            <div class="table-wrap">
                <table class="stack">
                    <thead>
                        <tr>
                            <th scope="col">Mata pelajaran</th>
                            <th scope="col">Nilai</th>
                            <th scope="col">Capaian / catatan guru</th>
                            @if ($hapus)
                                <th scope="col">Diisi oleh</th>
                                <th scope="col"><span class="visually-hidden">Aksi</span></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($semester['nilai'] as $nilai)
                            <tr>
                                <td class="cell-main"><span class="cell-title">{{ $nilai->subject }}</span></td>
                                <td data-label="Nilai" class="num score">{{ $nilai->score }}</td>
                                <td data-label="Catatan" class="wrap sub">{{ $nilai->description ?: '-' }}</td>
                                @if ($hapus)
                                    <td data-label="Diisi oleh" class="sub">{{ $nilai->enteredBy?->name ?? '-' }}</td>
                                    <td class="actions-cell">
                                        <form method="POST" action="{{ route('nilai.destroy', $nilai) }}" class="actions"
                                              data-confirm="Hapus nilai {{ $nilai->subject }} semester {{ $nilai->semester }}?"
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <div class="panel empty">
            <strong>Belum ada nilai.</strong>
            Nilai muncul di sini setelah guru atau admin mengisinya.
        </div>
    @endforelse
</div>
