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
    Schema::create('media_and_pricing', function (Blueprint $table) {
        $table->id();
        $table->string('app_logo')->nullable();
        $table->json('screenshots')->nullable();
        $table->string('video_url')->nullable();
        $table->decimal('starter_price', 8, 2)->nullable();
        $table->decimal('pro_price', 8, 2)->nullable();
        $table->decimal('enterprise_price', 8, 2)->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_and_pricing');
    }
};
