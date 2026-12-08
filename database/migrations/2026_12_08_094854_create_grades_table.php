<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nilai rapor: satu baris = satu mata pelajaran pada satu semester. Hanya guru & admin yang mengisi.
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('semester');
            $table->string('subject', 100);                  // mata pelajaran, contoh: Matematika
            $table->unsignedTinyInteger('score');            // 0 - 100
            $table->text('description')->nullable();         // capaian kompetensi / catatan guru
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['student_id', 'semester', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
