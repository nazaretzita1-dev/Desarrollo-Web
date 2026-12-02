@extends('layouts.app')
@section('titulo', 'Factura ' . $factura->Nmr_factura)

@section('contenido')
@php
    $moneda = config('facturacion.moneda');
    $subtotal = $factura->total_factura - $factura->IVA;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Factura {{ $factura->Nmr_factura }}</h1>
    <a href="{{ route('devoluciones.create', ['factura' => $factura->Nmr_factura]) }}" class="btn btn-outline-warning">Registrar devolución</a>
    <a href="{{ route('facturas.pdf', $factura) }}" class="btn btn-outline-danger">Descargar PDF</a>
</div>

<div class="card card-body bg-white mb-3">
    <div class="row">
        <div class="col-md-3"><strong>Fecha:</strong> {{ $factura->Fecha_facturacion->format('d/m/Y') }}</div>
        <div class="col-md-5"><strong>Cliente:</strong> {{ $factura->cliente->Nombres }} {{ $factura->cliente->Apellidos }} ({{ $factura->cliente->Documento }})</div>
        <div class="col-md-2"><strong>Pago:</strong> {{ $factura->formaPago->Descripcion_formapago }}</div>
        <div class="col-md-2"><strong>Empleado:</strong> {{ $factura->Nombre_empleado }}</div>
    </div>
</div>

<table class="table bg-white align-middle">
    <thead>
        <tr><th>Artículo</th><th class="text-end">Cantidad</th><th class="text-end">P. unitario</th><th class="text-end">Total</th></tr>
    </thead>
    <tbody>
        @foreach ($factura->detalles as $linea)
            <tr>
                <td>{{ $linea->articulo->descripcion }}</td>
                <td class="text-end">{{ $linea->cantidad }}</td>
                <td class="text-end">{{ $moneda }} {{ number_format($linea->precio_unitario, 2) }}</td>
                <td class="text-end">{{ $moneda }} {{ number_format($linea->total, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="text-end">Subtotal</th><td class="text-end">{{ $moneda }} {{ number_format($subtotal, 2) }}</td></tr>
        <tr><th colspan="3" class="text-end">IVA</th><td class="text-end">{{ $moneda }} {{ number_format($factura->IVA, 2) }}</td></tr>
        <tr><th colspan="3" class="text-end">Total a pagar</th><td class="text-end fw-bold">{{ $moneda }} {{ number_format($factura->total_factura, 2) }}</td></tr>
    </tfoot>
</table>

<a href="{{ route('facturas.index') }}" class="btn btn-link">← Volver a facturas</a>
@endsection
