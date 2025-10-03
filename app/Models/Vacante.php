<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vacante extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'cargo',
        'descripcion',
        'requisitos',
        'fecha_publicacion',
        'fecha_cierre',
        'estado',
    ];

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class);
    }
}