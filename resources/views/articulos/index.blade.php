@extends('layouts.app')
@section('titulo', 'Artículos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Artículos</h1>
    <a href="{{ route('articulos.create') }}" class="btn btn-primary">+ Nuevo artículo</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por descripción">
    </div>
    <div class="col-md-4">
        <button class="btn btn-outline-secondary w-100">Buscar</button>
    </div>
</form>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>Descripción</th><th>Tipo</th><th>Proveedor</th><th class="text-end">P. venta</th><th class="text-end">P. costo</th><th class="text-end">Stock</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($articulos as $a)
            <tr>
                <td>{{ $a->descripcion }}</td>
                <td>{{ $a->tipo->descripcion_articulo }}</td>
                <td>{{ $a->proveedor->Nombre_comercial }}</td>
                <td class="text-end">{{ config('facturacion.moneda') }} {{ number_format($a->precio_venta, 2) }}</td>
                <td class="text-end">{{ config('facturacion.moneda') }} {{ number_format($a->precio_costo, 2) }}</td>
                <td class="text-end">
                    <span class="badge {{ $a->stock <= config('facturacion.umbral_stock_bajo') ? 'bg-danger' : 'bg-success' }}">{{ $a->stock }}</span>
                </td>
                <td class="text-nowrap">
                    <a href="{{ route('articulos.edit', $a) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    <a href="{{ route('articulos.stock', $a) }}" class="btn btn-sm btn-outline-success">Stock</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Sin resultados.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $articulos->links() }}
@endsection
