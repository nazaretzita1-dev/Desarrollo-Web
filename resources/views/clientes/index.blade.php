@extends('layouts.app')
@section('titulo', 'Clientes')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Clientes</h1>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">+ Nuevo cliente</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por documento, nombres o apellidos">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Buscar</button>
    </div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>Documento</th><th>Tipo</th><th>Nombres</th><th>Apellidos</th><th>Ciudad</th><th>Teléfono</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($clientes as $c)
            <tr>
                <td>{{ $c->Documento }}</td>
                <td>{{ $c->tipoDocumento->Descripcion }}</td>
                <td>{{ $c->Nombres }}</td>
                <td>{{ $c->Apellidos }}</td>
                <td>{{ $c->ciudad->Nombre_ciudad }}</td>
                <td>{{ $c->Telefono }}</td>
                <td><a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-outline-primary">Editar</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Sin resultados.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $clientes->links() }}
@endsection
