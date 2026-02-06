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
        Schema::table('sliders', function (Blueprint $table) {
            // Menambahkan kolom untuk path gambar di mobile setelah kolom 'path'
            $table->string('mobile_path', 100)
                  ->after('path')
                  ->nullable()
                  ->comment('Path gambar khusus untuk tampilan mobile');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn('mobile_path');
        });
    }
};
