<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Isi CV: pendidikan, pengalaman (PKL/magang), organisasi, prestasi, keahlian.
        Schema::create('cv_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);                // pendidikan | pengalaman | organisasi | prestasi | keahlian
            $table->string('title');
            $table->string('subtitle')->nullable();    // nama sekolah / perusahaan / penyelenggara
            $table->string('period')->nullable();      // contoh: "Jan – Mar 2026"
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['student_id', 'type']);
        });

        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('category')->nullable();    // Web, Desain, Video, Jaringan, ...
            $table->text('description')->nullable();
            $table->string('url')->nullable();
            $table->string('image_path')->nullable();  // disk "public"
            $table->string('year', 4)->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        // Dokumen PDF (sertifikat, rapor, surat PKL). Disimpan di disk privat.
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');               // disk "local" (storage/app/private)
            $table->unsignedInteger('size')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });

        // Untuk tahap berikutnya: hasil rekomendasi AI setelah lulus.
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->text('summary');
            $table->json('payload')->nullable();
            $table->string('model')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('portfolios');
        Schema::dropIfExists('cv_entries');
    }
};
