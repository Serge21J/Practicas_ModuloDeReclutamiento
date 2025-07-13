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
        Schema::create('llamadas', function (Blueprint $table) {
            $table->id();
            
            // Puede ser 'DINTERNA', 'INTERESADO', 'INSCRITO'
            $table->enum('fase', ['DINTERNA', 'INTERESADO', 'INSCRITO']);

            // La relación polimórfica
            $table->unsignedBigInteger('registro_id');
            $table->string('registro_type'); // nombre del modelo relacionado (ej: App\Models\DataInternaRegistro)

            // Fecha/hora automática
            $table->datetime('fecha_contacto');

            // Estado de llamada
            $table->string('estado');

            // Audio (ruta del archivo)
            $table->string('audio')->nullable();

            $table->string('audio_path')->nullable(); // Ruta del archivo de audio en el sistema de archivos

            $table->text('observaciones')->nullable(); // Observaciones adicionales
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('llamadas');
    }
};
