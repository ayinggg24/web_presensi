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
    Schema::table('user_permissions', function (Blueprint $table) {
        $table->unsignedBigInteger('admin_group_id')->nullable()->after('user_id');
        $table->foreign('admin_group_id')->references('id')->on('admin_groups')->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('user_permissions', function (Blueprint $table) {
        $table->dropForeign(['admin_group_id']);
        $table->dropColumn('admin_group_id');
    });
}
};
