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
        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('image');
            $table->integer('category_id');
            //$table->string('type');
            $table->string('enable_qty');
            $table->string('enable_field');
            $table->string('custom_field')->nullable();
            $table->integer('minimum')->default(1);
            $table->integer('maximum')->default(1);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('visibility')->nullable();
            $table->integer('sortby')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
