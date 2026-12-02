@extends('layouts.app')
@section('titulo', 'Devoluciones')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Devoluciones</h1>
    <a href="{{ route('devoluciones.create') }}" class="btn btn-primary">+ Registrar devolución</a>
</div>

<table class="table table-striped bg-white align-middle">
    <thead>
        <tr><th>Fecha</th><th>Factura</th><th>Artículo</th><th class="text-end">Cantidad</th><th>Motivo</th></tr>
    </thead>
    <tbody>
        @forelse ($devoluciones as $d)
            <tr>
                <td>{{ $d->Fecha_devolucion->format('d/m/Y') }}</td>
                <td><a href="{{ route('facturas.show', $d->cod_detallefactura) }}">{{ $d->cod_detallefactura }}</a></td>
                <td>{{ $d->descripcion }}</td>
                <td class="text-end">{{ $d->cantidad }}</td>
                <td>{{ $d->Motivo }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No hay devoluciones registradas.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $devoluciones->links() }}
@endsection
