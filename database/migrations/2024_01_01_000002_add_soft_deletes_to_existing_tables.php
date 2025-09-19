<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah kolom deleted_at ke tabel news jika belum ada
        if (Schema::hasTable('news') && !Schema::hasColumn('news', 'deleted_at')) {
            Schema::table('news', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // Tambah kolom deleted_at ke tabel institutions jika belum ada
        if (Schema::hasTable('institutions') && !Schema::hasColumn('institutions', 'deleted_at')) {
            Schema::table('institutions', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus kolom deleted_at dari tabel news
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'deleted_at')) {
            Schema::table('news', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        // Hapus kolom deleted_at dari tabel institutions
        if (Schema::hasTable('institutions') && Schema::hasColumn('institutions', 'deleted_at')) {
            Schema::table('institutions', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
}; 