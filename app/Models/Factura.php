<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'factura';
    protected $primaryKey = 'Nmr_factura';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['Nmr_factura', 'cod_cliente', 'Nombre_empleado', 'Fecha_facturacion', 'cod_formapago', 'total_factura', 'IVA'];
    protected $casts = [
        'Fecha_facturacion' => 'date',
        'total_factura' => 'decimal:2',
        'IVA' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cod_cliente', 'Documento');
    }

    public function formaPago()
    {
        return $this->belongsTo(FormaDePago::class, 'cod_formapago', 'id_formapago');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class, 'cod_factura', 'Nmr_factura');
    }
}
