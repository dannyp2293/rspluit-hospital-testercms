<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHistoryFieldsToMcuRecords extends Migration
{
    public function up()
    {
        Schema::table('mcu_records', function (Blueprint $table) {

            // Female-only
            $table->boolean('is_menstruating')->nullable()->after('family_disease_history');
            $table->boolean('is_pregnant')->nullable();
            $table->string('pregnancy_age')->nullable();

            // General
            $table->boolean('wears_glasses')->nullable();
            $table->boolean('used_drugs')->nullable();

            // Lifestyle
            $table->boolean('exercises')->nullable();
            $table->string('exercise_frequency')->nullable();
            $table->boolean('is_smoking')->nullable();
            $table->string('smoking_per_day')->nullable();
            $table->boolean('drinks_coffee')->nullable();
            $table->string('coffee_per_day')->nullable();
            $table->boolean('drinks_alcohol')->nullable();
            $table->string('alcohol_per_day')->nullable();
            $table->string('alcohol_since')->nullable();

            // Medical history
            $table->boolean('was_hospitalized')->nullable();
            $table->string('hospitalization_reason')->nullable();
            $table->boolean('takes_medicine_regularly')->nullable();
            $table->string('medicine_name')->nullable();
            $table->string('medicine_since')->nullable();
            $table->boolean('had_surgery')->nullable();
            $table->string('surgery_date')->nullable();
            $table->string('surgery_detail')->nullable();

            // Family history
            $table->boolean('family_history_mother')->nullable();
            $table->string('mother_disease')->nullable();
            $table->boolean('family_history_father')->nullable();
            $table->string('father_disease')->nullable();

            // Current condition
            $table->boolean('currently_sick')->nullable();
            $table->string('current_complaint')->nullable();
            $table->boolean('has_allergy')->nullable();
            $table->string('allergy_detail')->nullable();

            $table->text('immunization_history')->nullable();
        });
    }

    public function down()
    {
        Schema::table('mcu_records', function (Blueprint $table) {

            // FEMALE-ONLY
            if (Schema::hasColumn('mcu_records', 'is_menstruating')) $table->dropColumn('is_menstruating');
            if (Schema::hasColumn('mcu_records', 'is_pregnant')) $table->dropColumn('is_pregnant');
            if (Schema::hasColumn('mcu_records', 'pregnancy_age')) $table->dropColumn('pregnancy_age');

            // GENERAL
            if (Schema::hasColumn('mcu_records', 'wears_glasses')) $table->dropColumn('wears_glasses');
            if (Schema::hasColumn('mcu_records', 'used_drugs')) $table->dropColumn('used_drugs');

            // LIFESTYLE
            if (Schema::hasColumn('mcu_records', 'exercises')) $table->dropColumn('exercises');
            if (Schema::hasColumn('mcu_records', 'exercise_frequency')) $table->dropColumn('exercise_frequency');
            if (Schema::hasColumn('mcu_records', 'is_smoking')) $table->dropColumn('is_smoking');
            if (Schema::hasColumn('mcu_records', 'smoking_per_day')) $table->dropColumn('smoking_per_day');
            if (Schema::hasColumn('mcu_records', 'drinks_coffee')) $table->dropColumn('drinks_coffee');
            if (Schema::hasColumn('mcu_records', 'coffee_per_day')) $table->dropColumn('coffee_per_day');
            if (Schema::hasColumn('mcu_records', 'drinks_alcohol')) $table->dropColumn('drinks_alcohol');
            if (Schema::hasColumn('mcu_records', 'alcohol_per_day')) $table->dropColumn('alcohol_per_day');
            if (Schema::hasColumn('mcu_records', 'alcohol_since')) $table->dropColumn('alcohol_since');

            // MEDICAL HISTORY
            if (Schema::hasColumn('mcu_records', 'was_hospitalized')) $table->dropColumn('was_hospitalized');
            if (Schema::hasColumn('mcu_records', 'hospitalization_reason')) $table->dropColumn('hospitalization_reason');
            if (Schema::hasColumn('mcu_records', 'takes_medicine_regularly')) $table->dropColumn('takes_medicine_regularly');
            if (Schema::hasColumn('mcu_records', 'medicine_name')) $table->dropColumn('medicine_name');
            if (Schema::hasColumn('mcu_records', 'medicine_since')) $table->dropColumn('medicine_since');
            if (Schema::hasColumn('mcu_records', 'had_surgery')) $table->dropColumn('had_surgery');
            if (Schema::hasColumn('mcu_records', 'surgery_date')) $table->dropColumn('surgery_date');
            if (Schema::hasColumn('mcu_records', 'surgery_detail')) $table->dropColumn('surgery_detail');

            // FAMILY HISTORY
            if (Schema::hasColumn('mcu_records', 'family_history_mother')) $table->dropColumn('family_history_mother');
            if (Schema::hasColumn('mcu_records', 'mother_disease')) $table->dropColumn('mother_disease');
            if (Schema::hasColumn('mcu_records', 'family_history_father')) $table->dropColumn('family_history_father');
            if (Schema::hasColumn('mcu_records', 'father_disease')) $table->dropColumn('father_disease');

            // CURRENT CONDITION
            if (Schema::hasColumn('mcu_records', 'currently_sick')) $table->dropColumn('currently_sick');
            if (Schema::hasColumn('mcu_records', 'current_complaint')) $table->dropColumn('current_complaint');
            if (Schema::hasColumn('mcu_records', 'has_allergy')) $table->dropColumn('has_allergy');
            if (Schema::hasColumn('mcu_records', 'allergy_detail')) $table->dropColumn('allergy_detail');

            // FREE TEXT
            if (Schema::hasColumn('mcu_records', 'immunization_history')) $table->dropColumn('immunization_history');
        });
    }
}
