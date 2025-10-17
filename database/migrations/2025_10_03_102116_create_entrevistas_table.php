<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrevistas', function (Blueprint $table) {
            $table->id();
            // Foreign Keys
            $table->foreignId('postulacion_id')->constrained('postulacions')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios'); // Evaluator/Responsible

            $table->timestamp('fecha'); 
            $table->string('resultado')->nullable();
            $table->text('comentarios')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrevistas');
    }
};
