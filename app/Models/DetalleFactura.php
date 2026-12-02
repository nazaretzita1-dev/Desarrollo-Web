<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Clave compuesta (cod_factura, cod_articulo). Eloquent no admite claves
 * compuestas: se usa cod_factura como $primaryKey solo para evitar errores,
 * y las consultas por línea se hacen con where(...)->where(...).
 */
class DetalleFactura extends Model
{
    protected $table = 'detalle_factura';
    protected $primaryKey = 'cod_factura';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['cod_factura', 'cod_articulo', 'cantidad', 'precio_unitario', 'total'];
    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'cod_factura', 'Nmr_factura');
    }

    public function articulo()
    {
        return $this->belongsTo(Articulo::class, 'cod_articulo', 'id_articulo');
    }
}
