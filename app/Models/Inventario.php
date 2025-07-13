<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{

    protected $fillable = [
        'codigo',
        'cantidad',
        'clasificacion',
        'descripcion',
        'marca',
        'modelo',
        'serie',
        'color',
        'estado',
        'area',
        'piso',
        'vida_util',
    ];

    public function imagenes()
    {
        return $this->hasMany(ImagenInventario::class);
    }
}
