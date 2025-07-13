<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    //
    protected $table='programas';

    protected $fillable=[
        'nombre',
        'duracion',
        'nro_semestres',
        'institucion_id',
        'estado',
    ];

    public function institucion()
    {
        return $this->belongsTo(Institucion::class, 'institucion_id');
    }
}
