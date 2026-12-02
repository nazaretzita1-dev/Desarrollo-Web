<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedor';
    protected $primaryKey = 'No_documento';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['No_documento', 'cod_tipo_documento', 'Nombre', 'Apellido', 'Nombre_comercial', 'direccion', 'cod_ciudad', 'Telefono'];

    public function tipoDocumento()
    {
        return $this->belongsTo(TipoDocumento::class, 'cod_tipo_documento', 'id_tipo_documento');
    }

    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'cod_ciudad', 'Codigo_ciudad');
    }

    public function articulos()
    {
        return $this->hasMany(Articulo::class, 'cod_proveedor', 'No_documento');
    }
}
