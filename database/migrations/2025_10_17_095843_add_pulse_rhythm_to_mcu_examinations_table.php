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
        Schema::table('mcu_examinations', function (Blueprint $table) {
            $table->enum('pulse_rhythm', ['regular', 'irregular'])
                ->nullable()
                ->after('pulse')
                ->comment('Pulse rhythm: regular / irregular');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mcu_examinations', function (Blueprint $table) {
            $table->dropColumn('pulse_rhythm');
        });
    }
};
