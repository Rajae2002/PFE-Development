<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packs', function (Blueprint $table) {
            $table->id('idPack');
            $table->string('titre', 100);
            $table->text('description');
            $table->decimal('prix',8, 2);
            $table->string('mode', 50);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('packs');
    }
};
