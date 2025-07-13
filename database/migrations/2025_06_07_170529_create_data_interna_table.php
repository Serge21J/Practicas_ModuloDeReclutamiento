<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('data_interna', function (Blueprint $table) {
            $table->id();

            $table->string('nombres')->nullable();
            $table->string('apellidos')->nullable();
            $table->string('celular', 15);
            $table->string('nro_referencia')->nullable();
            $table->string('dni', 15)->nullable();

            $table->unsignedBigInteger('programa_id')->nullable();
            $table->unsignedBigInteger('mencion_id')->nullable();
            $table->unsignedBigInteger('periodo_id')->nullable();
            $table->unsignedBigInteger('a_venta')->nullable();

            $table->string('sede')->nullable();
            $table->dateTime('fecha_recepcion')->nullable();

            $table->string('leyenda')->nullable();
            $table->string('region')->nullable();
            $table->text('provincia')->nullable();

            $table->text('observacion')->nullable();

            $table->string('origen')->nullable();
            $table->boolean('estado')->default(true);

            $table->foreignId('institucion_id')->nullable()->constrained('instituciones');


            $table->timestamps();

            // Claves foráneas
            $table->foreign('programa_id')->references('id')->on('programas')->onDelete('cascade');
            $table->foreign('mencion_id')->references('id')->on('menciones')->onDelete('set null');
            $table->foreign('periodo_id')->references('id')->on('periodos')->onDelete('set null');
            $table->foreign('a_venta')->references('id')->on('users')->onDelete('set null');
            
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_interna');
    }
};
