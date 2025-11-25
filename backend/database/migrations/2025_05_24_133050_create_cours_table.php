<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id('idCours');
            $table->enum('type', ['presentiel','en ligne']);
            $table->unsignedBigInteger('idMatiere');
            $table->unsignedBigInteger('idEnseignant');
            $table->foreign('idMatiere')->references('idMatiere')->on('matieres')->onDelete('cascade');
            $table->foreign('idEnseignant')->references('id')->on('enseignants')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::table('cours', function (Blueprint $table) {
        $table->dropForeign(['idEnseignant']);
    });
        Schema::dropIfExists('cours');
    }
};