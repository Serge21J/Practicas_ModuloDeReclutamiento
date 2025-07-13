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
        Schema::create('programas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            // $table->string('duracion'); // puedes cambiar a int si deseas guardar solo números
            // $table->unsignedTinyInteger('nro_semestres');
            $table->boolean('estado')->default(true); // true = activo, false = inactivo
            $table->timestamps();
            $table->foreignId('institucion_id')->constrained('instituciones');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programas');
    }
};
