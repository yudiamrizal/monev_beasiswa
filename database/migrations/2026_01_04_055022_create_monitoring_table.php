<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('monitoring', function (Blueprint $table) {
        $table->id('idmonitoring');
        $table->string('kodemonitoring');
        $table->string('kodeperiode');
        $table->date('tanggalmulai');
        $table->date('tanggalselesai');
        $table->time('jammulai');
        $table->time('jamselesai');
        $table->text('keterangan')->nullable();
        $table->timestamps();

        $table->foreign('kodemonitoring')
              ->references('kodekegiatan')
              ->on('kegiatan')
              ->cascadeOnDelete();

        $table->foreign('kodeperiode')
              ->references('kodeperiode')
              ->on('periodeakademik')
              ->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monitoring');
    }
};
