<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mencion extends Model
{
    //
    protected $table='menciones';

    protected $fillable=[
        'nombre',
        'programa_id',
        'estado',
    ];

    public function programa()
    {
        return $this->belongsTo(Programa::class, 'programa_id');
    }
}
