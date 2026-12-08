<?php

use App\Models\Card;
use App\Models\Device;
use App\Services\AbsensiService;
use Illuminate\Support\Facades\Artisan;

// php artisan alat:buat "Gerbang Utama" --lokasi="Pintu depan"
Artisan::command('alat:buat {nama} {--lokasi=}', function (string $nama) {
    [$device, $token] = Device::register($nama, $this->option('lokasi'));

    $this->info("Alat \"{$device->name}\" dibuat (ID {$device->id}).");
    $this->line('Token alat (simpan sekarang, tidak bisa dilihat lagi):');
    $this->line($token);
})->purpose('Buat token untuk alat pembaca kartu di gerbang');

// php artisan absen:tes 04A1B2C3D4E5F6   -> simulasi tap tanpa alat
Artisan::command('absen:tes {uid}', function (string $uid, AbsensiService $absensi) {
    $card = Card::findAktif($uid, $uid);

    if (! $card) {
        $this->error('Kartu tidak terdaftar atau nonaktif.');

        return 1;
    }

    $hasil = $absensi->tap($card, 'artisan');
    $this->info("[{$hasil['jenis']}] {$hasil['siswa']['nama']}: {$hasil['pesan']}");

    return 0;
})->purpose('Simulasi tap kartu dari terminal');
