<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionPostulante extends Model
{
    use HasFactory;

    protected $fillable = [
        'postulacion_id',
        'usuario_id',
        'fecha',
        'tipo',
        'puntaje',
        'comentarios',
    ];

    //Relaciones
    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class);
    }

    public function evaluador()
    {
        // El usuario que aplicó la evaluación
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}