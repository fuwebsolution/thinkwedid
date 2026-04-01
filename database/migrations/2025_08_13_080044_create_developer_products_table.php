<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeveloperProductsTable extends Migration
{
    public function up()
    {
        Schema::create('developer_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_title');
            $table->string('slug')->nullable()->unique();
            $table->string('product_category')->nullable();

            // files & media
            $table->json('product_images')->nullable(); // store array of paths as JSON
            $table->string('product_video')->nullable(); // video path

            // badges
            $table->boolean('ssl_secured')->default(false);
            $table->boolean('award_winner')->default(false);

            // pricing
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('discount', 5, 2)->nullable();
            $table->string('pricing_type')->nullable(); // freemium / premium
            $table->decimal('monthly_price', 12, 2)->nullable();
            $table->decimal('yearly_price', 12, 2)->nullable();
            $table->decimal('lifetime_price', 12, 2)->nullable();

            // description & plan
            $table->text('product_description')->nullable();
            $table->text('plan_details')->nullable();

            $table->tinyInteger('moneyback_guarantee')->nullable(); // 7 / 14 / 30

            // platforms, features, faq
            $table->json('platforms')->nullable(); // ["Web","iOS"]
            $table->string('team_size')->nullable();
            $table->string('storage')->nullable();
            $table->string('support')->nullable();

            // boolean-like features stored as strings or booleans depending on your form
            $table->string('free_trial')->nullable();
            $table->string('setup_time')->nullable();
            $table->string('api_access')->nullable();
            $table->string('integration')->nullable();

            $table->json('faqs')->nullable(); // [{"question":"..","answer":".."}]
            $table->string('compare')->nullable();
            $table->string('feature_competitions')->nullable();
            $table->string('product_link')->nullable();

            $table->timestamps();
            $table->softDeletes(); // optional: if you want soft deletes
        });
    }

    public function down()
    {
        Schema::dropIfExists('developer_products');
    }
}
