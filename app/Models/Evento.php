<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    //
    use HasFactory;

    protected $table = 'eventos';

    protected $fillable = [
        'institucion_id',
        'descripcion',
        'estado',
    ];

    // Relación con Institucion
    public function institucion()
    {
        return $this->belongsTo(Institucion::class);
    }

    // Relación con Periodo (tabla intermedia)
    public function periodos()
    {
        return $this->belongsToMany(Periodo::class, 'periodo_evento');
    }
}
