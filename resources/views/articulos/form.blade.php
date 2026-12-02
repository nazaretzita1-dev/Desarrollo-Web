@extends('layouts.app')
@section('titulo', $articulo ? 'Editar artículo' : 'Nuevo artículo')

@section('contenido')
<h1 class="h3 mb-3">{{ $articulo ? 'Editar artículo' : 'Registrar artículo' }}</h1>

<form method="POST" action="{{ $articulo ? route('articulos.update', $articulo) : route('articulos.store') }}" class="card card-body bg-white">
    @csrf
    @if ($articulo) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Descripción</label>
            <input name="descripcion" maxlength="30" class="form-control" required value="{{ old('descripcion', $articulo->descripcion ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipo</label>
            <select name="cod_tipo_articulo" class="form-select" required>
                @foreach ($tipos as $t)
                    <option value="{{ $t->id_tipoarticulo }}" @selected(old('cod_tipo_articulo', $articulo->cod_tipo_articulo ?? '') == $t->id_tipoarticulo)>{{ $t->descripcion_articulo }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Proveedor</label>
            <select name="cod_proveedor" class="form-select" required>
                @foreach ($proveedores as $p)
                    <option value="{{ $p->No_documento }}" @selected(old('cod_proveedor', $articulo->cod_proveedor ?? '') == $p->No_documento)>{{ $p->Nombre_comercial }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Precio de venta ({{ config('facturacion.moneda') }})</label>
            <input type="number" step="0.01" min="0" name="precio_venta" class="form-control" required value="{{ old('precio_venta', $articulo->precio_venta ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Precio de costo ({{ config('facturacion.moneda') }})</label>
            <input type="number" step="0.01" min="0" name="precio_costo" class="form-control" required value="{{ old('precio_costo', $articulo->precio_costo ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Fecha de ingreso</label>
            <input type="date" name="fecha_ingreso" class="form-control" required value="{{ old('fecha_ingreso', $articulo->fecha_ingreso?->toDateString() ?? now()->toDateString()) }}">
        </div>
        @unless ($articulo)
            <div class="col-md-3">
                <label class="form-label">Stock inicial</label>
                <input type="number" min="0" name="stock" class="form-control" required value="{{ old('stock', 0) }}">
            </div>
        @endunless
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('articulos.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
@endsection
