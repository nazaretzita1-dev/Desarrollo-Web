@extends('layouts.app')
@section('titulo', 'Facturas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Facturas</h1>
    <a href="{{ route('facturas.create') }}" class="btn btn-primary">+ Nueva venta</a>
</div>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Forma de pago</th><th class="text-end">Total</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($facturas as $f)
            <tr>
                <td>{{ $f->Nmr_factura }}</td>
                <td>{{ $f->Fecha_facturacion->format('d/m/Y') }}</td>
                <td>{{ $f->cliente->Nombres }} {{ $f->cliente->Apellidos }}</td>
                <td>{{ $f->formaPago->Descripcion_formapago }}</td>
                <td class="text-end">{{ config('facturacion.moneda') }} {{ number_format($f->total_factura, 2) }}</td>
                <td><a href="{{ route('facturas.show', $f) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Aún no hay facturas.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $facturas->links() }}
@endsection
