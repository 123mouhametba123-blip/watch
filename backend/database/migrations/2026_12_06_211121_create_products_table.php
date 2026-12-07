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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('categorie')->index();
            $table->string('marque');
            $table->string('genre')->nullable();
            $table->unsignedInteger('prix')->index();
            $table->string('materiau');
            $table->string('bracelet');
            $table->unsignedSmallInteger('diametre');
            $table->string('mouvement');
            $table->unsignedSmallInteger('etancheite');
            $table->string('verre');
            $table->string('garantie');
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('nouveau')->default(false)->index();
            $table->json('couleurs');
            $table->text('description');
            $table->string('image');
            $table->json('images');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
