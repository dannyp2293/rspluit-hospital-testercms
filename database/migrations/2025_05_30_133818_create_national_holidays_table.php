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
        Schema::create('national_holidays', function (Blueprint $table) {
            $table->id();
            $table->date('holiday_date')->unique(); // Tanggal merah
            $table->string('description')->nullable(); // Deskripsi opsional, misal: Hari Raya Idul Fitri
            $table->boolean('is_active')->default(true); // Bisa dinonaktifkan jika tidak ingin dihitung
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('national_holidays');
    }
};
