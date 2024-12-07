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
        Schema::create('api_order_details', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->integer('order_merge_id')->nullable();
            $table->string('api_provider');
            $table->string('api_order_id');
            $table->string('api_order_status');
            $table->string('api_order_status_default')->nullable();
            $table->text('order_body')->nullable();
            $table->text('api_order_data')->nullable();
            $table->text('api_order_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_order_details');
    }
};
