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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('buyer_id')->nullable();
            $table->string('type');
            $table->integer('user_id')->nullable();
            $table->string('code')->unique();
            $table->double('amount');
            $table->dateTime('used_in')->nullable();
            $table->string('prev_balance')->nullable();
            $table->string('new_balance')->nullable();
            $table->enum('status', ['new', 'used']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
