<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'alumnos';

    protected $fillable = [
        'inscrito_id',
        'estado'
        // agrega aquí otros campos si los necesitas
    ];

    /**
     * Relación: Un alumno pertenece a un inscrito.
     */
    public function inscrito()
    {
        return $this->belongsTo(Inscrito::class);
    }
}