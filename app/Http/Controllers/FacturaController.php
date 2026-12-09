<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\FormaDePago;
use App\Services\FacturacionService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class FacturaController extends Controller
{
    public function index()
    {
        $facturas = Factura::with(['cliente', 'formaPago'])
            ->orderByDesc('Fecha_facturacion')
            ->orderByDesc('Nmr_factura')
            ->paginate(15);

        return view('facturas.index', compact('facturas'));
    }

    public function create()
    {
        return view('facturas.create', [
            'clientes' => Cliente::orderBy('Apellidos')->get(),
            'formasPago' => FormaDePago::all(),
            'articulos' => Articulo::where('stock', '>', 0)->orderBy('descripcion')->get(),
        ]);
    }

    public function store(Request $request, FacturacionService $servicio)
    {
        // Descarta las filas vacías del formulario (el usuario deja líneas sin usar)
        $request->merge([
            'items' => collect($request->input('items', []))
                ->filter(fn ($i) => filled($i['articulo'] ?? null) && filled($i['cantidad'] ?? null))
                ->values()
                ->all(),
        ]);

        $datos = $request->validate([
            'cod_cliente' => 'required|exists:cliente,Documento',
            'cod_formapago' => 'required|exists:forma_de_pago,id_formapago',
            'Nombre_empleado' => 'required|string|max:30',
            'Fecha_facturacion' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.articulo' => 'required|integer|exists:articulo,id_articulo',
            'items.*.cantidad' => 'required|integer|min:1',
        ], [
            'items.required' => 'Agregue al menos un artículo a la factura.',
            'items.min' => 'Agregue al menos un artículo a la factura.',
        ]);

        $factura = $servicio->crearFactura($datos);

        return redirect()->route('facturas.show', $factura)
            ->with('ok', "Factura {$factura->Nmr_factura} emitida.");
    }

    public function show(Factura $factura)
    {
        $factura->load(['cliente', 'formaPago', 'detalles.articulo']);

        return view('facturas.show', compact('factura'));
    }
    public function pdf(Factura $factura)
    {
         $factura->load(['cliente', 'formaPago', 'detalles.articulo']);

        return Pdf::loadView('facturas.pdf', compact('factura'))
          ->download("factura-{$factura->Nmr_factura}.pdf");
    }
}
