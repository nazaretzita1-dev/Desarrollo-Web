@extends('layouts.app')
@section('titulo', $proveedor ? 'Editar proveedor' : 'Nuevo proveedor')

@section('contenido')
<h1 class="h3 mb-3">{{ $proveedor ? 'Editar proveedor' : 'Registrar proveedor' }}</h1>

<form method="POST" action="{{ $proveedor ? route('proveedores.update', $proveedor) : route('proveedores.store') }}" class="card card-body bg-white">
    @csrf
    @if ($proveedor) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">N° documento</label>
            <input name="No_documento" maxlength="20" class="form-control"
                   value="{{ old('No_documento', $proveedor->No_documento ?? '') }}" {{ $proveedor ? 'readonly' : 'required' }}>
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select" required>
                @foreach ($tipos as $t)
                    <option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $proveedor->cod_tipo_documento ?? '') == $t->id_tipo_documento)>{{ $t->Descripcion }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select" required>
                @foreach ($ciudades as $c)
                    <option value="{{ $c->Codigo_ciudad }}" @selected(old('cod_ciudad', $proveedor->cod_ciudad ?? '') == $c->Codigo_ciudad)>{{ $c->Nombre_ciudad }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nombre comercial</label>
            <input name="Nombre_comercial" maxlength="30" class="form-control" required value="{{ old('Nombre_comercial', $proveedor->Nombre_comercial ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Nombre</label>
            <input name="Nombre" maxlength="30" class="form-control" required value="{{ old('Nombre', $proveedor->Nombre ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Apellido</label>
            <input name="Apellido" maxlength="30" class="form-control" value="{{ old('Apellido', $proveedor->Apellido ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Dirección</label>
            <input name="direccion" maxlength="100" class="form-control" value="{{ old('direccion', $proveedor->direccion ?? '') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Teléfono</label>
            <input name="Telefono" maxlength="15" class="form-control" value="{{ old('Telefono', $proveedor->Telefono ?? '') }}">
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('proveedores.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
@endsection
