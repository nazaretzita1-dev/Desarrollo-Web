@extends('layouts.app')
@section('titulo', 'Registrar devolución')

@section('contenido')
<h1 class="h3 mb-3">Registrar devolución</h1>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="factura" value="{{ request('factura') }}" class="form-control" placeholder="Número de factura (ej. F000001)" required>
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary w-100">Buscar factura</button>
    </div>
</form>

@if (request('factura') && ! $factura)
    <div class="alert alert-warning">No existe una factura con ese número.</div>
@endif

@if ($factura)
    @php $conDisponible = collect($disponibles)->filter(fn ($d) => $d > 0); @endphp

    @if ($conDisponible->isEmpty())
        <div class="alert alert-info">Todas las líneas de esta factura ya fueron devueltas.</div>
    @else
        <form method="POST" action="{{ route('devoluciones.store') }}" class="card card-body bg-white">
            @csrf
            <input type="hidden" name="factura" value="{{ $factura->Nmr_factura }}">

            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Artículo de la factura {{ $factura->Nmr_factura }}</label>
                    <select name="articulo" class="form-select" required>
                        @foreach ($factura->detalles as $linea)
                            @if (($disponibles[$linea->cod_articulo] ?? 0) > 0)
                                <option value="{{ $linea->cod_articulo }}" @selected(old('articulo') == $linea->cod_articulo)>
                                    {{ $linea->articulo->descripcion }} · vendidas {{ $linea->cantidad }} · disponibles {{ $disponibles[$linea->cod_articulo] }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Cantidad</label>
                    <input type="number" min="1" name="cantidad" class="form-control" required value="{{ old('cantidad') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Motivo</label>
                    <input type="text" name="motivo" maxlength="100" class="form-control" required value="{{ old('motivo') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Fecha</label>
                    <input type="date" name="fecha" class="form-control" required value="{{ old('fecha', now()->toDateString()) }}">
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-warning">Registrar devolución</button>
            </div>
        </form>
    @endif
@endif
@endsection
