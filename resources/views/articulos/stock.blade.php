@extends('layouts.app')
@section('titulo', 'Actualizar stock')

@section('contenido')
<h1 class="h3 mb-3">Actualizar stock</h1>

<div class="card card-body bg-white mb-3">
    <p class="mb-1"><strong>{{ $articulo->descripcion }}</strong></p>
    <p class="mb-0">Stock actual: <span class="badge bg-secondary">{{ $articulo->stock }}</span> unidades</p>
</div>

<form method="POST" action="{{ route('articulos.stock.update', $articulo) }}" class="card card-body bg-white">
    @csrf
    @method('PUT')

    <div class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Operación</label>
            <select name="operacion" class="form-select" required>
                <option value="entrada" @selected(old('operacion') === 'entrada')>Entrada (ingreso de mercadería: suma)</option>
                <option value="ajuste" @selected(old('operacion') === 'ajuste')>Ajuste (conteo físico: fija el valor)</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Cantidad</label>
            <input type="number" min="0" name="cantidad" class="form-control" required value="{{ old('cantidad') }}">
        </div>
        <div class="col-md-4">
            <button class="btn btn-success w-100">Actualizar stock</button>
        </div>
    </div>
</form>
@endsection
