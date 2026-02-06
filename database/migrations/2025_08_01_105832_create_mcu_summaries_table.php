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
        Schema::create('mcu_summaries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mcu_record_id');
            $table->text('diagnoses')->nullable();
            $table->text('suggestions')->nullable();
            $table->unsignedBigInteger('doctor_id');
            $table->date('summary_date');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcu_summaries');
    }
};
