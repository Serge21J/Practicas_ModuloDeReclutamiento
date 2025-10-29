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

    protected static function booted()
    {
        static::created(function ($postulacion) {
            if ($postulacion->vacante && !$postulacion->wasRecentlyCreatedHandled) {
                $postulacion->vacante->increment('vacantes_ocupadas');
                $postulacion->wasRecentlyCreatedHandled = true;
            }
        });

        static::deleted(function ($postulacion) {
            if ($postulacion->vacante) {
                $postulacion->vacante->decrement('vacantes_ocupadas');
            }
        });

        // Cambio en la vacante asignada
        static::updating(function ($postulacion) {
            if ($postulacion->isDirty('vacante_id')) {
                $oldVacanteId = $postulacion->getOriginal('vacante_id');
                $newVacanteId = $postulacion->vacante_id;

                // Restar en la anterior
                if ($oldVacanteId && $oldVacante = Vacante::find($oldVacanteId)) {
                    $oldVacante->decrement('vacantes_ocupadas');
                }

                // Sumar en la nueva
                if ($newVacanteId && $newVacante = Vacante::find($newVacanteId)) {
                    $newVacante->increment('vacantes_ocupadas');
                }
            }
        });
    }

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
