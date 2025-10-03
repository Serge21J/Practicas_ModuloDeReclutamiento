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
            $table->foreignId('usuario_id')->constrained('usuarios'); // Evaluator/Responsible (RF20)

            $table->timestamp('fecha'); // RF11
            $table->string('resultado')->nullable(); // RF11
            $table->text('comentarios')->nullable(); // RF11, RF12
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
