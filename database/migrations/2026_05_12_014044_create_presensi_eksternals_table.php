<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('presensi_eksternals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kegiatan_id')->constrained()->onDelete('cascade');
        $table->string('nama_instansi');
        $table->string('nama');
        $table->string('jabatan');
        $table->string('divisi');
        $table->timestamp('waktu_absen')->useCurrent();
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('presensi_eksternals');
}
};
