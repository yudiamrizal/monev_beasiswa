<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('periodeakademik', function (Blueprint $table) {
            $table->id('idperiode');
            $table->string('kodeperiode')->unique();
            $table->year('tahunperiode');
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodeakademik');
    }
};

