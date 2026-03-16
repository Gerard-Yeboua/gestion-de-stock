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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->enum('type_mouvement', ['entree', 'sortie', 'ajustement']);
            $table->integer('quantite_avant');
            $table->integer('quantite_apres');
            $table->integer('quantite_mouvement');
            $table->string('reference', 50)->nullable();
            $table->text('motif')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('product_id');
            $table->index('user_id');
            $table->index('type_mouvement');
            $table->index('reference');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
