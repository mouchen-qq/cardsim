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
        Schema::create('charge_balance', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->string('tracking');
            $table->double('amount', 8, 2);
            $table->double('prevbalance', 8, 2);
            $table->double('new_balance', 8, 2);
            $table->string('type');
            $table->mediumText('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charge_balance');
    }
};
