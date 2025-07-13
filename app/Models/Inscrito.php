<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscrito extends Model
{
    protected $table='inscritos';

    protected $fillable=[
        'interesado_id',
        'ubigeo',
        'sexo',
        'fecha_nac',
        'estado_civil',
        'correo',
        'programas_id',
        'menciones_id',
        'modalidad',
        'fecha',
        'mencion_bachiller',
        'ano_bachiller',
        'universidad',
        'sede',
        'titulo',
        'mencion_titulo',
        'nivel',
        'especialidad',
        'institucion_labora',
        'condicion',
        'habilidades_diferentes',
        'tiempo_estudios',
        'ln_pais',
        'ln_departamento',
        'ln_provincia',
        'ln_distrito',
        'lr_pais',
        'lr_departamento',
        'lr_provincia',
        'lr_distrito',
        'lr_direccion',
        'doc_dni',
        'doc_foto',
        'doc_dec_jur',
        'doc_dec_jur_modalidad',
        'doc_dec_jur_compromiso',
        'doc_certificado',
        'doc_bachiller',
        'doc_sunedu_bachiller',
        'doc_titulo',
        'doc_sunedu_titulo',
        'pv_observacion',
        'rev_v_observacion',
        'pv_estado',
        'rev_v_estado',
        'a_venta',
        'a_postventa',
        'periodo_id',
        'rindio_examen',
        'fecha_examen',
        'puntaje',
        'horario',
        'indiscapacidad',
        'documento',
        'constancia_ingreso',
        'credenciales'
    ];

    public function interesado()
    {
        return $this->belongsTo(Interesado::class, 'interesado_id');
    }

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'programas_id');
    }

    public function mencion()
    {
        return $this->belongsTo(Mencion::class, 'menciones_id');
    }

    // Relaci¨®n uno a uno con Usuario (asesor venta)
    public function asesorVenta()
    {
        return $this->belongsTo(User::class, 'a_venta');
    }

    // Relaci¨®n uno a uno con Usuario (asesor postventa)
    public function asesorPostVenta()
    {
        return $this->belongsTo(User::class, 'a_postventa');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function periodoEvento()
    {
        return $this->belongsTo(PeriodoEvento::class, 'fecha_examen');
    }

    public function alumno()
    {
        return $this->hasOne(Alumno::class);
    }
    }

