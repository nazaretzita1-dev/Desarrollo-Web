<?php

namespace App\Http\Controllers;

use App\Models\TipoArticulo;
use Illuminate\Http\Request;

/**
 * CRUD de la tabla maestra "tipo_articulo".
 * Usa las vistas compartidas resources/views/catalogos/.
 */
class TipoArticuloController extends Controller
{
    // Datos que necesitan las vistas compartidas para dibujar esta tabla
    private function config(): array
    {
        return [
            'ruta' => 'tipos-articulo',
            'pk' => 'id_tipoarticulo',
            'campo' => 'descripcion_articulo',
            'max' => 30,
            'etiqueta' => 'Descripción',
            'singular' => 'Tipo de artículo',
            'plural' => 'Tipos de artículo',
            'icono' => 'bi-tags',
            'relaciones' => ['articulos'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $registros = TipoArticulo::withCount(['articulos'])
            ->when($q !== '', fn ($query) => $query->where('descripcion_articulo', 'like', "%{$q}%"))
            ->orderBy('descripcion_articulo')
            ->paginate(10)
            ->withQueryString();

        return view('catalogos.index', ['registros' => $registros, 'q' => $q] + $this->config());
    }

    public function create()
    {
        return view('catalogos.form', ['registro' => null] + $this->config());
    }

    public function store(Request $request)
    {
        TipoArticulo::create($request->validate($this->reglas()));

        return redirect()->route('tipos-articulo.index')->with('ok', 'Tipo de artículo registrado(a) correctamente.');
    }

    public function edit(TipoArticulo $registro)
    {
        return view('catalogos.form', ['registro' => $registro] + $this->config());
    }

    public function update(Request $request, TipoArticulo $registro)
    {
        $registro->update($request->validate($this->reglas($registro->getKey())));

        return redirect()->route('tipos-articulo.index')->with('ok', 'Tipo de artículo actualizado(a) correctamente.');
    }

    public function destroy(TipoArticulo $registro)
    {
        // Tabla relacionada: no se borra si otros registros lo usan (clave foránea)
        $enUso = collect(['articulos'])->sum(fn ($rel) => $registro->$rel()->count());

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$registro->descripcion_articulo}\": lo usan {$enUso} registro(s) de artículos.");
        }

        $registro->delete();

        return redirect()->route('tipos-articulo.index')->with('ok', 'Tipo de artículo eliminado(a) correctamente.');
    }

    private function reglas($ignorar = null): array
    {
        return [
            'descripcion_articulo' => 'required|string|max:30|unique:tipo_articulo,descripcion_articulo' . ($ignorar ? ",{$ignorar},id_tipoarticulo" : ''),
        ];
    }
}
