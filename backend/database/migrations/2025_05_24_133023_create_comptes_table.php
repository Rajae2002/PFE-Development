<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('comptes', function (Blueprint $table) {
            $table->id();
            $table->string('email', 100)->unique();
            $table->string('motDePass');
            $table->string('role', 50);
            $table->unsignedBigInteger('personne_id')->unique();
            $table->unsignedBigInteger('moodle_id')->nullable()->unique();
            $table->foreign('personne_id')->references('id')->on('personnes')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};

