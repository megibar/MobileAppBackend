<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->string('crop', 100);
            $table->string('market', 120);
            $table->string('unit', 30)->default('kg');
            $table->decimal('price_per_unit', 12, 2);
            $table->decimal('quantity_available', 12, 2);
            $table->string('status', 20)->default('approved'); // pending, approved, sold_out
            $table->timestamps();

            $table->index(['crop', 'market', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
