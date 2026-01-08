<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('statussemester', function (Blueprint $table) {
            $table->id('idsemester');

            // Relasi ke periode akademik
            $table->unsignedBigInteger('idperiode');

            // Relasi ke mahasiswa
            $table->string('nim', 20);

            // Status beasiswa
            $table->enum('statusbeasiswa', [
                'aktif',
                'nonaktif',
                'dicabut',
                'selesai'
            ])->default('aktif');

            $table->timestamps();

            // FOREIGN KEY
            $table->foreign('idperiode')
                ->references('idperiode')
                ->on('periodeakademik')
                ->cascadeOnDelete();

            $table->foreign('nim')
                ->references('nim')
                ->on('mahasiswas')
                ->cascadeOnDelete();

            // Cegah data ganda
            $table->unique(['idperiode', 'nim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statussemester');
    }
};

