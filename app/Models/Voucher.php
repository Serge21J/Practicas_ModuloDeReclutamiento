<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table='vouchers';

    protected $fillable=[
        'inscrito_id',
        'concepto',
        'medio',
        'entidad',
        'fecha',
        'noperacion',
        'monto',
        'doc_voucher',
        'observacion',
    ];

    public function inscrito()
    {
        return $this->belongsTo(Inscrito::class, 'inscrito_id');
    }
}
