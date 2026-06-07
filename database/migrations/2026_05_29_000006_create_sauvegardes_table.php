<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sauvegardes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('filiere_id')->constrained()->onDelete('cascade');
            $table->unique(['user_id', 'filiere_id']); // Pas de doublon
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sauvegardes');
    }
};