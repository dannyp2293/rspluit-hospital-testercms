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
        Schema::create('mcu_examinations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mcu_record_id');
            $table->float('weight')->nullable();
            $table->float('height')->nullable();
            $table->string('blood_pressure')->nullable();
            $table->integer('pulse')->nullable();
            $table->integer('respiration_rate')->nullable();
            $table->float('bmi')->nullable();
            $table->string('bmi_status')->nullable();
            $table->text('head')->nullable();
            $table->text('eyes')->nullable();
            $table->text('eye_right')->nullable();
            $table->text('eye_left')->nullable();
            $table->text('color_blind')->nullable();
            $table->text('throat')->nullable();
            $table->text('teeth')->nullable();
            $table->text('neck')->nullable();
            $table->text('chest')->nullable();
            $table->text('heart')->nullable();
            $table->text('lungs')->nullable();
            $table->text('abdomen')->nullable();
            $table->text('genital')->nullable();
            $table->text('extremities')->nullable();
            $table->text('others')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcu_examinations');
    }
};
