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
        Schema::create('patient_questions', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('patient_email')->nullable();
            $table->string('patient_phone_no')->nullable();
            $table->enum('patient_gender', ['M', 'F'])->comment('F untuk Female, M untuk Male');
            $table->date('patient_date_of_birth')->nullable();
            $table->text('question_text');
            $table->boolean('is_allow_published')->default(false);
            $table->integer('last_updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_questions');
    }
};
