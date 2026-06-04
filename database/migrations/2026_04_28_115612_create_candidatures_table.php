<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('filiere_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->enum('statut', [
                'en_attente',
                'acceptee',
                'refusee'
            ])->default('en_attente');

            $table->text('message')->nullable();

            $table->timestamp('date_candidature')
                  ->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};