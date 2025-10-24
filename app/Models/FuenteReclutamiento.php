<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuenteReclutamiento extends Model
{
    use HasFactory;

    protected $table = 'fuentes_reclutamiento';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];

    public function scopeActivos($query)
    {
        return $query->where('estado', '1');
    }
    
    //Relaciones    
    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'fuente_id');
    }
}