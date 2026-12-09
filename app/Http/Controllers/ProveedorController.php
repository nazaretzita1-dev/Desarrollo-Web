<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $proveedores = Proveedor::with(['ciudad'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('No_documento', 'like', "%{$q}%")
                ->orWhere('Nombre_comercial', 'like', "%{$q}%")
                ->orWhere('Nombre', 'like', "%{$q}%")))
            ->orderBy('Nombre_comercial')
            ->paginate(15)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'q'));
    }

    public function create()
    {
        return view('proveedores.form', ['proveedor' => null] + $this->catalogos());
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            ['No_documento' => ['required', 'string', 'max:20', Rule::unique('proveedor', 'No_documento')]] + $this->reglas()
        );

        Proveedor::create($datos);

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor registrado.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.form', compact('proveedor') + $this->catalogos());
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validate($this->reglas()));

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        // Tabla relacionada: no se borra si tiene artículo(s) asociado(s) (clave foránea)
        $enUso = $proveedor->articulos()->count();

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$proveedor->Nombre_comercial}\": tiene {$enUso} artículo(s) asociado(s).");
        }

        $proveedor->delete();

        return redirect()->route('proveedores.index')->with('ok', 'Proveedor eliminado correctamente.');
    }

    private function reglas(): array
    {
        return [
            'cod_tipo_documento' => 'required|exists:tipo_documento,id_tipo_documento',
            'Nombre' => 'required|string|max:30',
            'Apellido' => 'nullable|string|max:30',
            'Nombre_comercial' => 'required|string|max:30',
            'direccion' => 'nullable|string|max:100',
            'cod_ciudad' => 'required|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'nullable|string|max:15',
        ];
    }

    private function catalogos(): array
    {
        return [
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::orderBy('Nombre_ciudad')->get(),
        ];
    }
}
