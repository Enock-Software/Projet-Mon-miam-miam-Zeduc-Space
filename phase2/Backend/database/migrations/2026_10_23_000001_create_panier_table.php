<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panier', function (Blueprint $table) {
            $table->integer('id_utilisateur');
            $table->integer('id_plat');
            $table->unsignedTinyInteger('quantite')->default(1);
            $table->primary(['id_utilisateur', 'id_plat']);
            $table->foreign('id_utilisateur')
                ->references('id_utilisateur')
                ->on('utilisateur')
                ->cascadeOnDelete();
            $table->foreign('id_plat')
                ->references('id_plat')
                ->on('plat')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panier');
    }
};
