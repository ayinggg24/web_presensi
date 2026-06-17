<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_permissions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('menu_form_id');

            $table->boolean('akses')->default(0);
            $table->boolean('tambah')->default(0);
            $table->boolean('edit')->default(0);
            $table->boolean('hapus')->default(0);
            $table->boolean('view')->default(0);
            $table->boolean('export')->default(0);
            $table->boolean('cetak')->default(0);
            $table->boolean('stop')->default(0);
            $table->boolean('reopen')->default(0);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('menu_form_id')
                ->references('id')
                ->on('menu_forms')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_permissions');
    }
};
