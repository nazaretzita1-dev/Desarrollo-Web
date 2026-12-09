<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $articulos = Articulo::with(['tipo', 'proveedor'])
            ->when($q !== '', fn ($query) => $query->where('descripcion', 'like', "%{$q}%"))
            ->orderBy('descripcion')
            ->paginate(15)
            ->withQueryString();

        return view('articulos.index', compact('articulos', 'q'));
    }

    public function create()
    {
        return view('articulos.form', ['articulo' => null] + $this->catalogos());
    }

    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas() + ['stock' => 'required|integer|min:0']);

        Articulo::create($datos);

        return redirect()->route('articulos.index')->with('ok', 'Artículo registrado.');
    }

    public function edit(Articulo $articulo)
    {
        return view('articulos.form', compact('articulo') + $this->catalogos());
    }

    public function update(Request $request, Articulo $articulo)
    {
        // El stock se cambia en su propia pantalla (inventario)
        $articulo->update($request->validate($this->reglas()));

        return redirect()->route('articulos.index')->with('ok', 'Artículo actualizado.');
    }

    public function editStock(Articulo $articulo)
    {
        return view('articulos.stock', compact('articulo'));
    }

    public function updateStock(Request $request, Articulo $articulo)
    {
        $datos = $request->validate([
            'operacion' => 'required|in:entrada,ajuste',
            'cantidad' => 'required|integer|min:0',
        ]);

        if ($datos['operacion'] === 'entrada') {
            $articulo->increment('stock', $datos['cantidad']);   // ingreso de mercadería
        } else {
            $articulo->update(['stock' => $datos['cantidad']]);  // conteo físico: fija el valor
        }

        return redirect()->route('articulos.index')
            ->with('ok', "Stock de {$articulo->descripcion} actualizado a " . $articulo->fresh()->stock . ' unidades.');
    }

    public function destroy(Articulo $articulo)
    {
        // Tabla relacionada: no se borra si tiene venta(s) registrada(s) (clave foránea)
        $enUso = $articulo->detalles()->count();

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$articulo->descripcion}\": tiene {$enUso} venta(s) registrada(s).");
        }

        $articulo->delete();

        return redirect()->route('articulos.index')->with('ok', 'Artículo eliminado correctamente.');
    }

    private function reglas(): array
    {
        return [
            'descripcion' => 'required|string|max:30',
            'precio_venta' => 'required|numeric|min:0',
            'precio_costo' => 'required|numeric|min:0',
            'cod_tipo_articulo' => 'required|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|exists:proveedor,No_documento',
            'fecha_ingreso' => 'required|date',
        ];
    }

    private function catalogos(): array
    {
        return [
            'tipos' => TipoArticulo::orderBy('descripcion_articulo')->get(),
            'proveedores' => Proveedor::orderBy('Nombre_comercial')->get(),
        ];
    }
}
