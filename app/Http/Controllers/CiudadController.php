<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use Illuminate\Http\Request;

/**
 * CRUD de la tabla maestra "ciudad".
 * Usa las vistas compartidas resources/views/catalogos/.
 */
class CiudadController extends Controller
{
    // Datos que necesitan las vistas compartidas para dibujar esta tabla
    private function config(): array
    {
        return [
            'ruta' => 'ciudades',
            'pk' => 'Codigo_ciudad',
            'campo' => 'Nombre_ciudad',
            'max' => 30,
            'etiqueta' => 'Nombre de la ciudad',
            'singular' => 'Ciudad',
            'plural' => 'Ciudades',
            'icono' => 'bi-geo-alt',
            'relaciones' => ['clientes', 'proveedores'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $registros = Ciudad::withCount(['clientes', 'proveedores'])
            ->when($q !== '', fn ($query) => $query->where('Nombre_ciudad', 'like', "%{$q}%"))
            ->orderBy('Nombre_ciudad')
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
        Ciudad::create($request->validate($this->reglas()));

        return redirect()->route('ciudades.index')->with('ok', 'Ciudad registrado(a) correctamente.');
    }

    public function edit(Ciudad $registro)
    {
        return view('catalogos.form', ['registro' => $registro] + $this->config());
    }

    public function update(Request $request, Ciudad $registro)
    {
        $registro->update($request->validate($this->reglas($registro->getKey())));

        return redirect()->route('ciudades.index')->with('ok', 'Ciudad actualizado(a) correctamente.');
    }

    public function destroy(Ciudad $registro)
    {
        // Tabla relacionada: no se borra si otros registros lo usan (clave foránea)
        $enUso = collect(['clientes', 'proveedores'])->sum(fn ($rel) => $registro->$rel()->count());

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$registro->Nombre_ciudad}\": lo usan {$enUso} registro(s) de clientes o proveedores.");
        }

        $registro->delete();

        return redirect()->route('ciudades.index')->with('ok', 'Ciudad eliminado(a) correctamente.');
    }

    private function reglas($ignorar = null): array
    {
        return [
            'Nombre_ciudad' => 'required|string|max:30|unique:ciudad,Nombre_ciudad' . ($ignorar ? ",{$ignorar},Codigo_ciudad" : ''),
        ];
    }
}
