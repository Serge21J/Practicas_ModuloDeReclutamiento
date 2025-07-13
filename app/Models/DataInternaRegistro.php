<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataInternaRegistro extends Model
{
    protected $table = 'data_interna';

    protected $fillable = [
        'nombres',
        'apellidos',
        'celular',
        'dni',
        'nro_referencia',
        'programa_id',
        'mencion_id',
        'periodo_id',
        'sede',
        'nro_referencia',
        'fecha_recepcion',
        'fecha_compromiso',
        'leyenda',
        'provincia',
        'region',
        'observacion',
        'origen',
        'llamada',
        'mensaje',
        'estado',
        'a_venta',
        'institucion_id'
    ];

    protected $casts = [
        'llamada' => 'boolean',
        'mensaje' => 'boolean',
        'estado' => 'boolean',
        'fecha_recepcion' => 'datetime',
    ];

    // Relaciones
    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }

    public function mencion()
    {
        return $this->belongsTo(Mencion::class);
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }

    public function asesorVenta()
    {
        return $this->belongsTo(User::class, 'a_venta');
    }

    public function institucion()
    {
        return $this->belongsTo(Institucion::class, 'institucion_id');
    }

    public function llamadas()
    {
        return $this->morphMany(Llamada::class, 'registro');
    }

}
