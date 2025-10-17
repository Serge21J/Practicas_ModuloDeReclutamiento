<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoPostulante extends Model
{
    use HasFactory;

    protected $fillable = [
        'postulante_id',
        'tipo_documento_postulante_id',
        'archivo',
        'descripcion',
        'fecha_subida',
    ];

    //Relaciones
    public function postulante()
    {
        return $this->belongsTo(Postulante::class);
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumentoPostulante::class, 'tipo_documento_postulante_id');
    }
}