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
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('sous_total')->nullable()->after('total');
            $table->unsignedBigInteger('remise')->default(0)->after('sous_total');
            $table->unsignedBigInteger('frais_livraison')->default(0)->after('remise');
            $table->string('code_promo', 50)->nullable()->after('frais_livraison');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['sous_total', 'remise', 'frais_livraison', 'code_promo']);
        });
    }
};
