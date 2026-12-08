<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // akun login siswa (nanti)
            $table->string('nis')->unique();
            $table->string('name');
            $table->string('kelas')->nullable();       // contoh: XII RPL 1
            $table->string('jurusan')->nullable();     // contoh: Rekayasa Perangkat Lunak
            $table->string('angkatan', 10)->nullable(); // contoh: 2024
            $table->string('photo_path')->nullable();  // disk "public"

            // --- Tampil di halaman publik (saat kartu di-tap) ---
            $table->string('headline')->nullable();    // contoh: Calon Web Developer
            $table->text('bio')->nullable();
            $table->string('email')->nullable();       // email kontak yang boleh dilihat publik
            $table->boolean('is_public')->default(true);

            // --- Privat: TIDAK pernah tampil di halaman publik ---
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
