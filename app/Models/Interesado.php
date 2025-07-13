<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interesado extends Model
{
    protected $table='interesados';

    protected $fillable=[
        'nombres',
        'apellidos',
        'dni',
        'celular',
        'nro_referencia',
        'programa_id',
        'mencion_id',
        'periodo_id',
        'institucion_id',
        'sede',
        'a_venta',
        'fecha',
        'leyenda',
        'provincia',
        'region',
        'observacion',
        'historial',
        'liberado_manual',
        'estado'
    ];

  


    protected $casts = [
        'fecha' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'historial' => 'array',
    ];


    public function programa()
    {
        return $this->belongsTo(Programa::class, 'programa_id');
    }

    // Relación uno a uno con Mención
    public function mencion()
    {
        return $this->belongsTo(Mencion::class, 'mencion_id');
    }

    // Relación uno a uno con Usuario (asesor)
    public function asesorVenta()
    {
        return $this->belongsTo(User::class, 'a_venta');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function institucion()
    {
        return $this->belongsTo(Institucion::class, 'institucion_id');
    }

}
