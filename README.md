# Kartu Siswa: absensi NFC + profil CV

Starter project Laravel 13 untuk:

- **Absen datang & pulang** dengan kartu NFC, lewat HP Android (Web NFC) atau alat ESP32 di gerbang.
- **Kartu pelajar digital**: kartu yang ditempel ke HP mana pun membuka profil siswa (CV, portofolio, dokumen PDF).
- **Panel admin & guru**: rekap absensi harian, daftarkan kartu, tandai kartu hilang.

Kartunya NFC biasa (NTAG213/215/216). Sistem ini yang mendaftarkan kartu dan menulis link profil ke chip-nya, jadi tidak bergantung ke produk lain.

---

## 1. Menjalankan di laptop

Butuh PHP 8.3+ dan Composer.

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # buat tabel + data contoh (jawab "yes" kalau ditanya membuat database SQLite)
php artisan storage:link      # untuk foto siswa & gambar portofolio
php artisan serve
```

Buka http://localhost:8000

| Akun | Email / NIS | Password |
|---|---|---|
| Admin (data siswa, kartu, nilai) | admin@sekolah.test | password |
| Guru (scan, rekap, isi nilai) | guru@sekolah.test | password |
| Siswa (isi profil, data pribadi, CV, portofolio, dokumen; lihat nilai) | NIS `2324101` (atau NIS siswa contoh lain) | password |

Siswa baru ditambahkan admin lewat **Kartu siswa → Tambah siswa**. Akun loginnya langsung dibuat dan password awalnya ditampilkan sekali.

Profil contoh: http://localhost:8000/p/DemoRizky2027

Database default SQLite. Mau pakai MySQL? Ubah `DB_CONNECTION=mysql` dan isi `DB_*` di `.env`.

### Cek semua fitur jalan

```bash
php artisan test
```

### Coba absen tanpa alat

```bash
php artisan absen:tes 04A1B2C3D4E5F6
```

Atau lewat API (meniru ESP32):

```bash
curl -X POST http://localhost:8000/api/tap \
  -H "Authorization: Bearer demo-token-gerbang" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"uid":"04A1B2C3D4E5F6"}'
```

---

## 2. Cara kerja absensi

Satu siswa punya satu baris absensi per hari.

| Tap | Hasil |
|---|---|
| Tap pertama hari itu | **Datang** (setelah `ABSENSI_JAM_MASUK` dicatat *terlambat*) |
| Tap ulang < `ABSENSI_JEDA_MENIT` | Diabaikan (dobel tap) |
| Tap ulang sebelum `ABSENSI_JAM_PULANG` | Ditolak, "belum jam pulang" |
| Tap setelah `ABSENSI_JAM_PULANG` | **Pulang** |

Semua aturan ada di `app/Services/AbsensiService.php` dan bisa diatur dari `.env`.

### Pilihan alat pembaca

**A. HP Android + Chrome (tanpa alat tambahan)**
Guru login, buka menu **Scan absen**, tekan *Mulai scan*, siswa menempelkan kartu ke belakang HP.

> Web NFC hanya jalan di **Chrome Android** dan **wajib HTTPS**. `http://192.168.x.x` dari HP tidak akan bisa.
> Saat pengembangan, pakai tunnel HTTPS, misalnya `cloudflared tunnel --url http://localhost:8000` atau `ngrok http 8000`.

**B. ESP32 + PN532 di gerbang**
1. Buat token alat: `php artisan alat:buat "Gerbang Utama" --lokasi="Pintu depan"`
2. Buka `docs/esp32-pn532/esp32-pn532.ino`, isi WiFi, `API_URL`, dan token.
3. Upload ke ESP32. Setiap kartu yang ditempel dikirim ke `POST /api/tap`.

---

## 3. Mendaftarkan kartu siswa

Login sebagai admin, buka **Kartu siswa**, pilih siswa, lalu **Daftarkan kartu** (di HP Android, HTTPS).
Sistem akan:

1. membaca nomor seri (UID) kartu,
2. menulis link `KARTU_BASE_URL/p/{token}` ke chip,
3. menyimpan kartu dan menonaktifkan kartu lama siswa itu.

> ⚠️ **Isi `KARTU_BASE_URL` dengan domain final sebelum menulis kartu.** Link yang sudah tertulis di chip tidak ikut berubah kalau domain diganti.

Kartu hilang? Klik **Tandai hilang**. Kartu langsung tidak bisa dipakai absen, dan yang men-tap kartu itu hanya melihat pesan "kartu dilaporkan hilang".

---

## 4. Privasi data

Halaman publik `/p/{token}` **hanya** menampilkan: nama, kelas/jurusan, NIS, headline, bio, email kontak, CV, portofolio, dokumen yang ditandai publik, dan rekap nilai **kalau siswa sendiri mengizinkan** (`show_grades`, default mati).

Yang **tidak pernah** tampil di publik: nomor HP, tanggal lahir, alamat, data orang tua, absensi, dan dokumen privat.

Nilai hanya bisa diisi dan diubah guru atau admin. Siswa hanya bisa melihat nilainya sendiri.

- File PDF disimpan di `storage/app/private` (tidak bisa diakses langsung lewat URL).
- Halaman profil memakai `noindex`, jadi tidak muncul di Google.
- Siswa bisa menyembunyikan profil (`is_public = false`).
- Siswa di bawah umur: minta persetujuan orang tua sebelum profil dipublikasikan (UU Pelindungan Data Pribadi).

---

## 5. Struktur penting

```
app/
  Services/AbsensiService.php        logika datang/pulang
  Http/Controllers/
    Api/TapController.php            POST /api/tap (alat ESP32)
    ScanController.php               halaman scan Web NFC
    KartuController.php              daftar/ganti/hilangkan kartu
    ProfilController.php             profil publik, PDF, vCard
    DashboardController.php          rekap harian
  Http/Middleware/
    EnsureDeviceToken.php            cek token alat
    EnsureRole.php                   role:admin / role:guru
  Models/                            Student, Card, Device, Attendance, CvEntry, Portfolio, Document, AiRecommendation
config/absensi.php                   jam masuk/pulang, nama sekolah, domain kartu
resources/views/profil/              tampilan kartu digital & profil
public/css/                          app.css (panel), profil.css (profil publik), kartu.css (kartu pelajar digital)
public/js/kartu.js                   kartu miring mengikuti kursor & dibalik saat diklik (beranda siswa, profil publik)
docs/esp32-pn532/                    contoh kode alat gerbang
tests/Feature/AbsensiKartuTest.php   pengujian alur utama
```

## 6. Tahap berikutnya

1. **CRUD siswa & impor Excel**: data siswa dari sekolah (bisa pakai Filament untuk panel admin).
2. **Login siswa + CV builder**: siswa mengisi CV, portofolio, upload PDF sendiri, lalu ekspor CV ke PDF (`barryvdh/laravel-dompdf`).
3. **Rekomendasi AI**: tabel `ai_recommendations` sudah disiapkan. Buat service yang mengirim data nilai, keahlian, portofolio, dan minat ke API AI lewat queue job.
4. **Anti titip absen**: kartu NTAG 424 DNA (link berubah tiap tap) atau foto selfie saat absen.
5. **Notifikasi orang tua**: kirim pesan saat anak absen datang/pulang.
