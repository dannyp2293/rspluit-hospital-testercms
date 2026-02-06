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
        Schema::create('mcu_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mcu_patient_id');
            $table->unsignedBigInteger('mcu_package_id')->nullable();
            $table->string('company_name')->nullable();
            $table->date('examination_date');
            $table->text('complaint')->nullable();
            $table->text('medical_history')->nullable();
            $table->text('immunization')->nullable();
            $table->text('allergy')->nullable();
            $table->json('habits')->nullable();
            $table->json('work_environment')->nullable();
            $table->text('family_disease_history')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcu_records');
    }
};
