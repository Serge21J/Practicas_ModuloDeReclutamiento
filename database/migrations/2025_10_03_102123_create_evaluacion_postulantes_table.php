<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluacion_postulantes', function (Blueprint $table) {
            $table->id();
            // Foreign Keys
            $table->foreignId('postulacion_id')->constrained('postulacions')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios'); // Evaluator/Responsible (RF20)

            $table->date('fecha'); // RF14
            $table->string('tipo'); // E.g., Técnica, Psicológica (RF13)
            $table->decimal('puntaje', 5, 2)->nullable(); // RF14
            $table->text('comentarios')->nullable(); // RF14
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluacion_postulantes');
    }
};
