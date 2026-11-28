<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_tree_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->cascadeOnDelete();
            $table->string('name'); // Nama layout (misal: "Layout Lebar")
            $table->json('positions')->nullable(); // Kolom JSON penyimpan angka koordinat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_tree_templates');
    }
};
