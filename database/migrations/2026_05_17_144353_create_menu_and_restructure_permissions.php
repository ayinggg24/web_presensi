<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel menu_groups
        Schema::create('menu_groups', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // Buat tabel menu_forms
        Schema::create('menu_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_group_id')->constrained('menu_groups')->onDelete('cascade');
            $table->string('nama_form');
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });

        // Hapus tabel permissions lama dan buat ulang
        Schema::drop('permissions');
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->foreignId('menu_form_id')->constrained('menu_forms')->onDelete('cascade');
            $table->boolean('akses')->default(false);
            $table->boolean('tambah')->default(false);
            $table->boolean('edit')->default(false);
            $table->boolean('hapus')->default(false);
            $table->boolean('view')->default(false);
            $table->boolean('export')->default(false);
            $table->boolean('cetak')->default(false);
            $table->boolean('stop')->default(false);
            $table->boolean('reopen')->default(false);
            $table->timestamps();

            $table->unique(['role', 'menu_form_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('menu_forms');
        Schema::dropIfExists('menu_groups');
    }
};
