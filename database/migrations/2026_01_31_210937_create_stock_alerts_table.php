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
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->enum('type_alerte', ['rupture', 'stock_minimum', 'expiration']);
            $table->text('message');
            $table->boolean('resolu')->default(false);
            $table->timestamp('date_resolution')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('product_id');
            $table->index('type_alerte');
            $table->index('resolu');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_alerts');
    }
};
