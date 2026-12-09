<?php

namespace App\Http\Controllers;

use App\Models\TipoDocumento;
use Illuminate\Http\Request;

/**
 * CRUD de la tabla maestra "tipo_documento".
 * Usa las vistas compartidas resources/views/catalogos/.
 */
class TipoDocumentoController extends Controller
{
    // Datos que necesitan las vistas compartidas para dibujar esta tabla
    private function config(): array
    {
        return [
            'ruta' => 'tipos-documento',
            'pk' => 'id_tipo_documento',
            'campo' => 'Descripcion',
            'max' => 10,
            'etiqueta' => 'Descripción',
            'singular' => 'Tipo de documento',
            'plural' => 'Tipos de documento',
            'icono' => 'bi-person-vcard',
            'relaciones' => ['clientes', 'proveedores'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $registros = TipoDocumento::withCount(['clientes', 'proveedores'])
            ->when($q !== '', fn ($query) => $query->where('Descripcion', 'like', "%{$q}%"))
            ->orderBy('Descripcion')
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
        TipoDocumento::create($request->validate($this->reglas()));

        return redirect()->route('tipos-documento.index')->with('ok', 'Tipo de documento registrado(a) correctamente.');
    }

    public function edit(TipoDocumento $registro)
    {
        return view('catalogos.form', ['registro' => $registro] + $this->config());
    }

    public function update(Request $request, TipoDocumento $registro)
    {
        $registro->update($request->validate($this->reglas($registro->getKey())));

        return redirect()->route('tipos-documento.index')->with('ok', 'Tipo de documento actualizado(a) correctamente.');
    }

    public function destroy(TipoDocumento $registro)
    {
        // Tabla relacionada: no se borra si otros registros lo usan (clave foránea)
        $enUso = collect(['clientes', 'proveedores'])->sum(fn ($rel) => $registro->$rel()->count());

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$registro->Descripcion}\": lo usan {$enUso} registro(s) de clientes o proveedores.");
        }

        $registro->delete();

        return redirect()->route('tipos-documento.index')->with('ok', 'Tipo de documento eliminado(a) correctamente.');
    }

    private function reglas($ignorar = null): array
    {
        return [
            'Descripcion' => 'required|string|max:10|unique:tipo_documento,Descripcion' . ($ignorar ? ",{$ignorar},id_tipo_documento" : ''),
        ];
    }
}
