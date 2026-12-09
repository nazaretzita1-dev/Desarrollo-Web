<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ciudad extends Model
{
    protected $table = 'ciudad';
    protected $primaryKey = 'Codigo_ciudad';
    public $timestamps = false;
    protected $fillable = ['Nombre_ciudad'];

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'cod_ciudad', 'Codigo_ciudad');
    }

    public function proveedores()
    {
        return $this->hasMany(Proveedor::class, 'cod_ciudad', 'Codigo_ciudad');
    }
}
