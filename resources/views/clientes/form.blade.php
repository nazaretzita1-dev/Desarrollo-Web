@extends('layouts.app')
@section('titulo', $cliente ? 'Editar cliente' : 'Nuevo cliente')

@section('contenido')
<h1 class="h3 mb-3">{{ $cliente ? 'Editar cliente' : 'Registrar cliente' }}</h1>

<form method="POST" action="{{ $cliente ? route('clientes.update', $cliente) : route('clientes.store') }}" class="card card-body bg-white">
    @csrf
    @if ($cliente) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Documento</label>
            <input name="Documento" maxlength="15" class="form-control"
                   value="{{ old('Documento', $cliente->Documento ?? '') }}" {{ $cliente ? 'readonly' : 'required' }}>
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select" required>
                @foreach ($tipos as $t)
                    <option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $cliente->cod_tipo_documento ?? '') == $t->id_tipo_documento)>{{ $t->Descripcion }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select" required>
                @foreach ($ciudades as $c)
                    <option value="{{ $c->Codigo_ciudad }}" @selected(old('cod_ciudad', $cliente->cod_ciudad ?? '') == $c->Codigo_ciudad)>{{ $c->Nombre_ciudad }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Nombres</label>
            <input name="Nombres" maxlength="30" class="form-control" required value="{{ old('Nombres', $cliente->Nombres ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label">Apellidos</label>
            <input name="Apellidos" maxlength="30" class="form-control" required value="{{ old('Apellidos', $cliente->Apellidos ?? '') }}">
        </div>
        <div class="col-md-8">
            <label class="form-label">Dirección</label>
            <input name="Direccion" maxlength="100" class="form-control" value="{{ old('Direccion', $cliente->Direccion ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Teléfono</label>
            <input name="Telefono" maxlength="20" class="form-control" value="{{ old('Telefono', $cliente->Telefono ?? '') }}">
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-link">Cancelar</a>
    </div>
</form>
@endsection
