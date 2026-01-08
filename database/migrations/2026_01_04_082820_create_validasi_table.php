<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('validasi', function (Blueprint $table) {
            $table->id('idvalidasi');

            $table->unsignedBigInteger('idmonitoring');
            $table->string('nim', 20);

            $table->string('dokumen')->nullable();
            $table->enum('status', ['pending', 'valid', 'tidak_valid'])
                  ->default('pending');
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Foreign Key
            $table->foreign('idmonitoring')
                ->references('idmonitoring')
                ->on('monitoring')
                ->onDelete('cascade');

            $table->foreign('nim')
                ->references('nim')
                ->on('mahasiswas')
                ->onDelete('cascade');

            // Cegah mahasiswa dobel dalam 1 monitoring
            $table->unique(['idmonitoring', 'nim']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validasi');
    }
};
