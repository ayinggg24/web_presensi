<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::drop('permissions');

    Schema::create('permissions', function (Blueprint $table) {
        $table->id();
        $table->string('role');
        $table->unsignedBigInteger('menu_form_id');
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

        $table->unique(['role', 'menu_form_id']); // ✅ mencegah duplikat
        $table->foreign('menu_form_id')->references('id')->on('menu_forms')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('permissions');
}
};
