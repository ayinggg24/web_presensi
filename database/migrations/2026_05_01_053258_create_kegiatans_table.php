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
    Schema::create('kegiatans', function (Blueprint $table) {
        $table->id();
        $table->string('no_reg');
        $table->string('agenda');
        $table->date('tanggal');
        $table->time('jam');
        $table->string('link')->nullable();
        $table->string('token');
        $table->enum('status', ['active','nonactive'])->default('active');
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
