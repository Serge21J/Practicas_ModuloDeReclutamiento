<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImagenInventario extends Model
{
    protected $table = 'imagenes_inventario';

    protected $fillable = [
        'inventario_id',
        'ruta',
    ];

    public function inventario()
    {
        return $this->belongsTo(Inventario::class);
    }
}