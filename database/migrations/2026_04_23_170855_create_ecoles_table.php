<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ecoles', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); 
            $table->text('description')->nullable();
            $table->string('ville');
            $table->string('pays')->default('USA'); 
            $table->string('image')->nullable(); 
            
            // Hadu huma li kanti nassiya u l-Seeder kiy-htajhom:
            $table->decimal('frais_scolarite', 10, 2)->nullable();
            $table->integer('taux_admission')->nullable();
            $table->integer('nb_etudiants')->nullable();
            $table->string('site_web')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecoles');
    }
};