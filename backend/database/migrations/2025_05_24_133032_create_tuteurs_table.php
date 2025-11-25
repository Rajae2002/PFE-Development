<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tuteurs', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('CIN', 50)->unique();
            $table->foreign('id')->references('id')->on('personnes')->onDelete('cascade');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tuteurs');
    }
};

