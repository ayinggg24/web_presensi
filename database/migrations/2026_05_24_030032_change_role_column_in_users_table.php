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
    Schema::connection('mysql_induk')->table('users', function (Blueprint $table) {
        $table->string('role')->default('user')->change(); // ✅ ubah ENUM jadi string
    });
}

public function down(): void
{
    Schema::connection('mysql_induk')->table('users', function (Blueprint $table) {
        $table->enum('role', ['superadmin', 'admin', 'user'])->default('user')->change();
    });
}
};
