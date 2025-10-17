<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoDocumentoPostulante extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
    ];

    //Relaciones
    public function documentosPostulantes()
    {
        return $this->hasMany(DocumentoPostulante::class);
    }
}