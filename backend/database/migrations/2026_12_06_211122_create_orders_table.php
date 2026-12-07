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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('numero')->unique();
            $table->string('nom_client');
            $table->string('telephone');
            $table->string('ville');
            $table->string('adresse');
            $table->string('paiement');
            $table->string('statut')->default('en_attente')->index();
            $table->unsignedBigInteger('total');
            $table->string('devise', 8)->default('FCFA');
            $table->string('reference_paiement')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
