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
        Schema::table('patient_questions', function (Blueprint $table) {
            $table->boolean('is_allow_publish_by_admin')->after('is_allow_published')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_questions', function (Blueprint $table) {
            $table->dropColumn('is_allow_publish_by_admin');
        });
    }
};
