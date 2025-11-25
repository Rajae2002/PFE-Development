<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notification_personne', function (Blueprint $table) {
            $table->unsignedBigInteger('idNotif');
            $table->unsignedBigInteger('idPersonne');
            $table->primary(['idNotif','idPersonne']);
            $table->foreign('idNotif')->references('idNotif')->on('notifications')->onDelete('cascade');
            $table->foreign('idPersonne')->references('id')->on('personnes')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_personne');
    }
};
