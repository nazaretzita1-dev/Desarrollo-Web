@extends('layouts.app')
@section('titulo', 'Nueva factura')

@section('contenido')
<h1 class="h3 mb-3">Nueva venta (factura)</h1>

<form method="POST" action="{{ route('facturas.store') }}" class="card card-body bg-white">
    @csrf

    <div class="row g-3 mb-3">
        <div class="col-md-5">
            <label class="form-label">Cliente</label>
            <select name="cod_cliente" class="form-select" required>
                <option value="">Seleccione…</option>
                @foreach ($clientes as $c)
                    <option value="{{ $c->Documento }}" @selected(old('cod_cliente') === $c->Documento)>
                        {{ $c->Apellidos }}, {{ $c->Nombres }} ({{ $c->Documento }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Forma de pago</label>
            <select name="cod_formapago" class="form-select" required>
                @foreach ($formasPago as $fp)
                    <option value="{{ $fp->id_formapago }}" @selected(old('cod_formapago') == $fp->id_formapago)>{{ $fp->Descripcion_formapago }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Fecha</label>
            <input type="date" name="Fecha_facturacion" class="form-control" required value="{{ old('Fecha_facturacion', now()->toDateString()) }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Empleado</label>
            <input type="text" name="Nombre_empleado" maxlength="30" class="form-control" required value="{{ old('Nombre_empleado') }}">
        </div>
    </div>

    <h2 class="h6">Artículos</h2>
    <table class="table align-middle" id="lineas">
        <thead>
            <tr><th>Artículo</th><th style="width: 140px">Cantidad</th></tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < 5; $i++)
                <tr>
                    <td>
                        <select name="items[{{ $i }}][articulo]" class="form-select">
                            <option value="">— sin artículo —</option>
                            @foreach ($articulos as $a)
                                <option value="{{ $a->id_articulo }}">
                                    {{ $a->descripcion }} · stock {{ $a->stock }} · {{ config('facturacion.moneda') }} {{ number_format($a->precio_venta, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" min="1" name="items[{{ $i }}][cantidad]" class="form-control">
                    </td>
                </tr>
            @endfor
        </tbody>
    </table>

    <button type="button" id="agregar" class="btn btn-outline-secondary btn-sm">+ Agregar línea</button>

    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-success">Emitir factura</button>
        <a href="{{ route('facturas.index') }}" class="btn btn-link">Cancelar</a>
    </div>
    <p class="form-text mt-2">El IVA ({{ number_format(config('facturacion.iva') * 100, 0) }}%) y los totales se calculan automáticamente al emitir.</p>
</form>

<script>
    // Clona la primera fila vacía para agregar más líneas, renumerando los campos.
    (function () {
        let siguiente = {{ 5 }};
        document.getElementById('agregar').addEventListener('click', () => {
            const tbody = document.querySelector('#lineas tbody');
            const nueva = tbody.querySelector('tr').cloneNode(true);
            nueva.querySelectorAll('select, input').forEach(el => {
                el.name = el.name.replace(/items\[\d+\]/, `items[${siguiente}]`);
                if (el.tagName === 'SELECT') el.selectedIndex = 0; else el.value = '';
            });
            tbody.appendChild(nueva);
            siguiente++;
        });
    })();
</script>
@endsection
