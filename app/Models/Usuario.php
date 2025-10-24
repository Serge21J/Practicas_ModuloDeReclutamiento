<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
//use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'area_id',
        'cargo',
        'estado',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        
        'password' => 'hashed',
    ];

    public function scopeActivos($query)
    {
        return $query->where('estado', '1');
    }
    
    //Relaciones
    public function postulacionesRegistradas()
    {
        return $this->hasMany(Postulacion::class, 'usuario_id');
    }

    public function entrevistas()
    {
        return $this->hasMany(Entrevista::class, 'usuario_id');
    }

    public function evaluaciones()
    {
        return $this->hasMany(EvaluacionPostulante::class, 'usuario_id');
    }

    public function observaciones()
    {
        return $this->hasMany(ObservacionPostulacion::class, 'usuario_id');
    }
}