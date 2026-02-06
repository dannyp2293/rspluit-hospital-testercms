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
        Schema::table('medical_specialties', function (Blueprint $table) {
            $table->string('medinfras_service_unit_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_specialties', function (Blueprint $table) {
            $table->dropColumn('medinfras_service_unit_code');
        });
    }
};
