<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipo_documento';
    protected $primaryKey = 'id_tipo_documento';
    public $timestamps = false;
    protected $fillable = ['Descripcion'];

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function proveedores()
    {
        return $this->hasMany(Proveedor::class, 'cod_tipo_documento', 'id_tipo_documento');
    }
}
