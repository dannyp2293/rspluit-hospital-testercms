<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::table('mcu_summaries', function (Blueprint $table) {
        $table->text('other_suggestion')->nullable()->after('suggestions');
    });
}

public function down()
{
    Schema::table('mcu_summaries', function (Blueprint $table) {
        $table->dropColumn('other_suggestion');
    });
}

};
