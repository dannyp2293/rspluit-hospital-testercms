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
        Schema::table('testimonials', function (Blueprint $table) {
          $table->string('patient_img_path', 255)->nullable()->change();
          $table->string('url_link', 200)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table) {
          $table->string('patient_img_path', 255)->nullable(false)->change();
          $table->string('url_link', 200)->nullable(false)->change();
        });
    }
};
