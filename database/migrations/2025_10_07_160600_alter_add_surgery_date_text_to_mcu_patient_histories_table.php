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
        Schema::table('mcu_patient_histories', function (Blueprint $table) {
            $table->string('surgery_date_text', 100)->nullable()->after('had_surgery');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mcu_patient_histories', function (Blueprint $table) {
            $table->dropColumn('surgery_date_text');
        });
    }
};
