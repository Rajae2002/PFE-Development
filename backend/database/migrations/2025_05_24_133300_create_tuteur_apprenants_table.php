<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {

        Schema::create('tuteur_apprenant', function (Blueprint $table) {
            // Foreign keys to the parent tables
            $table->unsignedBigInteger('tuteur_id');
            $table->unsignedBigInteger('apprenant_id');

            // Composite primary key
            $table->primary(['tuteur_id', 'apprenant_id']);

            // Define the constraints
            $table->foreign('tuteur_id')
                  ->references('id')->on('tuteurs')
                  ->onDelete('cascade');

            $table->foreign('apprenant_id')
                  ->references('id')->on('apprenants')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tuteur_apprenant');
    }
};
