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
    Schema::create('mahasiswas', function (Blueprint $table) {
        $table->id();

        $table->string('nim')->unique();
        $table->string('nama');
        $table->string('prodi');
        $table->enum('jeniskelamin', ['Laki-laki', 'Perempuan']);
        $table->string('nik')->nullable();
        $table->string('agama');
        $table->string('tempatlahir');
        $table->date('tanggallahir');
        $table->text('alamat');
        $table->string('nohp');
        $table->string('email')->unique();
        $table->string('foto')->nullable();

        $table->string('namaayah');
        $table->string('pekerjaanayah');
        $table->string('penghasilanayah');

        $table->string('namaibu');
        $table->string('pekerjaanibu');
        $table->string('penghasilanibu');

        $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
