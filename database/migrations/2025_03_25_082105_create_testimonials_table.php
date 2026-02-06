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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name', 100);
            $table->string('patient_img_path', 255);
            $table->string('patient_comment', 255);
            $table->string('diagnose', 255);
            $table->string('url_link', 200);
            $table->integer('order_no');
            $table->boolean('is_active')->default(1);
            $table->integer('created_by');
            $table->integer('last_updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
