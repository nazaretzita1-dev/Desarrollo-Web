<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $reporte = $request->query('reporte', 'ventas_periodo');
        $desde = $request->query('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->query('hasta', now()->toDateString());
        $umbral = (int) $request->query('umbral', config('facturacion.umbral_stock_bajo'));

        [$titulo, $columnas, $filas] = match ($reporte) {
            'ventas_cliente' => $this->ventasPorCliente($desde, $hasta),
            'mas_vendidos' => $this->articulosMasVendidos($desde, $hasta),
            'stock_bajo' => $this->stockBajo($umbral),
            default => $this->ventasPeriodo($desde, $hasta),
        };

        return view('consultas.index', compact('reporte', 'desde', 'hasta', 'umbral', 'titulo', 'columnas', 'filas'));
    }

    private function ventasPeriodo(string $desde, string $hasta): array
    {
        $filas = Factura::with('cliente')
            ->whereBetween('Fecha_facturacion', [$desde, $hasta])
            ->orderBy('Fecha_facturacion')
            ->get()
            ->map(fn ($f) => [
                'Factura' => $f->Nmr_factura,
                'Fecha' => $f->Fecha_facturacion->format('d/m/Y'),
                'Cliente' => $f->cliente->Nombres . ' ' . $f->cliente->Apellidos,
                'Empleado' => $f->Nombre_empleado,
                'IVA' => number_format($f->IVA, 2),
                'Total' => number_format($f->total_factura, 2),
            ])
            ->all();

        return ['Ventas por período', ['Factura', 'Fecha', 'Cliente', 'Empleado', 'IVA', 'Total'], $filas];
    }

    private function ventasPorCliente(string $desde, string $hasta): array
    {
        $filas = DB::table('factura')
            ->join('cliente', 'cliente.Documento', '=', 'factura.cod_cliente')
            ->whereBetween('factura.Fecha_facturacion', [$desde, $hasta])
            ->groupBy('cliente.Documento', 'cliente.Nombres', 'cliente.Apellidos')
            ->selectRaw("cliente.Documento, CONCAT(cliente.Nombres, ' ', cliente.Apellidos) AS Cliente, COUNT(*) AS Facturas, SUM(factura.total_factura) AS Total")
            ->orderByDesc('Total')
            ->get()
            ->map(fn ($r) => [
                'Documento' => $r->Documento,
                'Cliente' => $r->Cliente,
                'Facturas' => $r->Facturas,
                'Total' => number_format($r->Total, 2),
            ])
            ->all();

        return ['Ventas por cliente', ['Documento', 'Cliente', 'Facturas', 'Total'], $filas];
    }

    private function articulosMasVendidos(string $desde, string $hasta): array
    {
        $filas = DB::table('detalle_factura')
            ->join('factura', 'factura.Nmr_factura', '=', 'detalle_factura.cod_factura')
            ->join('articulo', 'articulo.id_articulo', '=', 'detalle_factura.cod_articulo')
            ->whereBetween('factura.Fecha_facturacion', [$desde, $hasta])
            ->groupBy('articulo.id_articulo', 'articulo.descripcion')
            ->selectRaw('articulo.descripcion AS Articulo, SUM(detalle_factura.cantidad) AS Unidades, SUM(detalle_factura.total) AS Monto')
            ->orderByDesc('Unidades')
            ->get()
            ->map(fn ($r) => [
                'Articulo' => $r->Articulo,
                'Unidades' => $r->Unidades,
                'Monto' => number_format($r->Monto, 2),
            ])
            ->all();

        return ['Artículos más vendidos', ['Articulo', 'Unidades', 'Monto'], $filas];
    }

    private function stockBajo(int $umbral): array
    {
        $filas = Articulo::with('proveedor')
            ->where('stock', '<=', $umbral)
            ->orderBy('stock')
            ->get()
            ->map(fn ($a) => [
                'Artículo' => $a->descripcion,
                'Stock' => $a->stock,
                'Proveedor' => $a->proveedor->Nombre_comercial,
            ])
            ->all();

        return ["Artículos con stock ≤ {$umbral}", ['Artículo', 'Stock', 'Proveedor'], $filas];
    }
}
