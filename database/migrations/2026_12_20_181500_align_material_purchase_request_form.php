<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_purchase_request', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
        });

        DB::statement("ALTER TABLE material_purchase_request MODIFY status ENUM('processing', 'pending', 'completed', 'canceled') NOT NULL DEFAULT 'processing'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE material_purchase_request MODIFY status ENUM('processing', 'completed', 'canceled') NOT NULL DEFAULT 'processing'");

        Schema::table('material_purchase_request', function (Blueprint $table) {
            $table->string('image')->nullable(false)->change();
        });
    }
};
