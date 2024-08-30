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
        Schema::create('products', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id');
            $table->string('name');
            $table->double('cost_price');
            $table->double('profit_rate')->nullable();
            $table->double('sale_price');
            $table->string('selected_api')->nullable();
            $table->integer('api_productid')->nullable();
            $table->string('api_number_service')->nullable();
            $table->string('api_number_country')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('visibility')->default('active');
            $table->string('cities_visibility')->default('all');
            $table->meduimText('selected_cities')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
