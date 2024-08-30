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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->integer('distributor')->nullable();
            $table->double('balance')->default(0);
            $table->integer('city')->nullable();
            $table->integer('currency')->nullable();
            $table->double('dist_profit')->default(0);
            $table->string('role_as')->default('customer');
            $table->string('email_auth')->default('off');
            $table->string('enable_list')->default('off');
            $table->dateTime('lastSeen')->nullable();
            $table->string('adress')->nullable();
            $table->longText('notes')->nullable();
            $table->double('commission')->default(0);
            $table->string('status')->default('active');
            $table->integer('permission')->nullable();
            $table->string('earningSystem')->default('off');
            $table->double('earning_admin_value')->default(0);
            $table->double('earning_dist_value')->default(0);
            $table->string('image')->nullable();
            $table->integer('level_id')->default(1);
            $table->double('level_score')->default(0);
            $table->string('enable_api')->default('off');
            $table->string('api_key')->nullable();
            $table->string('player_search_visibility')->default('off');
            $table->text('selected_bots')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
