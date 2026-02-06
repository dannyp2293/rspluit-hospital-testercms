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
        Schema::create('mcu_patient_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mcu_patient_id');
            // Female-only
            $table->boolean('is_menstruating')->nullable();
            $table->boolean('is_pregnant')->nullable();
            $table->string('pregnancy_age')->nullable();

            // General
            $table->boolean('wears_glasses')->nullable();
            $table->boolean('used_drugs')->nullable();

            // Lifestyle
            $table->boolean('exercises')->nullable();
            $table->string('exercise_frequency')->nullable(); // “berapa kali seminggu”
            $table->boolean('is_smoking')->nullable();
            $table->string('smoking_per_day')->nullable();    // “bungkus/hari”
            $table->boolean('drinks_coffee')->nullable();
            $table->string('coffee_per_day')->nullable();     // “gelas/hari”
            $table->boolean('drinks_alcohol')->nullable();
            $table->string('alcohol_per_day')->nullable();    // “gelas/hari”

            // Medical history
            $table->boolean('was_hospitalized')->nullable();
            $table->string('hospitalization_reason')->nullable();
            $table->boolean('takes_medicine_regularly')->nullable();
            $table->string('medicine_name')->nullable();

            $table->boolean('had_surgery')->nullable();
            $table->date('surgery_date')->nullable();
            $table->string('surgery_detail')->nullable();

            // Family history
            $table->boolean('family_history_mother')->nullable();
            $table->string('mother_disease')->nullable();
            $table->boolean('family_history_father')->nullable();
            $table->string('father_disease')->nullable();

            // Current condition & allergy
            $table->boolean('currently_sick')->nullable();
            $table->string('current_complaint')->nullable();
            $table->boolean('has_allergy')->nullable();
            $table->string('allergy_detail')->nullable();

            // Free text from the form
            $table->text('immunization_history')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcu_patient_histories');
    }
};
