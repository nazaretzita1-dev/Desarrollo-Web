<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    // Lista + búsqueda (?q=documento, nombres o apellidos)
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('Documento', 'like', "%{$q}%")
                ->orWhere('Nombres', 'like', "%{$q}%")
                ->orWhere('Apellidos', 'like', "%{$q}%")))
            ->orderBy('Apellidos')
            ->paginate(15)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'q'));
    }

    public function create()
    {
        return view('clientes.form', ['cliente' => null] + $this->catalogos());
    }

    public function store(Request $request)
    {
        $datos = $request->validate(
            ['Documento' => ['required', 'string', 'max:15', Rule::unique('cliente', 'Documento')]] + $this->reglas()
        );

        Cliente::create($datos);

        return redirect()->route('clientes.index')->with('ok', 'Cliente registrado.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.form', compact('cliente') + $this->catalogos());
    }

    public function update(Request $request, Cliente $cliente)
    {
        $cliente->update($request->validate($this->reglas()));

        return redirect()->route('clientes.index')->with('ok', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente)
    {
        // Tabla relacionada: no se borra si tiene factura(s) asociada(s) (clave foránea)
        $enUso = $cliente->facturas()->count();

        if ($enUso > 0) {
            return back()->with('error', "No se puede eliminar \"{$cliente->Nombres} {$cliente->Apellidos}\": tiene {$enUso} factura(s) asociada(s).");
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('ok', 'Cliente eliminado correctamente.');
    }

    private function reglas(): array
    {
        return [
            'cod_tipo_documento' => 'required|exists:tipo_documento,id_tipo_documento',
            'Nombres' => 'required|string|max:30',
            'Apellidos' => 'required|string|max:30',
            'Direccion' => 'nullable|string|max:100',
            'cod_ciudad' => 'required|exists:ciudad,Codigo_ciudad',
            'Telefono' => 'nullable|string|max:20',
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
