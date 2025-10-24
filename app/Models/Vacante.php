<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Vacante extends Model
{

    protected $fillable = [
        'cargo',
        'descripcion',
        'requisitos',
        'fecha_publicacion',
        'fecha_cierre',
        'estado',
    ];

    public function scopeActivos($query)
    {
        return $query->where('estado', '1');
    }
    //Relaciones
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}