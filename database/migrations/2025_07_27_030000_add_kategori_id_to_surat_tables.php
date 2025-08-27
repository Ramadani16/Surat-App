<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                  ->after('file_surat')
                  ->constrained('kategori_surat')
                  ->cascadeOnDelete();
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                  ->after('file_surat')
                  ->constrained('kategori_surat')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
        });
    }
};
