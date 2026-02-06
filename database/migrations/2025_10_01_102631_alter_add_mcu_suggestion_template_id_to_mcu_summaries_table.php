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
        Schema::table('mcu_summaries', function (Blueprint $table) {
            $table->unsignedBigInteger('mcu_suggestion_template_id')->nullable()->after('mcu_record_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mcu_summaries', function (Blueprint $table) {
            $table->dropColumn('mcu_suggestion_template_id');
        });
    }
};
