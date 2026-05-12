<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->unsignedInteger('divisi_id')->nullable()->after('divisi');
            $table->unsignedInteger('jabatan_id')->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropColumn(['divisi_id', 'jabatan_id']);
        });
    }
};
