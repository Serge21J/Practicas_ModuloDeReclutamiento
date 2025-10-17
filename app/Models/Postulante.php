<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;

class Postulante extends Model
{
 //   use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'apellido',
        'dni',
        'email',
        'telefono',
        'direccion',
        'fecha_nacimiento',
        'estado',
    ];

    //Relaciones
    public function postulaciones()
    {
        // Un Postulante puede tener muchas Postulaciones
        return $this->hasMany(Postulacion::class);
    }

    public function documentos()
    {
        return $this->hasMany(DocumentoPostulante::class);
    }
}