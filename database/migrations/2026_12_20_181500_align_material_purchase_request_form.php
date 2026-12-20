<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('material_purchase_request', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
            $table->enum('status', ['processing', 'pending', 'completed', 'canceled'])
                ->default('processing')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('material_purchase_request', function (Blueprint $table) {
            $table->enum('status', ['processing', 'completed', 'canceled'])
                ->default('processing')
                ->change();
            $table->string('image')->nullable(false)->change();
        });
    }
};
