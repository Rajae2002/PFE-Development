<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->date('date');
            $table->timestamps();

            $table->unique(['ip', 'date'], 'visitor_logs_ip_date_unique');
            $table->index('date', 'visitor_logs_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
