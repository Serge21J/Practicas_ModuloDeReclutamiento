<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_postulantes', function (Blueprint $table) {
            $table->id();
            // Foreign Keys
            $table->foreignId('postulante_id')->constrained('postulantes');
            $table->foreignId('tipo_documento_postulante_id')->constrained('tipo_documento_postulantes');

            $table->string('archivo'); // File path/name (RF15)
            $table->string('descripcion')->nullable();
            $table->timestamp('fecha_subida')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_postulantes');
    }
};
