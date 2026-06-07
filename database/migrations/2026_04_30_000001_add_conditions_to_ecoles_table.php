<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            // On ajoute 'conditions' s'il n'existe pas
            if (!Schema::hasColumn('ecoles', 'conditions')) {
                $table->text('conditions')->nullable()->after('site_web');
            }

            // On ajoute ENFIN 'nb_etudiants' pour que le Seeder fonctionne
            if (!Schema::hasColumn('ecoles', 'nb_etudiants')) {
                $table->integer('nb_etudiants')->nullable()->after('taux_admission');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ecoles', function (Blueprint $table) {
            $table->dropColumn(['conditions', 'nb_etudiants']);
        });
    }
};