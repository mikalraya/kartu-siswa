<?php

use App\Http\Controllers\Api\TapController;
use Illuminate\Support\Facades\Route;

/*
| Endpoint untuk alat pembaca di gerbang (ESP32 + PN532, dsb).
|
| POST /api/tap
| Header : Authorization: Bearer <token-alat>   (buat dengan: php artisan alat:buat "Gerbang Utama")
| Body   : {"uid": "04A1B2C3D4E5F6"}  atau  {"token": "k7Qm2Xa9pLw3"}
*/

Route::post('/tap', TapController::class)
    ->middleware(['device', 'throttle:120,1'])
    ->name('api.tap');
