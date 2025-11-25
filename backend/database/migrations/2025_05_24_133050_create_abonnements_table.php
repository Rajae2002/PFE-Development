<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('abonnements', function (Blueprint $table) {
            $table->unsignedBigInteger('apprenant_id');
            $table->unsignedBigInteger('pack_id');
            $table->unsignedBigInteger('paiement_id');
            $table->date('dateDebut');
            $table->string('statut', 50);
            $table->date('dateDernierPaiement');
            $table->primary(['apprenant_id','pack_id','paiement_id']);
            $table->foreign('apprenant_id')->references('id')->on('apprenants')->onDelete('cascade');
            $table->foreign('pack_id')->references('idPack')->on('packs')->onDelete('cascade');
            $table->foreign('paiement_id')->references('idPaiement')->on('paiements')->onDelete('cascade');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('abonnements');
    }
};
