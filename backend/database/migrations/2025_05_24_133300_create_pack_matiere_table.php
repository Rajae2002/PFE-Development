<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pack_matiere', function (Blueprint $table) {
            $table->unsignedBigInteger('idPack');
            $table->unsignedBigInteger('idMatiere');
            $table->primary(['idPack','idMatiere']);
            $table->foreign('idPack')->references('idPack')->on('packs')->onDelete('cascade');
            $table->foreign('idMatiere')->references('idMatiere')->on('matieres')->onDelete('cascade');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pack_matiere');
    }
};

