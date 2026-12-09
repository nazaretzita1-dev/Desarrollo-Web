<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Proveedor;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();
        $umbral = config('facturacion.umbral_stock_bajo');

        return view('dashboard.index', [
            'ventasHoy' => Factura::whereDate('Fecha_facturacion', $hoy)->sum('total_factura'),
            'facturasHoy' => Factura::whereDate('Fecha_facturacion', $hoy)->count(),
            'ventasMes' => Factura::whereBetween('Fecha_facturacion', [now()->startOfMonth()->toDateString(), $hoy])->sum('total_factura'),
            'totalClientes' => Cliente::count(),
            'totalProveedores' => Proveedor::count(),
            'totalArticulos' => Articulo::count(),
            'stockBajo' => Articulo::where('stock', '<=', $umbral)->orderBy('stock')->get(),
            'ultimasFacturas' => Factura::with('cliente')->orderByDesc('Nmr_factura')->limit(5)->get(),
        ]);
    }
}
