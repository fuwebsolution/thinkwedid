<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('developer_products', function (Blueprint $table) {
            $table->tinyInteger('status')->default(0)->after('deleted_at'); 
            // 0 = pending, 1 = approved
        });
    }

    public function down(): void
    {
        Schema::table('developer_products', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
