<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->string('genre')->nullable()->after('filiere_id');
            $table->date('date_naissance')->nullable()->after('genre');
            $table->string('nationalite')->nullable()->after('date_naissance');
            $table->string('passeport_numero')->nullable()->after('nationalite');
            $table->string('dernier_diplome')->nullable()->after('niveau_etudes');
            $table->string('date_debut')->nullable()->after('dernier_diplome');
            $table->string('etablissement_origine')->nullable()->after('date_debut');
            $table->decimal('moyenne_generale', 5, 2)->nullable()->after('etablissement_origine');
            $table->string('test_langue')->nullable()->after('message');
            $table->string('score_langue')->nullable()->after('test_langue');
            $table->string('source_financement')->nullable()->after('score_langue');
            $table->string('budget_annuel')->nullable()->after('source_financement');
            $table->string('besoin_bourse')->nullable()->after('budget_annuel');
        });
    }

    public function down(): void
    {
        Schema::table('candidatures', function (Blueprint $table) {
            $table->dropColumn([
                'genre', 'date_naissance', 'nationalite', 'passeport_numero',
                'dernier_diplome', 'date_debut', 'etablissement_origine',
                'moyenne_generale', 'test_langue', 'score_langue',
                'source_financement', 'budget_annuel', 'besoin_bourse',
            ]);
        });
    }
};