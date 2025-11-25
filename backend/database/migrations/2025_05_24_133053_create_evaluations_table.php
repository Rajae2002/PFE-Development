<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->unsignedBigInteger('idApprenant');
            $table->unsignedBigInteger('idCours');
            $table->unsignedBigInteger('idEnseignant');
            $table->integer('note');
            $table->text('remarque');
            $table->date('dateEvaluation');
            $table->primary(['idApprenant','idCours','idEnseignant']);
            $table->foreign('idApprenant')->references('id')->on('apprenants')->onDelete('cascade');
            $table->foreign('idCours')->references('idCours')->on('cours')->onDelete('cascade');
            $table->foreign('idEnseignant')->references('id')->on('enseignants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
