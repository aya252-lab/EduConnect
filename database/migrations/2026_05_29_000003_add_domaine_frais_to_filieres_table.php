<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('filieres', function (Blueprint $table) {
            if (!Schema::hasColumn('filieres', 'domaine')) {
                $table->string('domaine')->nullable()->after('description');
            }
            if (!Schema::hasColumn('filieres', 'frais_scolarite')) {
                $table->decimal('frais_scolarite', 10, 2)->nullable()->after('domaine');
            }
        });
    }

    public function down(): void
    {
        Schema::table('filieres', function (Blueprint $table) {
            $table->dropColumn(['domaine', 'frais_scolarite']);
        });
    }
};