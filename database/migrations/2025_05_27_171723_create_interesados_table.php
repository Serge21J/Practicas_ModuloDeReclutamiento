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
        Schema::create('interesados', function (Blueprint $table) {
            $table->id();
            $table->string('nombres')->nullable();
            $table->string('apellidos')->nullable();
            $table->string('dni')->nullable();
            $table->string('celular');
            $table->string('nro_referencia')->nullable();
            $table->foreignId('programa_id')->nullable()->constrained('programas');
            $table->foreignId('mencion_id')->nullable()->constrained('menciones');
            $table->foreignId('periodo_id')->nullable()->constrained('periodos');
            $table->foreignId('institucion_id')->nullable()->constrained('instituciones');
            $table->string('sede');
            $table->foreignId('a_venta')->nullable()->constrained('users');
            $table->date('fecha');
            $table->string('leyenda');
            $table->string('region')->nullable();
            $table->text('provincia')->nullable();
            $table->text('observacion')->nullable();
            $table->json('historial')->nullable();
            $table->boolean('estado')->default(true);
            $table->boolean('liberado_manual')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interesados');
    }
};
