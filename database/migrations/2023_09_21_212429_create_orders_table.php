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
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('product_id');
            $table->string('tracking');
            $table->double('price'); 
            $table->integer('quantity');
            $table->double('total');
            $table->double('profit');
            $table->double('prev_balance');
            $table->double('new_balance');
            $table->string('custom_field')->nullable();
            $table->string('field_name')->nullable();
            $table->mediumText('result_cards')->nullable();
            $table->string('api_orderid')->nullable();
            $table->string('api_orderdata')->nullable();
            $table->string('number_smscode')->nullable();
            $table->mediumText('reject_reason')->nullable();
            $table->mediumText('notes')->nullable();
            $table->double('dist_profit')->default(0);
            $table->enum('status', ['processing', 'pending', 'completed', 'reject']);
            $table->integer('dist_id')->nullable();
            $table->string('by_api')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
