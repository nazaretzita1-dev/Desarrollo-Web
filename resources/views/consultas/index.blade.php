@extends('layouts.app')
@section('titulo', 'Consultas')

@section('contenido')
<h1 class="h3 mb-3">Consultas</h1>

<form method="GET" class="card card-body bg-white mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Reporte</label>
            <select name="reporte" class="form-select">
                <option value="ventas_periodo" @selected($reporte === 'ventas_periodo')>Ventas por período</option>
                <option value="ventas_cliente" @selected($reporte === 'ventas_cliente')>Ventas por cliente</option>
                <option value="mas_vendidos" @selected($reporte === 'mas_vendidos')>Artículos más vendidos</option>
                <option value="stock_bajo" @selected($reporte === 'stock_bajo')>Stock bajo</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Desde</label>
            <input type="date" name="desde" value="{{ $desde }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Hasta</label>
            <input type="date" name="hasta" value="{{ $hasta }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Umbral stock</label>
            <input type="number" min="0" name="umbral" value="{{ $umbral }}" class="form-control">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Consultar</button>
        </div>
    </div>
</form>

<h2 class="h5">{{ $titulo }}</h2>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr>@foreach ($columnas as $col)<th>{{ $col }}</th>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($filas as $fila)
            <tr>@foreach ($columnas as $col)<td>{{ $fila[$col] }}</td>@endforeach</tr>
        @empty
            <tr><td colspan="{{ count($columnas) }}" class="text-center text-muted">Sin datos para este criterio.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
