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
       Schema::table('aspirations', function (Blueprint $table) {
        // Menambahkan kolom foto_perbaikan setelah kolom foto (boleh kosong/nullable)
        $table->string('foto_perbaikan')->nullable()->after('foto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('aspirations', function (Blueprint $table) {
        $table->dropColumn('foto_perbaikan');
       });
    }
};
