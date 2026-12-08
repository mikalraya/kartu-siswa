@extends('layouts.app')

@section('title', 'Scan absen')

@section('content')
    <div class="page-head">
        <div class="page-head-text">
            <h1>Scan absen</h1>
            <p class="lead">Tap pertama dicatat sebagai datang. Tap setelah jam {{ config('absensi.jam_pulang') }} dicatat sebagai pulang.</p>
        </div>
    </div>

    <div id="no-nfc" class="notice" hidden>
        Browser ini belum bisa membaca NFC. Buka halaman ini dengan <strong>Chrome di HP Android</strong> lewat alamat <strong>https://</strong>.
        Sementara itu, kamu bisa mencoba dengan mengetik UID kartu.
    </div>

    <div class="scan-layout">
        <section id="tap-zone" class="tap-zone" aria-live="polite" aria-label="Pemindai kartu">
            <div>
                <svg class="waves" viewBox="0 0 72 72" aria-hidden="true">
                    <path d="M22 26a14 14 0 0 1 0 20"/>
                    <path d="M32 18a26 26 0 0 1 0 36"/>
                    <path d="M42 10a38 38 0 0 1 0 52"/>
                </svg>
                <p class="tap-title" id="tap-title">Siap memindai</p>
                <p id="tap-desc">Tekan tombol di bawah, lalu tempelkan kartu siswa ke bagian belakang HP.</p>
                <button type="button" class="btn" id="btn-mulai">Mulai scan</button>
            </div>
        </section>

        <section aria-label="Hasil tap">
            <div id="result" class="result" aria-live="polite">
                <div class="sub">Hasil tap muncul di sini: nama siswa, jam datang, dan jam pulang.</div>
            </div>

            <form id="form-manual" class="manual">
                <label for="uid-manual">Absen tanpa NFC</label>
                <div class="manual-row">
                    <input type="text" id="uid-manual" placeholder="contoh 04A1B2C3D4E5F6" autocomplete="off" aria-describedby="uid-hint">
                    <button type="submit" class="btn btn-ghost">Absenkan</button>
                </div>
                <div class="hint" id="uid-hint">Ketik UID atau token kartu, misalnya kalau HP tidak punya NFC.</div>
            </form>

            <div class="section">
                <div class="section-head"><h2>Tap terakhir</h2><span class="sub">sesi ini saja</span></div>
                <div class="panel">
                    <ul class="log" id="log">
                        <li class="hint">Belum ada tap di sesi ini.</li>
                    </ul>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
