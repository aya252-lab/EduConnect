<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('ecoles', function (Blueprint $table) {
        $table->integer('nb_diplomes')->nullable()->after('nb_etudiants');
    });
}

public function down()
{
    Schema::table('ecoles', function (Blueprint $table) {
        $table->dropColumn('nb_diplomes');
    });
}
};
