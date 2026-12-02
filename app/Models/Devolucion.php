<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    protected $table = 'devolucion';
    protected $primaryKey = 'id_devolucion';
    public $timestamps = false;
    protected $fillable = ['cod_detallefactura', 'cod_detallearticulo', 'Motivo', 'Fecha_devolucion', 'cantidad'];
    protected $casts = [
        'Fecha_devolucion' => 'date',
    ];
}
