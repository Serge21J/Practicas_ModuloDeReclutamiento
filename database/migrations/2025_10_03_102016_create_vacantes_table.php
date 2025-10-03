<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacantes', function (Blueprint $table) {
            $table->id();
            $table->string('cargo');
            $table->text('descripcion')->nullable();
            $table->text('requisitos')->nullable();
            $table->date('fecha_publicacion');
            $table->date('fecha_cierre')->nullable();
            $table->tinyInteger('estado')->default(1); // 1: Activa, 2: Cerrada, 3: Cancelada (RF03)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacantes');
    }
};
