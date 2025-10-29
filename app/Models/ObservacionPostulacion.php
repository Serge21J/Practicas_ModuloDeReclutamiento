<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObservacionPostulacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'postulacion_id',
        'usuario_id',
        'comentario',
    ];

    //Relaciones
    public function postulacion()
    {
        return $this->belongsTo(Postulacion::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('estado', '1');
    }

    public function usuario()
    {
        // El usuario que registró la observación
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }


}