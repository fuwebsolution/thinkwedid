<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_title');
            $table->string('product_link')->nullable();
            $table->text('product_description')->nullable();
            $table->enum('subscription_type', ['free', 'premium'])->default('free');
            $table->string('monthly_price')->nullable();
            $table->string('yearly_price')->nullable();
            $table->string('product_video')->nullable();
            $table->json('product_images')->nullable();
            $table->string('product_category');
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
