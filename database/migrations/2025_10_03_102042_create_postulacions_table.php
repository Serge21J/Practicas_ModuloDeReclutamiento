<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulacions', function (Blueprint $table) {
            $table->id();
            // Foreign Keys
            $table->foreignId('postulante_id')->constrained('postulantes');
            $table->foreignId('vacante_id')->constrained('vacantes');
            $table->foreignId('estado_postulacion_id')->constrained('estado_postulacions');
            $table->foreignId('fuente_id')->constrained('fuentes_reclutamientos');
            $table->foreignId('usuario_id')->constrained('usuarios'); // FK a la tabla 'users' (RF19)

            $table->date('fecha_postulacion'); // RF08
            $table->text('observaciones')->nullable(); // RF08
            $table->timestamps();

            $table->unique(['postulante_id', 'vacante_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulacions');
    }
};
