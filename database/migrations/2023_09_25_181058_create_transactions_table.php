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
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('payment_id');
            $table->string('tracking');
            $table->double('amount');
            $table->integer('currency');
            $table->double('taxes');
            $table->double('total');
            $table->string('image')->nullable();
            $table->mediumText('notes')->nullable();
            $table->enum('status', ['pending', 'completed', 'reject']);
            $table->mediumText('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
