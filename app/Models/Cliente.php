<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $primaryKey = 'Documento';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['Documento', 'cod_tipo_documento', 'Nombres', 'Apellidos', 'Direccion', 'cod_ciudad', 'Telefono'];

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'cod_ciudad', 'Codigo_ciudad');
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class, 'cod_cliente', 'Documento');
    }
}
