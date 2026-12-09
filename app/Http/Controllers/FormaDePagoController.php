<?php

namespace App\Http\Controllers;

use App\Models\FormaDePago;
use Illuminate\Http\Request;

/**
 * CRUD de la tabla maestra "forma_de_pago".
 * Usa las vistas compartidas resources/views/catalogos/.
 */
class FormaDePagoController extends Controller
{
    // Datos que necesitan las vistas compartidas para dibujar esta tabla
    private function config(): array
    {
        return [
            'ruta' => 'formas-pago',
            'pk' => 'id_formapago',
            'campo' => 'Descripcion_formapago',
            'max' => 20,
            'etiqueta' => 'Descripción',
            'singular' => 'Forma de pago',
            'plural' => 'Formas de pago',
            'icono' => 'bi-credit-card',
            'relaciones' => ['facturas'],
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $registros = FormaDePago::withCount(['facturas'])
            ->when($q !== '', fn ($query) => $query->where('Descripcion_formapago', 'like', "%{$q}%"))
            ->orderBy('Descripcion_formapago')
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
        FormaDePago::create($request->validate($this->reglas()));

        return redirect()->route('formas-pago.index')->with('ok', 'Forma de pago registrado(a) correctamente.');
    }

    public function edit(FormaDePago $registro)
    {
        return view('catalogos.form', ['registro' => $registro] + $this->config());
    }

    public function update(Request $request, FormaDePago $registro)
    {
        $registro->update($request->validate($this->reglas($registro->getKey())));

        return redirect()->route('formas-pago.index')->with('ok', 'Forma de pago actualizado(a) correctamente.');
    }

    public function destroy(FormaDePago $registro)
    {
        // Tabla relacionada: no se borra si otros registros lo usan (clave foránea)
        $enUso = collect(['facturas'])->sum(fn ($rel) => $registro->$rel()->count());

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$registro->Descripcion_formapago}\": lo usan {$enUso} registro(s) de facturas.");
        }

        $registro->delete();

        return redirect()->route('formas-pago.index')->with('ok', 'Forma de pago eliminado(a) correctamente.');
    }

    private function reglas($ignorar = null): array
    {
        return [
            'Descripcion_formapago' => 'required|string|max:20|unique:forma_de_pago,Descripcion_formapago' . ($ignorar ? ",{$ignorar},id_formapago" : ''),
        ];
    }
}
