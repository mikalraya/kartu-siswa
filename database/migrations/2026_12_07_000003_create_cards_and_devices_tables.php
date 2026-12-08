<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kartu NFC milik siswa. Satu siswa bisa punya riwayat beberapa kartu,
        // tapi hanya satu yang berstatus "aktif".
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('uid', 40)->nullable()->unique(); // nomor seri chip, dinormalisasi: 04A1B2C3D4E5F6
            $table->string('token', 40)->unique();           // dipakai di link profil: /p/{token}
            $table->string('status', 20)->default('aktif');  // aktif | hilang | nonaktif
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
        });

        // Alat pembaca di gerbang (ESP32 + PN532, dsb). Token disimpan dalam bentuk hash.
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('api_token', 64)->unique(); // sha256 dari token asli
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
        Schema::dropIfExists('cards');
    }
};
