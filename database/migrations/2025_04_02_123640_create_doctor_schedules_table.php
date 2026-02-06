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
        Schema::create('doctor_schedules', function (Blueprint $table) {
          $table->id();
          $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
          $table->string('day_of_week');
          $table->time('start_time');
          $table->time('end_time');
          $table->string('location')->nullable();
          $table->boolean('is_active')->default(true);
          $table->integer('order_no')->default(0);
          $table->softDeletes();
          $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
