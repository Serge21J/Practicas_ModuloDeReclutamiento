<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodoEvento extends Model
{
    protected $table = 'periodo_evento'; // Si tu tabla no sigue plural estándar
    
    protected $fillable = [
        'fecha',
        'evento_id',
        'periodo_id'
        // otros campos que tengas
    ];
    
    public $timestamps = false;

    // Relación con Evento (si tienes tabla eventos)
    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }
}