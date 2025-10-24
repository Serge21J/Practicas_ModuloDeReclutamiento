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
        'cantidad_vacantes',   // ✅ Agregar
        'vacantes_ocupadas',   // ✅ Agregar
    ];

    // 🔍 Scope: Vacantes disponibles (no llenas)
    public function scopeDisponibles($query)
    {
        return $query
            ->where('estado', 1)
            ->whereColumn('vacantes_ocupadas', '<', 'cantidad_vacantes');
    }

    // 🔍 Scope: Solo activas
    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    // 🤝 Relación con Postulaciones
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}
