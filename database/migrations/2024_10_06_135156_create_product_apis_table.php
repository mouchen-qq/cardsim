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
        Schema::create('product_apis', function (Blueprint $table) {
            $table->id();
            $table->integer('product_id');
            $table->string('provider_name');
            $table->string('provider_product_id');
            $table->string('provider_product_name');
            $table->integer('panel_api_for_quantity')->default(1);
            $table->double('price');
            $table->boolean('available');
            $table->string('default')->nullable();
            $table->string('status');
            $table->string('reponde');
            $table->string('reject');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_apis');
    }
};
