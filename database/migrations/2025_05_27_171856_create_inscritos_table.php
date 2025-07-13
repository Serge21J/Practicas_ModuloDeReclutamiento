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
        Schema::create('inscritos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periodo_id')->constrained();

            // Datos personales
            $table->foreignId('interesado_id')->constrained();
            $table->string('ubigeo');
            $table->enum('sexo', ['M', 'F']);
            $table->date('fecha_nac');
            $table->string('estado_civil');
            $table->string('correo');

            // Información académica previa
            $table->string('mencion_bachiller')->nullable();
            $table->year('ano_bachiller')->nullable();
            $table->string('universidad')->nullable();
            $table->string('titulo')->nullable();
            $table->string('mencion_titulo')->nullable();
            $table->string('nivel')->nullable();
            $table->string('especialidad')->nullable();
            $table->string('institucion_labora')->nullable();
            $table->string('condicion')->nullable();

            // Lugar de nacimiento
            $table->string('ln_pais');
            $table->string('ln_departamento');
            $table->string('ln_provincia');
            $table->string('ln_distrito');

            // Lugar de residencia
            $table->string('lr_pais');
            $table->string('lr_departamento');
            $table->string('lr_provincia');
            $table->string('lr_distrito');
            $table->text('lr_direccion');

            // Programa académico
            $table->foreignId('programas_id')->constrained();
            $table->foreignId('menciones_id')->constrained();
            $table->boolean('habilidades_diferentes');
            $table->string('tiempo_estudios')->nullable();
            $table->string('indiscapacidad')->nullable();
            $table->string('documento')->nullable();
            $table->string('modalidad');
            $table->date('fecha_admision');

            // Proceso de inscripción
            $table->foreignId('a_venta')->constrained('users');
            $table->foreignId('a_postventa')->nullable()->constrained('users');
            $table->string('sede');
            $table->string('ins_medio');
            $table->string('ins_entidad');
            $table->date('ins_fecha');
            $table->string('ins_noper');
            $table->decimal('ins_monto', 10, 2);
            $table->string('ins_voucher');
            $table->text('ins_observacion');

            // Proceso de matricula
            $table->string('mat_medio');
            $table->string('mat_entidad');
            $table->date('mat_fecha');
            $table->string('mat_noper');
            $table->decimal('mat_monto', 10, 2);
            $table->string('mat_voucher');
            $table->text('mat_observacion');

            // Observación y estado prevalidación
            $table->text('pv_observacion')->nullable();
            $table->string('pv_estado')->nullable();

            //Horario
            $table->string('horario')->nullable();;

            // Archivos y enlaces
            $table->string('doc_voucher');
            $table->string('doc_dni');
            $table->string('doc_foto')->nullable();
            $table->string('doc_dec_jur');
            $table->string('doc_dec_jur_modalidad');
            $table->string('doc_certificado')->nullable();
            $table->string('doc_bachiller')->nullable();
            $table->string('doc_sunedu_bachiller')->nullable();
            $table->string('doc_titulo')->nullable();
            $table->string('doc_sunedu_titulo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscritos');
    }
};
