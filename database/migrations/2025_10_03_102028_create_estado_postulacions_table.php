<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estado_postulacions', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // E.g., Postulado, Evaluando, Aprobado (RF07)
            $table->string('descripcion')->nullable();
            $table->tinyInteger('estado')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estado_postulacions');
    }
};
