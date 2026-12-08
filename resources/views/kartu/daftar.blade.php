@extends('layouts.app')

@section('title', 'Daftarkan kartu')

@section('content')
    <a class="back" href="{{ route('kartu.index') }}">Siswa & kartu</a>
    <div class="page-head">
        <div class="page-head-text">
            <h1>Daftarkan kartu untuk {{ $student->name }}</h1>
            <p class="lead">
                {{ collect([$student->kelas, 'NIS '.$student->nis])->filter()->implode(' · ') }}.
                @if ($student->activeCard)
                    Kartu lama otomatis dinonaktifkan setelah kartu baru tersimpan.
                @endif
            </p>
        </div>
    </div>

    <div id="no-nfc" class="notice" hidden>
        Browser ini belum bisa menulis NFC. Buka halaman ini dengan <strong>Chrome di HP Android</strong> lewat <strong>https://</strong>,
        atau isi UID secara manual (misalnya UID yang terbaca oleh alat di gerbang).
    </div>

    <div class="scan-layout">
        <section id="tap-zone" class="tap-zone" aria-label="Penulis kartu">
            <div>
                <svg class="waves" viewBox="0 0 72 72" aria-hidden="true">
                    <path d="M22 26a14 14 0 0 1 0 20"/>
                    <path d="M32 18a26 26 0 0 1 0 36"/>
                    <path d="M42 10a38 38 0 0 1 0 52"/>
                </svg>
                <p class="tap-title" id="tap-title">Siapkan kartu kosong</p>
                <p id="tap-desc">Tekan tombol di bawah, lalu tempelkan kartu dan tahan sampai muncul tanda selesai.</p>
                <button type="button" class="btn" id="btn-mulai">Mulai daftarkan</button>
            </div>
        </section>

        <section class="panel panel-pad" aria-label="Langkah pendaftaran">
            <ol class="steps" id="steps">
                <li data-step="baca">Membaca nomor seri kartu</li>
                <li data-step="tulis">Menulis link profil ke kartu</li>
                <li data-step="simpan">Menyimpan ke sistem</li>
            </ol>

            <div class="url-block">
                <h2 class="label-like">Link yang ditulis ke kartu</h2>
                <div class="url-box">{{ $url }}</div>
                <p class="hint">Pastikan domain ini sudah benar (atur di <code>KARTU_BASE_URL</code>). Link di kartu tidak ikut berubah kalau domain diganti.</p>
            </div>

            <label class="check">
                <input type="checkbox" id="tulis-link" checked>
                Tulis link profil ke kartu
            </label>

            <div id="pesan" class="result-msg" role="status" aria-live="polite"></div>
            <button type="button" class="btn btn-ghost btn-small" id="btn-uid-saja" hidden>Simpan tanpa menulis link</button>

            <details class="edit">
                <summary>Isi UID manual</summary>
                <form id="form-manual">
                    <label for="uid-manual">UID kartu</label>
                    <div class="manual-row">
                        <input type="text" id="uid-manual" placeholder="contoh 04A1B2C3D4E5F6" autocomplete="off">
                        <button class="btn btn-ghost" type="submit">Simpan</button>
                    </div>
                </form>
            </details>
        </section>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const ENDPOINT = @json(route('kartu.store'));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const STUDENT_ID = @json($student->id);
    const TOKEN = @json($token);
    const URL_PROFIL = @json($url);

    const zone = document.getElementById('tap-zone');
    const title = document.getElementById('tap-title');
    const desc = document.getElementById('tap-desc');
    const btn = document.getElementById('btn-mulai');
    const pesan = document.getElementById('pesan');
    const btnUidSaja = document.getElementById('btn-uid-saja');

    let uidTerbaca = null;
    let selesai = false;
    const stop = new AbortController();

    if (!('NDEFReader' in window)) {
        document.getElementById('no-nfc').hidden = false;
        btn.disabled = true;
    }

    btn.addEventListener('click', async () => {
        const reader = new NDEFReader();
        try {
            await reader.scan({ signal: stop.signal });
        } catch (e) {
            return gagal(e.name === 'NotAllowedError' ? 'Izin NFC ditolak. Izinkan NFC untuk situs ini lalu muat ulang.' : 'Pastikan NFC menyala. (' + e.message + ')');
        }

        btn.hidden = true;
        zone.classList.add('listening');
        title.textContent = 'Tempelkan kartu';
        desc.textContent = 'Tahan kartu di belakang HP sampai selesai.';
        langkah('baca');

        reader.addEventListener('reading', async ({ serialNumber }) => {
            if (selesai || uidTerbaca) return;
            uidTerbaca = serialNumber || null;

            if (!document.getElementById('tulis-link').checked) {
                return simpan(uidTerbaca);
            }

            langkah('tulis');
            title.textContent = 'Menulis link…';
            try {
                await reader.write({ records: [{ recordType: 'url', data: URL_PROFIL }] }, { signal: stop.signal });
                simpan(uidTerbaca);
            } catch (e) {
                // Kartu terlepas terlalu cepat atau kartu terkunci (read-only)
                title.textContent = 'Link belum tertulis';
                desc.textContent = 'Tempelkan ulang kartu dan tahan lebih lama. Kalau kartunya terkunci, simpan tanpa menulis link.';
                btnUidSaja.hidden = false;
                try {
                    await reader.write({ records: [{ recordType: 'url', data: URL_PROFIL }] }, { signal: stop.signal });
                    simpan(uidTerbaca);
                } catch (e2) {
                    if (!selesai) gagal('Gagal menulis kartu: ' + e2.message);
                }
            }
        }, { signal: stop.signal });
    });

    btnUidSaja.addEventListener('click', () => uidTerbaca && simpan(uidTerbaca));

    document.getElementById('form-manual').addEventListener('submit', (e) => {
        e.preventDefault();
        const uid = document.getElementById('uid-manual').value.trim();
        if (uid) simpan(uid);
    });

    async function simpan(uid) {
        if (selesai) return;
        langkah('simpan');
        try {
            const res = await fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ student_id: STUDENT_ID, token: TOKEN, uid }),
            });
            const data = await res.json().catch(() => ({}));

            if (!res.ok || !data.ok) {
                return gagal(data.pesan || data.message || 'Kartu gagal disimpan (kode ' + res.status + ').');
            }

            selesai = true;
            stop.abort();
            langkah('done');
            zone.classList.remove('listening');
            title.textContent = 'Kartu siap dipakai';
            desc.textContent = 'Coba tempelkan kartu ke HP lain: profil siswa akan terbuka.';
            btnUidSaja.hidden = true;
            pesan.style.color = 'var(--ok)';
            pesan.textContent = data.pesan;
            if (navigator.vibrate) navigator.vibrate(150);
        } catch {
            gagal('Tidak tersambung ke server.');
        }
    }

    function gagal(teks) {
        zone.classList.remove('listening');
        pesan.style.color = 'var(--err)';
        pesan.textContent = teks;
    }

    function langkah(aktif) {
        const urutan = ['baca', 'tulis', 'simpan'];
        const idx = aktif === 'done' ? urutan.length : urutan.indexOf(aktif);
        document.querySelectorAll('#steps li').forEach((li) => {
            const i = urutan.indexOf(li.dataset.step);
            li.className = i < idx ? 'done' : (i === idx ? 'now' : '');
        });
    }
})();
</script>
@endpush
