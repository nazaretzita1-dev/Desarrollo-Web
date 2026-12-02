<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\Factura;
use App\Services\FacturacionService;
use Illuminate\Http\Request;

class DevolucionController extends Controller
{
    public function index()
    {
        $devoluciones = Devolucion::query()
            ->join('articulo', 'articulo.id_articulo', '=', 'devolucion.cod_detallearticulo')
            ->select('devolucion.*', 'articulo.descripcion')
            ->orderByDesc('devolucion.Fecha_devolucion')
            ->paginate(15);

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(Request $request)
    {
        $factura = null;
        $disponibles = [];

        if ($numero = $request->query('factura')) {
            $factura = Factura::with('detalles.articulo')->find($numero);

            if ($factura) {
                $devueltas = Devolucion::where('cod_detallefactura', $factura->Nmr_factura)
                    ->groupBy('cod_detallearticulo')
                    ->selectRaw('cod_detallearticulo, SUM(cantidad) AS total')
                    ->pluck('total', 'cod_detallearticulo');

                foreach ($factura->detalles as $linea) {
                    $disponibles[$linea->cod_articulo] = $linea->cantidad - (int) ($devueltas[$linea->cod_articulo] ?? 0);
                }
            }
        }

        return view('devoluciones.create', compact('factura', 'disponibles'));
    }

    public function store(Request $request, FacturacionService $servicio)
    {
        $datos = $request->validate([
            'factura' => 'required|exists:factura,Nmr_factura',
            'articulo' => 'required|integer|exists:articulo,id_articulo',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:100',
            'fecha' => 'required|date',
        ]);

        $servicio->registrarDevolucion($datos);

        return redirect()->route('devoluciones.index')
            ->with('ok', 'Devolución registrada y stock actualizado.');
    }
}
