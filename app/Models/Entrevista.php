<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entrevista extends Model
{
    use HasFactory;

    protected $fillable = [
        'postulacion_id',
        'usuario_id',
        'fecha',
        'resultado',
        'comentarios',
    ];

    //Relaciones
    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class);
    }

    public function evaluador()
    {
        // El usuario que realizó la entrevista
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}