<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluacion_postulantes', function (Blueprint $table) {
            $table->string('puntaje', 50)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('evaluacion_postulantes', function (Blueprint $table) {
            $table->decimal('puntaje', 5, 2)->nullable()->change();
        });
    }
};
