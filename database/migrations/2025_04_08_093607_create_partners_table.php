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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('partner_name');
            $table->string('partner_image')->nullable(); // Boleh kosong
            $table->string('partner_type');
            $table->integer('order_no')->default(0); // Untuk sorting
            $table->unsignedBigInteger('created_by'); // User ID
            $table->unsignedBigInteger('last_updated_by')->nullable(); // User ID
            $table->timestamps(); // created_at & updated_at
            $table->softDeletes(); // deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
