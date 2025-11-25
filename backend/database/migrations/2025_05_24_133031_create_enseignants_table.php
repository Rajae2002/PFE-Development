<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('enseignants', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->date('dateRecrute');
            $table->string('specialiste', 100);
            $table->foreign('id')->references('id')->on('personnes')->onDelete('cascade');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('enseignants');
    }
};
