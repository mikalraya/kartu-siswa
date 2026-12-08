<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Siswa sendiri yang memutuskan rekap nilai tampil di profil publik. Default: tersembunyi.
            $table->boolean('show_grades')->default(false)->after('is_public');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('show_grades');
        });
    }
};
