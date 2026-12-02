<?php

namespace App\Services;

use App\Models\Articulo;
use App\Models\Devolucion;
use App\Models\DetalleFactura;
use App\Models\Factura;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacturacionService
{
    /**
     * Emite una factura: valida stock, calcula subtotal, IVA y total,
     * registra el detalle y descuenta el inventario. Todo en una transacción.
     */
    public function crearFactura(array $datos): Factura
    {
        return DB::transaction(function () use ($datos) {
            // Agrupa cantidades por artículo por si una misma línea se repite
            $cantidades = [];
            foreach ($datos['items'] as $item) {
                $id = (int) $item['articulo'];
                $cantidades[$id] = ($cantidades[$id] ?? 0) + (int) $item['cantidad'];
            }

            // Bloquea los artículos para que dos ventas simultáneas no vendan el mismo stock
            $articulos = Articulo::whereIn('id_articulo', array_keys($cantidades))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_articulo');

            $subtotal = 0.0;
            $lineas = [];

            foreach ($cantidades as $id => $cantidad) {
                $articulo = $articulos[$id];

                if ($articulo->stock < $cantidad) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuficiente de {$articulo->descripcion}: disponible {$articulo->stock}.",
                    ]);
                }

                $precio = (float) $articulo->precio_venta;
                $total = round($precio * $cantidad, 2);
                $subtotal += $total;

                $lineas[] = [
                    'cod_articulo' => $id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'total' => $total,
                ];

                $articulo->decrement('stock', $cantidad);
            }

            $iva = round($subtotal * (float) config('facturacion.iva'), 2);

            $factura = Factura::create([
                'Nmr_factura' => $this->siguienteNumero(),
                'cod_cliente' => $datos['cod_cliente'],
                'Nombre_empleado' => $datos['Nombre_empleado'],
                'Fecha_facturacion' => $datos['Fecha_facturacion'],
                'cod_formapago' => $datos['cod_formapago'],
                'total_factura' => round($subtotal + $iva, 2),
                'IVA' => $iva,
            ]);

            foreach ($lineas as $linea) {
                $factura->detalles()->create($linea);
            }

            return $factura;
        });
    }

    /**
     * Registra una devolución de una línea de factura, validando que no se
     * devuelva más de lo vendido, y reintegra el stock.
     */
    public function registrarDevolucion(array $datos): Devolucion
    {
        return DB::transaction(function () use ($datos) {
            $detalle = DetalleFactura::where('cod_factura', $datos['factura'])
                ->where('cod_articulo', $datos['articulo'])
                ->lockForUpdate()
                ->firstOrFail();

            $yaDevuelto = (int) Devolucion::where('cod_detallefactura', $datos['factura'])
                ->where('cod_detallearticulo', $datos['articulo'])
                ->sum('cantidad');

            $disponible = $detalle->cantidad - $yaDevuelto;

            if ($datos['cantidad'] > $disponible) {
                throw ValidationException::withMessages([
                    'cantidad' => "Solo se pueden devolver {$disponible} unidades de esta línea.",
                ]);
            }

            $devolucion = Devolucion::create([
                'cod_detallefactura' => $datos['factura'],
                'cod_detallearticulo' => $datos['articulo'],
                'Motivo' => $datos['motivo'],
                'Fecha_devolucion' => $datos['fecha'],
                'cantidad' => $datos['cantidad'],
            ]);

            Articulo::whereKey($datos['articulo'])->increment('stock', $datos['cantidad']);

            return $devolucion;
        });
    }

    /** Genera el siguiente número con formato F000001, F000002, ... */
    private function siguienteNumero(): string
    {
        $ultimo = Factura::lockForUpdate()->orderByDesc('Nmr_factura')->value('Nmr_factura');
        $n = $ultimo ? ((int) substr($ultimo, 1)) + 1 : 1;

        return 'F' . str_pad((string) $n, 6, '0', STR_PAD_LEFT);
    }
}