(() => {
    const ENDPOINT = @json(route('scan.store'));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    const zone = document.getElementById('tap-zone');
    const title = document.getElementById('tap-title');
    const desc = document.getElementById('tap-desc');
    const btn = document.getElementById('btn-mulai');
    const result = document.getElementById('result');
    const log = document.getElementById('log');

    let terakhir = { kunci: null, waktu: 0 };

    if (!('NDEFReader' in window)) {
        document.getElementById('no-nfc').hidden = false;
        btn.disabled = true;
        title.textContent = 'NFC tidak tersedia';
        desc.textContent = 'Pakai kolom "Absen tanpa NFC" untuk mencoba.';
    }

    btn.addEventListener('click', async () => {
        try {
            const reader = new NDEFReader();
            await reader.scan();

            zone.classList.add('listening');
            title.textContent = 'Menunggu kartu…';
            desc.textContent = 'Tempelkan kartu ke belakang HP. Biarkan halaman ini tetap terbuka.';
            btn.hidden = true;

            reader.addEventListener('readingerror', () => {
                tampilkan({ ok: false, jenis: 'error', pesan: 'Kartu tidak terbaca. Tempelkan ulang dan tahan sebentar.' });
            });

            reader.addEventListener('reading', ({ serialNumber, message }) => {
                let url = null;
                for (const record of message.records) {
                    if (record.recordType === 'url' || record.recordType === 'absolute-url') {
                        url = new TextDecoder().decode(record.data);
                    }
                }
                kirim({ uid: serialNumber || null, url });
            });
        } catch (e) {
            title.textContent = 'Tidak bisa memulai scan';
            desc.textContent = e.name === 'NotAllowedError'
                ? 'Izin NFC ditolak. Izinkan NFC untuk situs ini di pengaturan Chrome, lalu muat ulang halaman.'
                : 'Pastikan NFC di HP menyala. (' + e.message + ')';
        }
    });

    document.getElementById('form-manual').addEventListener('submit', (e) => {
        e.preventDefault();
        const nilai = document.getElementById('uid-manual').value.trim();
        if (nilai) kirim({ uid: nilai, token: nilai }, true);
    });

    async function kirim(payload, manual = false) {
        // Abaikan kartu yang sama dalam 3 detik (HP bisa membaca 2x dalam satu tempelan)
        const kunci = payload.uid || payload.url || payload.token;
        const now = Date.now();
        if (!manual && kunci === terakhir.kunci && now - terakhir.waktu < 3000) return;
        terakhir = { kunci, waktu: now };

        try {
            const res = await fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify(payload),
            });

            if (res.status === 419) {
                return tampilkan({ ok: false, jenis: 'error', pesan: 'Sesi habis. Muat ulang halaman ini.' });
            }

            const data = await res.json().catch(() => ({ ok: false, jenis: 'error', pesan: 'Server membalas dengan format yang tidak dikenal.' }));
            tampilkan(data);
        } catch {
            tampilkan({ ok: false, jenis: 'error', pesan: 'Tidak tersambung ke server. Periksa koneksi internet.' });
        }
    }

    function tampilkan(data) {
        const kelas = {
            datang: 'is-datang',
            pulang: 'is-pulang',
            sudah_datang: 'is-warn',
            belum_pulang: 'is-warn',
            sudah_pulang: 'is-warn',
        }[data.jenis] || 'is-error';

        result.className = 'result ' + kelas;
        result.replaceChildren();

        if (data.siswa) {
            const person = el('div', 'result-person');
            const avatar = data.siswa.foto ? el('img', 'avatar') : el('div', 'avatar', data.siswa.inisial);
            if (data.siswa.foto) { avatar.src = data.siswa.foto; avatar.alt = ''; }
            const info = el('div');
            info.append(el('div', 'result-name', data.siswa.nama), el('div', 'sub', [data.siswa.kelas, data.siswa.nis].filter(Boolean).join(', NIS ')));
            person.append(avatar, info);
            result.append(person);
        }

        result.append(el('div', 'result-msg', data.pesan || 'Terjadi kesalahan.'));

        if (data.absen) {
            const jam = el('div', 'result-times');
            jam.append(waktu('Datang', data.absen.datang), waktu('Pulang', data.absen.pulang));
            result.append(jam);
        }

        // Getar: sekali untuk berhasil, tiga kali untuk peringatan/galat
        if (navigator.vibrate) navigator.vibrate(data.ok ? 120 : [80, 60, 80, 60, 80]);

        catatLog(data);
    }

    function catatLog(data) {
        if (log.firstElementChild?.classList.contains('hint')) log.replaceChildren();
        const li = el('li');
        const jam = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        li.append(el('span', null, (data.siswa?.nama || 'Kartu tidak dikenal') + ': ' + (data.pesan || '')), el('time', null, jam));
        log.prepend(li);
        while (log.children.length > 15) log.lastElementChild.remove();
    }

    function waktu(label, nilai) {
        const d = el('div', null, label);
        d.prepend(el('strong', null, nilai || '-'));
        return d;
    }

    function el(tag, className, text) {
        const e = document.createElement(tag);
        if (className) e.className = className;
        if (text !== undefined) e.textContent = text;
        return e;
    }
})();
</script>
@endpush
