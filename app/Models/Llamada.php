<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Llamada extends Model
{
    protected $fillable = [
        'fase', 'registro_id', 'registro_type', 'fecha_contacto','estado', 'audio', 'audio_path', 'observaciones'
    ];

    protected $casts = [
        'fecha_contacto' => 'datetime',
    ];

    public function registro()
    {
        return $this->morphTo();
    }
}
