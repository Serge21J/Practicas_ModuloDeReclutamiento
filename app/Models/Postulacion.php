<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postulacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'postulante_id',
        'vacante_id',
        'estado_postulacion_id',
        'fuente_id',
        'usuario_id',
        'fecha_postulacion',
        'observaciones',
    ];

    // Relaciones
    public function postulante()
    {
        return $this->belongsTo(Postulante::class);
    }

    public function vacante()
    {
        return $this->belongsTo(Vacante::class);
    }

    public function estadoPostulacion()
    {
        return $this->belongsTo(EstadoPostulacion::class);
    }

    public function fuente()
    {
        return $this->belongsTo(FuenteReclutamiento::class, 'fuente_id');
    }

    public function usuarioRegistro()
    {
        // Un usuario registró la postulación
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function entrevistas()
    {
        return $this->hasMany(Entrevista::class);
    }

    public function evaluaciones()
    {
        return $this->hasMany(EvaluacionPostulante::class);
    }

    public function observacionesPostulacion()
    {
        return $this->hasMany(ObservacionPostulacion::class);
    }
}