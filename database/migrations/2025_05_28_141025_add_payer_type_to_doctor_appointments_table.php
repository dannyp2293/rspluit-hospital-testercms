<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('doctor_appointments', function (Blueprint $table) {
            $table->enum('payer_type', ['private', 'insurance', 'corporate'])->after('status')->default('private');
        });
    }

    public function down()
    {
        Schema::table('doctor_appointments', function (Blueprint $table) {
            $table->dropColumn('payer_type');
        });
    }
};
