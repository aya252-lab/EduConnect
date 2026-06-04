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
        
        // T-akkdi beli had s-miya hiya 'nom_filiere' bhal l-Seeder u l-Model
        $table->string('nom_filiere'); 
        
        $table->text('description')->nullable();
        $table->integer('duree_etudes')->nullable();

        // Had l-colonne khassha t-koun m-ktouba MRRA WHDA ghir hna:
        $table->foreignId('ecole_id')->constrained()->onDelete('cascade');
        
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