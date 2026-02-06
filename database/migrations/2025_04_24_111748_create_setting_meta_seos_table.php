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
        Schema::create('setting_meta_seos', function (Blueprint $table) {
            $table->id();
            $table->text('meta_description');
            $table->text('canonical_url')->nullable();
            $table->text('open_graph_title')->nullable();
            $table->text('open_graph_description')->nullable();
            $table->text('open_graph_image')->nullable();
            $table->text('open_graph_url')->nullable();
            $table->text('open_graph_type')->nullable();
            $table->unsignedBigInteger('last_updated_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_meta_seos');
    }
};
