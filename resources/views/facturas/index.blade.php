@extends('layouts.botica')

@section('titulo', 'Facturación')

@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Facturas emitidas</h1>
        <a href="{{ route('facturas.create') }}" class="btn btn-success">+ Nueva venta</a>
    </div>

    <form method="GET" action="{{ route('facturas.index') }}" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label small mb-0">Factura o cliente</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="N.º de factura, documento o nombre">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Desde</label>
            <input type="date" name="desde" value="{{ request('desde') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small mb-0">Hasta</label>
            <input type="date" name="hasta" value="{{ request('hasta') }}" class="form-control">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-success">Filtrar</button>
            @if (request()->hasAny(['q', 'desde', 'hasta']))
                <a href="{{ route('facturas.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>N.º factura</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Forma de pago</th>
                    <th>Empleado</th>
                    <th class="text-end">IVA</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($facturas as $factura)
                    <tr>
                        <td><a href="{{ route('facturas.show', $factura) }}">{{ $factura->Nnm_factura }}</a></td>
                        <td>{{ $factura->Fecha_facturacion }}</td>
                        <td>{{ $factura->cliente->nombre_completo ?? $factura->cod_cliente }}</td>
                        <td>{{ $factura->formaPago->Descripcion_formapago ?? '—' }}</td>
                        <td>{{ $factura->Nombre_empleado }}</td>
                        <td class="text-end">S/ {{ number_format((float) $factura->IVA) }}</td>
                        <td class="text-end fw-semibold">S/ {{ number_format((float) $factura->total_factura) }}</td>
                        <td class="text-end">
                            <a href="{{ route('facturas.show', $factura) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No se encontraron facturas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $facturas->links() }}</div>
@endsection
