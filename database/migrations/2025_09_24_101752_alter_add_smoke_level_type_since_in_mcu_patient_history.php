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
            $table->string('smoking_level')->nullable()->after('smoking_per_day'); // ringan/sedang/berat
            $table->string('smoking_type')->nullable()->after('smoking_level');   // jenis rokok
            $table->string('smoking_since')->nullable()->after('smoking_type');   // sejak kapan
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mcu_patient_histories', function (Blueprint $table) {
            $table->dropColumn(['smoking_level', 'smoking_type', 'smoking_since']);
        });
    }
};
