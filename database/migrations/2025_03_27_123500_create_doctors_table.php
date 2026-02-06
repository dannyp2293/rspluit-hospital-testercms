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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');        // Nama lengkap dengan gelar
            $table->string('legal_name');       // Nama sesuai identitas/resmi
            //$table->foreignId('medical_specialty_id')->constrained()->nullOnDelete();
            $table->unsignedBigInteger('medical_specialty_id')->nullable(); // Kolom FK
            $table->string('photo_path')->nullable(); // Path gambar dokter
            $table->boolean('is_active')->default(true);
            $table->integer('order_no')->default(0);  // Untuk pengurutan tampilan
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('medical_specialty_id')
                  ->references('id')
                  ->on('medical_specialties')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
