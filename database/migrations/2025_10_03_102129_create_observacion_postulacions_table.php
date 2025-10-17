<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('observacion_postulacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('postulacion_id')->constrained('postulacions')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios'); 

            $table->text('comentario');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('observacion_postulacions');
    }
};
