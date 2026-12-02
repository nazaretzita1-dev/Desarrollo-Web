@extends('layouts.app')
@section('titulo', 'Proveedores')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Proveedores</h1>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">+ Nuevo proveedor</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por RUC, nombre o nombre comercial">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Buscar</button>
    </div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>N° documento</th><th>Nombre comercial</th><th>Nombre</th><th>Ciudad</th><th>Teléfono</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($proveedores as $p)
            <tr>
                <td>{{ $p->No_documento }}</td>
                <td>{{ $p->Nombre_comercial }}</td>
                <td>{{ $p->Nombre }} {{ $p->Apellido }}</td>
                <td>{{ $p->ciudad->Nombre_ciudad }}</td>
                <td>{{ $p->Telefono }}</td>
                <td><a href="{{ route('proveedores.edit', $p) }}" class="btn btn-sm btn-outline-primary">Editar</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Sin resultados.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $proveedores->links() }}
@endsection
