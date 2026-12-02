<?php

namespace Database\Seeders;

use App\Models\Articulo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Datos de ejemplo para una tienda de quesos.
 * Los IDs asumen una base recién migrada (AUTO_INCREMENT empieza en 1).
 */
class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tipo_documento')->insert([
            ['Descripcion' => 'DNI'],       // 1
            ['Descripcion' => 'RUC'],       // 2
            ['Descripcion' => 'CE'],        // 3
            ['Descripcion' => 'Pasaporte'], // 4
        ]);

        DB::table('ciudad')->insert([
            ['Nombre_ciudad' => 'Lima'],      // 1
            ['Nombre_ciudad' => 'Arequipa'],  // 2
            ['Nombre_ciudad' => 'Cusco'],     // 3
            ['Nombre_ciudad' => 'Trujillo'],  // 4
        ]);

        DB::table('forma_de_pago')->insert([
            ['Descripcion_formapago' => 'Efectivo'],          // 1
            ['Descripcion_formapago' => 'Tarjeta de débito'], // 2
            ['Descripcion_formapago' => 'Tarjeta de crédito'], // 3
            ['Descripcion_formapago' => 'Transferencia'],     // 4
            ['Descripcion_formapago' => 'Yape / Plin'],       // 5
        ]);

        DB::table('tipo_articulo')->insert([
            ['descripcion_articulo' => 'Quesos frescos'],     // 1
            ['descripcion_articulo' => 'Quesos semimaduros'], // 2
            ['descripcion_articulo' => 'Quesos maduros'],     // 3
            ['descripcion_articulo' => 'Quesos untables'],    // 4
        ]);

        DB::table('proveedor')->insert([
            [
                'No_documento' => '20601234567',
                'cod_tipo_documento' => 2,
                'Nombre' => 'Carlos',
                'Apellido' => 'Huamán',
                'Nombre_comercial' => 'Lácteos del Valle SAC',
                'direccion' => 'Av. Los Andes 123',
                'cod_ciudad' => 2,
                'Telefono' => '054111222',
            ],
        ]);

        DB::table('cliente')->insert([
            [
                'Documento' => '12345678',
                'cod_tipo_documento' => 1,
                'Nombres' => 'María',
                'Apellidos' => 'Quispe Huanca',
                'Direccion' => 'Jr. Lima 456',
                'cod_ciudad' => 1,
                'Telefono' => '987654321',
            ],
        ]);

        Articulo::insert([
            ['descripcion' => 'Queso fresco',        'precio_venta' => 18.50, 'precio_costo' => 12.00, 'stock' => 40, 'cod_tipo_articulo' => 1, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-01'],
            ['descripcion' => 'Mozzarella',          'precio_venta' => 22.00, 'precio_costo' => 14.50, 'stock' => 30, 'cod_tipo_articulo' => 1, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-01'],
            ['descripcion' => 'Queso paria',         'precio_venta' => 28.00, 'precio_costo' => 19.00, 'stock' => 15, 'cod_tipo_articulo' => 1, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-03'],
            ['descripcion' => 'Queso andino',        'precio_venta' => 35.00, 'precio_costo' => 24.00, 'stock' => 12, 'cod_tipo_articulo' => 2, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-05'],
            ['descripcion' => 'Gouda',               'precio_venta' => 42.00, 'precio_costo' => 29.00, 'stock' => 8,  'cod_tipo_articulo' => 2, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-05'],
            ['descripcion' => 'Parmesano',           'precio_venta' => 55.00, 'precio_costo' => 38.00, 'stock' => 4,  'cod_tipo_articulo' => 3, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-10'],
            ['descripcion' => 'Queso crema untable', 'precio_venta' => 12.00, 'precio_costo' => 8.00,  'stock' => 3,  'cod_tipo_articulo' => 4, 'cod_proveedor' => '20601234567', 'fecha_ingreso' => '2026-11-10'],
        ]);
    }
}
