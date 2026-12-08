<?php

return [

    // Nama sekolah/kampus yang tampil di kartu digital & dashboard.
    'nama_sekolah' => env('NAMA_SEKOLAH', 'SMK Nusantara'),

    // Domain final yang ditulis ke chip NFC. Isi dengan domain asli SEBELUM menulis kartu,
    // karena link di kartu tidak ikut berubah kalau domain diganti.
    'base_url' => env('KARTU_BASE_URL', env('APP_URL', 'http://localhost:8000')),

    // Tap setelah jam ini dihitung "terlambat".
    'jam_masuk' => env('ABSENSI_JAM_MASUK', '07:00'),

    // Tap kedua baru dihitung "pulang" mulai jam ini.
    'jam_pulang' => env('ABSENSI_JAM_PULANG', '14:00'),

    // Tap berulang dalam rentang ini diabaikan (mencegah dobel tap).
    'jeda_menit' => (int) env('ABSENSI_JEDA_MENIT', 5),

    // Jumlah semester yang bisa diisi nilainya (SMK 3 tahun = 6, SMK 4 tahun = 8).
    'jumlah_semester' => (int) env('JUMLAH_SEMESTER', 6),

];
