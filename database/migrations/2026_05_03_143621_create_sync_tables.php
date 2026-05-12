<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel divisis
        if (!Schema::hasTable('divisis')) {
            Schema::create('divisis', function (Blueprint $table) {
                $table->unsignedInteger('id')->primary();
                $table->string('nama_divisi', 100);
                $table->timestamps();
            });
        }

        // Tabel jabatans
        if (!Schema::hasTable('jabatans')) {
            Schema::create('jabatans', function (Blueprint $table) {
                $table->unsignedInteger('id')->primary();
                $table->string('nama_jabatan', 100);
                $table->timestamps();
            });
        }

        // Tabel karyawans (local copy dari db_induk)
        if (!Schema::hasTable('karyawans')) {
            Schema::create('karyawans', function (Blueprint $table) {
                $table->id();
                $table->string('nik', 30)->unique();
                $table->string('nama', 100);
                $table->unsignedInteger('divisi_id')->nullable();
                $table->unsignedInteger('jabatan_id')->nullable();
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->timestamps();

                $table->foreign('divisi_id')->references('id')->on('divisis')->nullOnDelete();
                $table->foreign('jabatan_id')->references('id')->on('jabatans')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawans');
        Schema::dropIfExists('jabatans');
        Schema::dropIfExists('divisis');
    }
};
