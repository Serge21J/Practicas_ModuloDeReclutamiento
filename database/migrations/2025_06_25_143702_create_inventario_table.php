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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->integer('cantidad');
            $table->string('clasificacion');
            $table->text('descripcion')->nullable();
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('serie')->nullable();
            $table->string('color')->nullable();
            $table->string('estado')->nullable();
            $table->string('area')->nullable();
            $table->string('piso')->nullable();
            $table->string('vida_util')->nullable();
            $table->string('codigo_barras')->nullable(); // Este campo guardará el valor o la ruta
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventarios');
    }
};
