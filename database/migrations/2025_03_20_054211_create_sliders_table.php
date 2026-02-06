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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('path', 100);
            $table->string('title', 255);
            $table->string('subtitle', 255);
            $table->string('url_link', 200)->nullable();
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
        Schema::dropIfExists('sliders');
    }
};
