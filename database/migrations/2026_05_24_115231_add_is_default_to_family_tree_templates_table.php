<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('family_tree_templates', function (Blueprint $table) {
            // Tambahkan kolom boolean, bawaannya false (0)
            $table->boolean('is_default')->default(false)->after('positions');
        });
    }

    public function down(): void
    {
        Schema::table('family_tree_templates', function (Blueprint $table) {
            $table->dropColumn('is_default');
        });
    }
};
