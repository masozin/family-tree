<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained()->cascadeOnDelete();
            // Relasi parent-child
            $table->foreignId('parent_id')->nullable()->constrained('persons')->nullOnDelete();
            $table->foreignId('child_id')->nullable()->constrained('persons')->nullOnDelete();
            // Relasi pasangan
            $table->foreignId('person1_id')->nullable()->constrained('persons')->nullOnDelete();
            $table->foreignId('person2_id')->nullable()->constrained('persons')->nullOnDelete();
            $table->enum('type', ['parent_child', 'spouse']);
            $table->date('married_date')->nullable(); // untuk tipe spouse
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('relationships');
    }
};
