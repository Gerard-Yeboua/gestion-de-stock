<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 200);
            $table->string('code_barre', 50)->unique()->nullable();
            $table->text('description')->nullable();
            $table->decimal('prix_achat', 10, 2);
            $table->decimal('prix_vente', 10, 2);
            $table->integer('stock_actuel')->default(0);
            $table->integer('stock_minimum')->default(10);
            $table->string('unite', 20)->default('pièce');
            $table->string('image')->nullable();
            $table->timestamps();

            $table->index('code_barre');
            $table->index('stock_actuel');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
};
