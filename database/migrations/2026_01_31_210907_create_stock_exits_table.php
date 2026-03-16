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
        Schema::create('stock_exits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('numero_facture', 50)->unique();
            $table->date('date_sortie');
            $table->enum('type_sortie', ['vente', 'perte', 'retour', 'don'])->default('vente');
            $table->decimal('montant_total', 12, 2)->default(0);
            $table->enum('statut', ['en_attente', 'valide', 'annule'])->default('valide');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('user_id');
            $table->index('numero_facture');
            $table->index('date_sortie');
            $table->index('type_sortie');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_exits');
    }
};
