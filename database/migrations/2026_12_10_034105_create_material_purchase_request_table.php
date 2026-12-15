<?php

use App\Models\User;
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
        Schema::create('material_purchase_request', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignIdFor(User::class, 'requester')
                ->constrained()
                ->cascadeOnDelete();
            $table->integer('quantity');
            $table->string('unit');
            $table->string('description');
            $table->enum('status', ['processing', 'completed', 'canceled'])
                ->default('processing');
            $table->string('image');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('material_purchase_request');
    }
};
