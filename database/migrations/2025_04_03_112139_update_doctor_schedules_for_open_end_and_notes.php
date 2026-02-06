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
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->boolean('is_open_ended')->default(false)->after('end_time');
            $table->text('note')->nullable()->after('location');
            $table->time('end_time')->nullable()->change(); // ubah jadi nullable
        });
    }

    public function down(): void
    {
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->dropColumn('is_open_ended');
            $table->dropColumn('note');
            $table->time('end_time')->nullable(false)->change(); // ubah kembali jadi NOT NULL
        });
    }
};
