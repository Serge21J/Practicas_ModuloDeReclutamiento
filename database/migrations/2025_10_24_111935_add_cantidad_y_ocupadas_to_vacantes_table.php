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
        Schema::table('vacantes', function (Blueprint $table) {
            $table->unsignedInteger('cantidad_vacantes')->default(1)->after('descripcion');
            $table->unsignedInteger('vacantes_ocupadas')->default(0)->after('cantidad_vacantes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('vacantes', function (Blueprint $table) {
            $table->dropColumn(['cantidad_vacantes', 'vacantes_ocupadas']);
        });
    }
};
