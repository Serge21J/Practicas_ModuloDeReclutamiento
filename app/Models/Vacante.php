<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacante extends Model
{
    use HasFactory;

    protected $fillable = [
        'cargo',
        'descripcion',
        'requisitos',
        'fecha_publicacion',
        'fecha_cierre',
        'estado',
        'cantidad_vacantes',
        'vacantes_ocupadas',
    ];

    public function scopeDisponibles($query)
    {
        return $query
            ->where('estado', 1)
            ->whereColumn('vacantes_ocupadas', '<', 'cantidad_vacantes');
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}
