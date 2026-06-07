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
        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('nom_filiere'); // Ex: Développement Digital, Marketing, etc.
            $table->text('description')->nullable();
            $table->integer('duree_etudes'); // Nombre d'années (ex: 2 ou 3)
            
            // La Clé Étrangère : lie la filière à l'id d'une école
            $table->foreignId('ecole_id')->constrained('ecoles')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filieres');
    }
};